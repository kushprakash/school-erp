<?php

namespace App\Services\Domain;

use App\Models\SchoolDomain;

class DnsVerificationService
{
    public function __construct(
        protected DomainValidationService $validationService
    ) {}

    public function getExpectedServerIp(): string
    {
        return config('services.custom_domain.server_ip')
            ?: env('CUSTOM_DOMAIN_SERVER_IP', '82.29.167.224');
    }

    public function verify(SchoolDomain $domainModel): array
    {
        $domain = $domainModel->domain;
        $token = $domainModel->verification_token;
        $expectedIp = $this->getExpectedServerIp();
        $isApexDomain = $this->validationService->isApexDomain($domain);

        $results = [
            'success' => false,
            'expected_ip' => $expectedIp,
            'domain' => $domain,
            'a_record_valid' => false,
            'txt_record_valid' => false,
            'www_record_valid' => true,
            'resolved_ips' => [],
            'resolved_txt' => [],
            'resolved_www' => [],
            'errors' => [],
            'details' => [],
        ];

        // 1. Verify A Record
        try {
            $ips = $this->resolveARecords($domain);
            $results['resolved_ips'] = $ips;

            if (!empty($ips)) {
                if (in_array($expectedIp, $ips, true)) {
                    $results['a_record_valid'] = true;
                    $results['details'][] = "A record correctly points to {$expectedIp}.";
                } else {
                    $results['errors'][] = "A record points to [" . implode(', ', $ips) . "] instead of expected server IP {$expectedIp}.";
                }
            } else {
                $results['errors'][] = "No A record found for '{$domain}'. Please add an A record pointing to {$expectedIp}.";
            }
        } catch (\Throwable $e) {
            $results['errors'][] = "DNS lookup for A record failed: " . $e->getMessage();
        }

        // 2. Verify TXT Record
        try {
            $txtHosts = ["_school-verification.{$domain}", $domain];
            $foundTxtTokens = [];
            foreach ($txtHosts as $th) {
                $tokens = $this->resolveTxtRecords($th);
                if (!empty($tokens)) {
                    $foundTxtTokens = array_merge($foundTxtTokens, $tokens);
                }
            }

            $foundTxtTokens = array_values(array_unique($foundTxtTokens));
            $results['resolved_txt'] = $foundTxtTokens;

            if ($token && in_array($token, $foundTxtTokens, true)) {
                $results['txt_record_valid'] = true;
                $results['details'][] = "TXT ownership verification token confirmed.";
            } else {
                $results['errors'][] = "TXT verification record not found or does not match. Expected '_school-verification.{$domain}' with value '{$token}'.";
            }
        } catch (\Throwable $e) {
            $results['errors'][] = "DNS lookup for TXT record failed: " . $e->getMessage();
        }

        // 3. Check www record if enabled for apex domain
        if ($domainModel->www_enabled && $isApexDomain) {
            $wwwHost = "www.{$domain}";
            try {
                $cnameRecords = @dns_get_record($wwwHost, DNS_CNAME);
                $wwwARecords = $this->resolveARecords($wwwHost);

                $wwwResolved = [];
                if (!empty($cnameRecords)) {
                    $wwwResolved[] = 'CNAME: ' . ($cnameRecords[0]['target'] ?? '');
                }
                if (!empty($wwwARecords)) {
                    $wwwResolved[] = 'A: ' . implode(', ', $wwwARecords);
                }
                $results['resolved_www'] = $wwwResolved;

                $hasValidCname = !empty($cnameRecords) && (
                    strcasecmp($cnameRecords[0]['target'] ?? '', $domain) === 0
                    || strcasecmp($cnameRecords[0]['target'] ?? '', "{$domain}.") === 0
                );
                $hasValidA = !empty($wwwARecords) && in_array($expectedIp, $wwwARecords, true);

                if ($hasValidCname || $hasValidA) {
                    $results['www_record_valid'] = true;
                    $results['details'][] = "www subdomain correctly resolves.";
                } else {
                    $results['www_record_valid'] = false;
                    $results['errors'][] = "www record is not pointing to {$domain} or {$expectedIp}.";
                }
            } catch (\Throwable $e) {
                $results['www_record_valid'] = false;
                $results['errors'][] = "DNS lookup for www failed: " . $e->getMessage();
            }
        }

        $results['success'] = $results['a_record_valid'] && $results['txt_record_valid'] && $results['www_record_valid'];
        return $results;
    }

    protected function resolveARecords(string $host): array
    {
        $ips = [];
        $records = @dns_get_record($host, DNS_A);
        if (is_array($records)) {
            foreach ($records as $rec) {
                if (!empty($rec['ip'])) {
                    $ips[] = $rec['ip'];
                }
            }
        }

        if (empty($ips)) {
            $doh = $this->queryDoh($host, 'A');
            foreach ($doh as $answer) {
                if (($answer['type'] ?? 0) === 1 && !empty($answer['data'])) {
                    $ips[] = $answer['data'];
                }
            }
        }

        return array_values(array_unique($ips));
    }

    protected function resolveTxtRecords(string $host): array
    {
        $tokens = [];
        $records = @dns_get_record($host, DNS_TXT);
        if (is_array($records)) {
            foreach ($records as $rec) {
                if (!empty($rec['txt'])) {
                    $tokens[] = trim($rec['txt'], "\" \t\n\r");
                }
            }
        }

        if (empty($tokens)) {
            $doh = $this->queryDoh($host, 'TXT');
            foreach ($doh as $answer) {
                if (($answer['type'] ?? 0) === 16 && !empty($answer['data'])) {
                    $tokens[] = trim($answer['data'], "\" \t\n\r");
                }
            }
        }

        return array_values(array_unique($tokens));
    }

    protected function queryDoh(string $host, string $type): array
    {
        try {
            $url = "https://dns.google/resolve?name=" . urlencode($host) . "&type=" . urlencode($type);
            $ctx = stream_context_create(['http' => ['timeout' => 4]]);
            $json = @file_get_contents($url, false, $ctx);
            if ($json) {
                $data = json_decode($json, true);
                return $data['Answer'] ?? [];
            }
        } catch (\Throwable $e) {
            // Ignore DoH fallback failure
        }
        return [];
    }
}
