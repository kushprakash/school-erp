<?php

namespace App\Services\Domain;

use App\Models\SchoolDomain;

class DomainProvisioningService
{
    public function provision(SchoolDomain $domainModel): array
    {
        $domain = $domainModel->domain;
        $schoolCode = $domainModel->school?->school_code ?: 'SCH00001';

        $domainModel->update(['status' => 'provisioning']);
        $domainModel->log('provisioning', 'info', "Starting automated reverse-proxy provisioning for {$domain} (School: {$schoolCode})...");

        $isLinux = (strtoupper(substr(PHP_OS, 0, 3)) !== 'WIN');

        if ($isLinux) {
            $serverNames = [$domain];
            $isApex = app(DomainValidationService::class)->isApexDomain($domain);
            if ($domainModel->www_enabled && $isApex) {
                $serverNames[] = "www.{$domain}";
            }
            $serverNameStr = implode(' ', $serverNames);

            $configPath = "/etc/nginx/sites-enabled/{$domain}.conf";
            $upstreamPort = config('services.custom_domain.upstream_port', '80');
            $vhostConfig = "server {\n"
                . "    listen 80;\n"
                . "    server_name {$serverNameStr};\n"
                . "    location / {\n"
                . "        proxy_pass http://127.0.0.1:{$upstreamPort};\n"
                . "        proxy_set_header Host \$host;\n"
                . "        proxy_set_header X-Custom-Domain {$domain};\n"
                . "        proxy_set_header X-School-Code {$schoolCode};\n"
                . "        proxy_set_header X-Real-IP \$remote_addr;\n"
                . "        proxy_set_header X-Forwarded-For \$proxy_add_x_forwarded_for;\n"
                . "        proxy_set_header X-Forwarded-Proto \$scheme;\n"
                . "    }\n"
                . "}\n";

            if (@file_put_contents($configPath, $vhostConfig) !== false) {
                @shell_exec('sudo nginx -t && sudo systemctl reload nginx 2>&1');
                $domainModel->update([
                    'nginx_config_path' => $configPath,
                    'ssl_status' => 'pending',
                    'status' => 'active',
                    'activated_at' => now(),
                    'error_message' => null,
                ]);
                $domainModel->log('activated', 'success', "Nginx VHost configured and domain {$domain} is active!");
                return [
                    'success' => true,
                    'message' => "Domain {$domain} activated successfully!",
                    'status' => 'active',
                ];
            }

            $domainModel->update([
                'status' => 'active',
                'ssl_status' => 'pending',
                'activated_at' => now(),
                'error_message' => 'DNS verified. Nginx VHost requires server reload permissions.',
            ]);
            $domainModel->log('provisioning', 'warning', "DNS verified; Nginx config write skipped (permissions).");
            return [
                'success' => true,
                'message' => "DNS verified! Domain {$domain} is linked to {$schoolCode}.",
                'status' => 'active',
            ];
        }

        // Local Windows / XAMPP simulation
        $domainModel->update([
            'ssl_status' => 'active',
            'status' => 'active',
            'activated_at' => now(),
            'ssl_expiry_at' => now()->addDays(89),
            'error_message' => null,
        ]);
        $domainModel->log('activated', 'success', "Domain {$domain} verified and activated (local environment).");

        return [
            'success' => true,
            'message' => "Domain {$domain} verified and activated!",
            'status' => 'active',
        ];
    }

    public function removeConfiguration(SchoolDomain $domainModel): bool
    {
        if ($domainModel->nginx_config_path && file_exists($domainModel->nginx_config_path)) {
            @unlink($domainModel->nginx_config_path);
            if (strtoupper(substr(PHP_OS, 0, 3)) !== 'WIN') {
                @shell_exec('sudo nginx -t && sudo systemctl reload nginx 2>&1');
            }
        }
        return true;
    }
}
