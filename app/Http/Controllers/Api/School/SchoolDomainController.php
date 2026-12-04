<?php

namespace App\Http\Controllers\Api\School;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\SchoolDomain;
use App\Services\Domain\DnsVerificationService;
use App\Services\Domain\DomainProvisioningService;
use App\Services\Domain\DomainValidationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SchoolDomainController extends Controller
{
    public function __construct(
        protected DomainValidationService $validationService,
        protected DnsVerificationService $dnsService,
        protected DomainProvisioningService $provisioningService
    ) {}

    protected function resolveCurrentSchool(Request $request): ?School
    {
        if (app()->bound('current_school')) {
            $school = app('current_school');
            if ($school instanceof School) {
                return $school;
            }
        }

        $code = $request->header('X-School-Code')
            ?: $request->query('school_code')
            ?: ($request->hasSession() ? session('current_school_code') : null);

        if ($code) {
            return School::where('school_code', strtoupper(trim((string) $code)))->first();
        }

        return null;
    }

    public function getDomain(Request $request): JsonResponse
    {
        $school = $this->resolveCurrentSchool($request);
        if (!$school || !session()->has('school_user_logged_in')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized or school session expired.'], 401);
        }

        $domainRecord = SchoolDomain::where('school_id', $school->id)
            ->where('domain', 'not like', '%.schoolwala.com')
            ->with(['logs' => fn ($q) => $q->latest()->limit(10)])
            ->latest()
            ->first();

        $serverIp = $this->dnsService->getExpectedServerIp();
        $appHost = $request->getSchemeAndHttpHost();

        return response()->json([
            'success' => true,
            'school_code' => $school->school_code,
            'school_name' => $school->school_name,
            'default_portal_url' => "{$appHost}/school/{$school->school_code}",
            'server_ip' => $serverIp,
            'domain' => $domainRecord ? [
                'id' => $domainRecord->id,
                'domain' => $domainRecord->domain,
                'www_enabled' => (bool) $domainRecord->www_enabled,
                'verification_token' => $domainRecord->verification_token,
                'dns_status' => $domainRecord->dns_status ?? 'pending',
                'ssl_status' => $domainRecord->ssl_status ?? 'pending',
                'status' => $domainRecord->status,
                'ssl_expiry_at' => $domainRecord->ssl_expiry_at?->toIso8601String(),
                'verified_at' => $domainRecord->verified_at?->toIso8601String(),
                'activated_at' => $domainRecord->activated_at?->toIso8601String(),
                'error_message' => $domainRecord->error_message,
                'created_at' => $domainRecord->created_at?->toIso8601String(),
                'logs' => $domainRecord->logs,
            ] : null,
            'dns_instructions' => $domainRecord ? $this->buildDnsInstructions($domainRecord, $serverIp) : null,
        ]);
    }

    public function connectDomain(Request $request): JsonResponse
    {
        $school = $this->resolveCurrentSchool($request);
        if (!$school || !session()->has('school_user_logged_in')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized or school session expired.'], 401);
        }

        $request->validate([
            'domain' => 'required|string|max:255',
            'www_enabled' => 'nullable|boolean',
        ]);

        try {
            $normalizedDomain = $this->validationService->validate($request->input('domain'));
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->flatten()->first() ?: 'Invalid domain name.',
                'errors' => $e->errors(),
            ], 422);
        }

        $existing = SchoolDomain::where('school_id', $school->id)
            ->where('domain', 'not like', '%.schoolwala.com')
            ->first();

        if ($existing) {
            $this->provisioningService->removeConfiguration($existing);
            $existing->forceDelete();
        }

        $verificationToken = 'school-verify-' . Str::random(24);
        $wwwEnabled = $request->boolean('www_enabled', true);

        $domainRecord = SchoolDomain::create([
            'school_id' => $school->id,
            'domain' => $normalizedDomain,
            'www_enabled' => $wwwEnabled,
            'verification_token' => $verificationToken,
            'dns_status' => 'pending',
            'ssl_status' => 'pending',
            'is_primary' => true,
            'status' => 'pending',
        ]);

        $domainRecord->log('registered', 'info', "Domain {$normalizedDomain} registered. Waiting for DNS configuration.");

        $serverIp = $this->dnsService->getExpectedServerIp();

        return response()->json([
            'success' => true,
            'message' => 'Domain registered! Configure the DNS records below and click Verify DNS.',
            'domain' => $domainRecord,
            'dns_instructions' => $this->buildDnsInstructions($domainRecord, $serverIp),
        ], 201);
    }

    public function verifyDomain(Request $request, int $id): JsonResponse
    {
        $school = $this->resolveCurrentSchool($request);
        if (!$school || !session()->has('school_user_logged_in')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 401);
        }

        $domainRecord = SchoolDomain::where('id', $id)->where('school_id', $school->id)->first();
        if (!$domainRecord) {
            return response()->json(['success' => false, 'message' => 'Domain record not found.'], 404);
        }

        $domainRecord->update(['status' => 'verifying', 'error_message' => null]);
        $domainRecord->log('dns_check', 'info', 'Running live DNS lookup (A, TXT, www)...');

        $dnsResult = $this->dnsService->verify($domainRecord);

        if (!$dnsResult['success']) {
            $errMsg = implode(' ', $dnsResult['errors']);
            $domainRecord->update([
                'dns_status' => 'failed',
                'status' => 'pending',
                'error_message' => $errMsg,
            ]);
            $domainRecord->log('dns_check', 'failed', $errMsg);

            return response()->json([
                'success' => false,
                'message' => 'DNS verification failed. Please verify your DNS records and wait for propagation.',
                'dns_result' => $dnsResult,
                'domain' => $domainRecord->fresh('logs'),
            ], 422);
        }

        $domainRecord->update([
            'dns_status' => 'verified',
            'verified_at' => now(),
            'error_message' => null,
        ]);
        $domainRecord->log('dns_check', 'success', 'All DNS records (A, TXT, www) verified successfully!');

        $school->update(['custom_domain' => $domainRecord->domain]);
        $provisionRes = $this->provisioningService->provision($domainRecord);

        return response()->json([
            'success' => $provisionRes['success'],
            'message' => $provisionRes['message'],
            'dns_result' => $dnsResult,
            'domain' => $domainRecord->fresh('logs'),
        ]);
    }

    public function retryDomain(Request $request, int $id): JsonResponse
    {
        return $this->verifyDomain($request, $id);
    }

    public function removeDomain(Request $request, int $id): JsonResponse
    {
        $school = $this->resolveCurrentSchool($request);
        if (!$school || !session()->has('school_user_logged_in')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 401);
        }

        $domainRecord = SchoolDomain::where('id', $id)->where('school_id', $school->id)->first();
        if (!$domainRecord) {
            return response()->json(['success' => false, 'message' => 'Domain record not found.'], 404);
        }

        $this->provisioningService->removeConfiguration($domainRecord);
        if ($school->custom_domain === $domainRecord->domain) {
            $school->update(['custom_domain' => null]);
        }
        $domainRecord->forceDelete();

        return response()->json([
            'success' => true,
            'message' => 'Custom domain removed successfully.',
        ]);
    }

    protected function buildDnsInstructions(SchoolDomain $domainRecord, string $serverIp): array
    {
        return [
            'root' => [
                'type' => 'A',
                'host' => '@',
                'value' => $serverIp,
                'description' => 'Points your root domain to SchoolWala ERP server',
            ],
            'www' => [
                'type' => 'CNAME',
                'host' => 'www',
                'value' => $domainRecord->domain,
                'description' => 'Redirects www traffic to your primary domain',
            ],
            'txt' => [
                'type' => 'TXT',
                'host' => "_school-verification.{$domainRecord->domain}",
                'value' => $domainRecord->verification_token,
                'description' => 'Verifies domain ownership',
            ],
        ];
    }
}
