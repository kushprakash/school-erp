<?php

namespace App\Services\Domain;

use App\Models\SchoolDomain;
use Illuminate\Validation\ValidationException;

class DomainValidationService
{
    public function normalize(string $input): string
    {
        $domain = trim($input);
        $domain = preg_replace('~^https?://~i', '', $domain);
        $domain = preg_replace('~[/\\\\?#].*$~', '', $domain);
        $domain = preg_replace('~:\d+$~', '', $domain);
        $domain = rtrim($domain, '.');

        return strtolower($domain);
    }

    public function validate(string $domain, ?int $ignoreDomainId = null): string
    {
        $normalized = $this->normalize($domain);

        if (empty($normalized)) {
            throw ValidationException::withMessages([
                'domain' => ['Please enter a valid domain name (e.g. myschool.in or portal.myschool.edu).'],
            ]);
        }

        if (filter_var($normalized, FILTER_VALIDATE_IP)) {
            throw ValidationException::withMessages([
                'domain' => ['IP addresses cannot be used as custom domains. Please use a valid domain name.'],
            ]);
        }

        $domainRegex = '/^(?!-)[a-z0-9-]{1,63}(?<!-)(\.[a-z0-9-]{1,63}(?<!-))*(\.[a-z]{2,})$/i';
        if (!preg_match($domainRegex, $normalized)) {
            throw ValidationException::withMessages([
                'domain' => ['The domain name format is invalid. Please check for special characters or spaces.'],
            ]);
        }

        $prohibited = [
            'schoolwala.com',
            'www.schoolwala.com',
            'enexaerp.in',
            'www.enexaerp.in',
            'localhost',
            '127.0.0.1',
            'enexa.in',
            'cloudpanel.io',
        ];

        if (
            in_array($normalized, $prohibited, true)
            || str_ends_with($normalized, '.schoolwala.com')
            || str_ends_with($normalized, '.enexaerp.in')
        ) {
            throw ValidationException::withMessages([
                'domain' => ['This domain is reserved by SchoolWala ERP and cannot be connected as a custom domain.'],
            ]);
        }

        $query = SchoolDomain::where('domain', $normalized);
        if ($ignoreDomainId) {
            $query->where('id', '!=', $ignoreDomainId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'domain' => ["The domain '{$normalized}' is already connected to another school in the system."],
            ]);
        }

        return $normalized;
    }

    public function isApexDomain(string $domain): bool
    {
        $domain = $this->normalize($domain);
        $parts = explode('.', $domain);
        $count = count($parts);

        if ($count <= 1) {
            return false;
        }
        if ($count === 2) {
            return true;
        }

        $twoPartSuffixes = [
            'ind.in', 'co.in', 'net.in', 'org.in', 'edu.in', 'ac.in',
            'co.uk', 'org.uk', 'me.uk', 'ac.uk',
            'com.au', 'net.au', 'org.au', 'edu.au',
            'co.nz', 'net.nz', 'org.nz',
            'co.za', 'org.za',
        ];

        $lastTwo = $parts[$count - 2] . '.' . $parts[$count - 1];
        if (in_array($lastTwo, $twoPartSuffixes, true) && $count === 3) {
            return true;
        }

        return false;
    }
}
