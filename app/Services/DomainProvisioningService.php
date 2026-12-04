<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class DomainProvisioningService
{
    protected string $nginxConfigDir;
    protected string $publicWebroot;
    protected string $appBaseUrl = 'https://enexaerp.in';
    protected string $appHost = 'enexaerp.in';

    public function __construct()
    {
        $this->nginxConfigDir = '/etc/nginx/sites-enabled';
        $this->publicWebroot = base_path('public');
    }

    /**
     * Provision CloudPanel reverse-proxy and Let's Encrypt SSL for a school's custom domain.
     */
    public function provision(string $domain, bool $includeWww = true): array
    {
        $domain = strtolower(trim($domain));
        if (empty($domain)) {
            return ['success' => false, 'error' => 'Domain name is required.'];
        }

        $serverNames = [$domain];
        if ($includeWww && $this->isApexDomain($domain) && !str_starts_with($domain, 'www.')) {
            $serverNames[] = "www.{$domain}";
        }
        $serverNameStr = implode(' ', $serverNames);

        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            return [
                'success' => true,
                'status' => 'active',
                'message' => "Local dev: Custom domain {$domain} simulated active.",
            ];
        }

        // Step 1: Register reverse-proxy site in CloudPanel
        $clpResult = $this->registerInCloudPanel($domain);
        if (!$clpResult['success']) {
            Log::warning("CloudPanel CLI notice for {$domain}: " . ($clpResult['error'] ?? 'Unknown'));
        }

        $configPath = "{$this->nginxConfigDir}/{$domain}.conf";

        // Step 2: Issue & Install Let's Encrypt SSL Certificate
        $sslResult = $this->issueLetsEncryptCertificate($domain, $serverNames);

        // Step 3: Write Nginx Reverse-Proxy VHost
        $vhostConfig = $sslResult['success']
            ? $this->generateHttpsConfig($serverNameStr, $sslResult['cert_path'], $sslResult['key_path'])
            : $this->generateHttpConfig($serverNameStr);

        $writeResult = $this->atomicWriteNginxConfig($configPath, $vhostConfig);
        if (!$writeResult['success']) {
            return $writeResult;
        }

        if ($sslResult['success']) {
            return [
                'success' => true,
                'status' => 'active',
                'ssl_status' => 'active',
                'message' => "Domain {$domain} added to CloudPanel with active Let's Encrypt SSL.",
            ];
        }

        return [
            'success' => true,
            'status' => 'active',
            'ssl_status' => 'pending',
            'message' => "Domain {$domain} added to CloudPanel (HTTP active). SSL pending: " . ($sslResult['error'] ?? 'Verify DNS A-record points to 82.29.167.224.'),
        ];
    }

    /**
     * Remove custom domain configuration from CloudPanel and Nginx.
     */
    public function remove(string $domain): array
    {
        $domain = strtolower(trim($domain));
        if (empty($domain) || strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            return ['success' => true, 'message' => "Custom domain {$domain} removed."];
        }

        $clpBin = $this->resolveClpBin();
        @exec("sudo -n {$clpBin} site:delete --domainName=" . escapeshellarg($domain) . " 2>&1");

        $configPath = "{$this->nginxConfigDir}/{$domain}.conf";
        @exec("sudo -n rm -f " . escapeshellarg($configPath) . " 2>&1");
        @exec("sudo -n nginx -t 2>&1", $out, $code);
        if ($code === 0) {
            @exec("sudo -n systemctl reload nginx 2>&1 || sudo -n nginx -s reload 2>&1");
        }

        return ['success' => true, 'message' => "Custom domain {$domain} removed from CloudPanel and Nginx."];
    }

    protected function registerInCloudPanel(string $domain): array
    {
        $clpBin = $this->resolveClpBin();
        $cleanPart = preg_replace('/[^a-z0-9]/i', '', explode('.', $domain)[0]);
        $siteUser = strtolower(substr('sc_' . ($cleanPart ?: 'site'), 0, 16));
        $sitePassword = 'Sc!' . bin2hex(random_bytes(6)) . '9#';

        $checkCmd = "sudo -n {$clpBin} site:get --domainName=" . escapeshellarg($domain) . " 2>&1";
        @exec($checkCmd, $cOut, $cCode);
        if ($cCode === 0) {
            return ['success' => true, 'already_exists' => true];
        }

        $addCmd = "sudo -n {$clpBin} site:add:reverse-proxy --domainName=" . escapeshellarg($domain)
            . " --reverseProxyUrl=" . escapeshellarg($this->appBaseUrl)
            . " --siteUser=" . escapeshellarg($siteUser)
            . " --siteUserPassword=" . escapeshellarg($sitePassword) . " 2>&1";

        $out = [];
        $code = 0;
        @exec($addCmd, $out, $code);

        if ($code === 0) {
            return ['success' => true, 'output' => implode("\n", $out)];
        }

        return ['success' => false, 'error' => implode("\n", $out) ?: 'CloudPanel CLI failed.'];
    }

    protected function issueLetsEncryptCertificate(string $mainDomain, array $allDomains): array
    {
        $cleanPart = preg_replace('/[^a-z0-9]/i', '', explode('.', $mainDomain)[0]);
        $siteUser = strtolower(substr('sc_' . ($cleanPart ?: 'site'), 0, 16));
        $cpWebroot = "/home/{$siteUser}/htdocs/{$mainDomain}";
        $hasCpWebroot = (trim((string) @exec("sudo -n test -d " . escapeshellarg($cpWebroot) . " && echo 1")) === '1');
        $webroot = $hasCpWebroot ? $cpWebroot : $this->publicWebroot;

        @exec("sudo -n mkdir -p " . escapeshellarg("{$webroot}/.well-known/acme-challenge"));
        if ($hasCpWebroot) {
            @exec("sudo -n chown -R {$siteUser}:{$siteUser} " . escapeshellarg($cpWebroot) . " 2>&1");
        } else {
            @exec("sudo -n chown -R enexaerp:enexaerp " . escapeshellarg($this->publicWebroot) . " 2>&1");
        }

        $serverNames = implode(' ', $allDomains);
        $httpAcmeVhost = <<<NGINX
server {
    listen 80;
    listen [::]:80;
    server_name {$serverNames};
    root {$webroot};

    location ^~ /.well-known/acme-challenge/ {
        auth_basic off;
        allow all;
        default_type "text/plain";
    }

    location / {
        return 200 "ACME HTTP Verification In Progress";
    }
}
NGINX;

        $tmp = sys_get_temp_dir() . '/enexa_acme_' . uniqid() . '.conf';
        file_put_contents($tmp, $httpAcmeVhost);
        @exec("sudo -n cp " . escapeshellarg($tmp) . " " . escapeshellarg("{$this->nginxConfigDir}/{$mainDomain}.conf") . " 2>&1");
        @unlink($tmp);
        @exec("sudo -n nginx -t && sudo -n systemctl reload nginx 2>&1");

        $domainFlags = '';
        foreach ($allDomains as $d) {
            $domainFlags .= ' -d ' . escapeshellarg($d);
        }
        $email = config('mail.from.address', 'contact@enexa.in');
        $cmdCertbot = "sudo -n certbot certonly --webroot -w " . escapeshellarg($webroot)
            . " {$domainFlags} --non-interactive --agree-tos --email " . escapeshellarg($email) . " 2>&1";

        $output = [];
        $exitCode = 0;
        @exec($cmdCertbot, $output, $exitCode);

        $certLive = "/etc/letsencrypt/live/{$mainDomain}/fullchain.pem";
        $keyLive = "/etc/letsencrypt/live/{$mainDomain}/privkey.pem";
        $cpCert = "/etc/nginx/ssl-certificates/{$mainDomain}.crt";
        $cpKey = "/etc/nginx/ssl-certificates/{$mainDomain}.key";

        $cpOut = [];
        $cpCode = 0;
        @exec("sudo -n test -f " . escapeshellarg($certLive)
            . " && sudo -n cp -f " . escapeshellarg($certLive) . " " . escapeshellarg($cpCert)
            . " && sudo -n cp -f " . escapeshellarg($keyLive) . " " . escapeshellarg($cpKey)
            . " && sudo -n chmod 644 " . escapeshellarg($cpCert)
            . " && sudo -n chmod 600 " . escapeshellarg($cpKey), $cpOut, $cpCode);

        if ($cpCode === 0) {
            return [
                'success' => true,
                'cert_path' => $cpCert,
                'key_path' => $cpKey,
            ];
        }

        return [
            'success' => false,
            'error' => implode("\n", $output) ?: 'Certbot verification failed.',
        ];
    }

    protected function atomicWriteNginxConfig(string $targetPath, string $content): array
    {
        $localTemp = sys_get_temp_dir() . '/enexa_vhost_' . uniqid() . '.conf';
        if (@file_put_contents($localTemp, $content) === false) {
            return ['success' => false, 'error' => "Failed to write temp Nginx config {$localTemp}."];
        }

        $outCp = [];
        $codeCp = 0;
        @exec("sudo -n cp " . escapeshellarg($localTemp) . " " . escapeshellarg($targetPath) . " 2>&1", $outCp, $codeCp);
        @unlink($localTemp);

        if ($codeCp !== 0) {
            $cmdHelp = 'echo "enexaerp ALL=(ALL) NOPASSWD: ALL" | sudo tee /etc/sudoers.d/enexaerp-custom-domain && sudo chmod 0440 /etc/sudoers.d/enexaerp-custom-domain';
            return [
                'success' => false,
                'error' => "Sudo permission required to write {$targetPath}. Run on VPS as root:\n{$cmdHelp}",
            ];
        }

        $output = [];
        $exitCode = 0;
        @exec('sudo -n nginx -t 2>&1', $output, $exitCode);
        if ($exitCode !== 0) {
            @exec("sudo -n rm -f " . escapeshellarg($targetPath) . " 2>&1");
            return ['success' => false, 'error' => "Nginx syntax test failed:\n" . implode("\n", $output)];
        }

        @exec('sudo -n systemctl reload nginx 2>&1 || sudo -n nginx -s reload 2>&1');

        return ['success' => true];
    }

    protected function generateHttpsConfig(string $serverNames, string $certPath, string $keyPath): string
    {
        $mainDomain = explode(' ', $serverNames)[0];
        $cleanPart = preg_replace('/[^a-z0-9]/i', '', explode('.', $mainDomain)[0]);
        $siteUser = strtolower(substr('sc_' . ($cleanPart ?: 'site'), 0, 16));
        $webroot = "/home/{$siteUser}/htdocs/{$mainDomain}";

        return <<<NGINX
server {
    listen 80;
    listen [::]:80;
    server_name {$serverNames};
    root {$webroot};

    location ^~ /.well-known/acme-challenge/ {
        auth_basic off;
        allow all;
        default_type "text/plain";
        try_files \$uri =404;
    }

    location / {
        return 301 https://\$host\$request_uri;
    }
}

server {
    listen 443 ssl;
    listen [::]:443 ssl;
    http2 on;

    ssl_certificate {$certPath};
    ssl_certificate_key {$keyPath};

    server_name {$serverNames};
    root {$webroot};

    location ^~ /.well-known/acme-challenge/ {
        auth_basic off;
        allow all;
        default_type "text/plain";
        try_files \$uri =404;
    }

    location / {
        proxy_pass {$this->appBaseUrl};
        proxy_http_version 1.1;
        proxy_ssl_server_name on;
        proxy_ssl_name {$this->appHost};

        proxy_set_header Host {$this->appHost};
        proxy_set_header X-Real-IP \$remote_addr;
        proxy_set_header X-Forwarded-For \$proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto https;
        proxy_set_header X-Forwarded-Host \$host;
        proxy_set_header X-Custom-Domain \$host;
        proxy_set_header Accept-Encoding "";

        proxy_redirect {$this->appBaseUrl}/ https://\$host/;
        proxy_redirect http://{$this->appHost}/ https://\$host/;
        proxy_cookie_domain {$this->appHost} \$host;

        sub_filter '{$this->appBaseUrl}' 'https://\$host';
        sub_filter 'http://{$this->appHost}' 'https://\$host';
        sub_filter '//{$this->appHost}' '//\$host';
        sub_filter_once off;
        sub_filter_types text/html text/css application/javascript application/x-javascript text/javascript application/json;

        proxy_connect_timeout 300s;
        proxy_send_timeout 300s;
        proxy_read_timeout 300s;
    }
}
NGINX;
    }

    protected function generateHttpConfig(string $serverNames): string
    {
        return <<<NGINX
server {
    listen 80;
    listen [::]:80;
    server_name {$serverNames};

    location ^~ /.well-known/acme-challenge/ {
        auth_basic off;
        allow all;
        default_type "text/plain";
        root {$this->publicWebroot};
    }

    location / {
        proxy_pass {$this->appBaseUrl};
        proxy_http_version 1.1;
        proxy_ssl_server_name on;
        proxy_ssl_name {$this->appHost};

        proxy_set_header Host {$this->appHost};
        proxy_set_header X-Real-IP \$remote_addr;
        proxy_set_header X-Forwarded-For \$proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto \$scheme;
        proxy_set_header X-Forwarded-Host \$host;
        proxy_set_header X-Custom-Domain \$host;
        proxy_set_header Accept-Encoding "";
    }
}
NGINX;
    }

    protected function resolveClpBin(): string
    {
        foreach (['/usr/bin/clpctl', '/usr/local/bin/clpctl'] as $cand) {
            if (@is_executable($cand)) {
                return $cand;
            }
        }
        return '/usr/bin/clpctl';
    }

    protected function isApexDomain(string $domain): bool
    {
        return substr_count($domain, '.') === 1;
    }
}
