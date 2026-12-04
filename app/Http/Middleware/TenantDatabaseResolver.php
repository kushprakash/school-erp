<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantDatabaseResolver
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $rawHost = $request->header('X-Custom-Domain') ?: $request->header('X-Forwarded-Host') ?: $request->getHost();
        $host = strtolower(explode(':', trim((string) $rawHost))[0]);
        $isMasterPath = $request->is('master')
            || $request->is('master/*')
            || $request->is('api/master')
            || $request->is('api/master/*')
            || $request->is('api/public')
            || $request->is('api/public/*')
            || $request->is('api/school/renew/*')
            || $request->is('api/partner')
            || $request->is('api/partner/*');

        if ($isMasterPath) {
            // Keep master database connection
            return $next($request);
        }

        $school = null;

        // 1. Fallback for testing/debugging via header, query param, or session
        if ($request->header('X-School-Code')) {
            $code = strtoupper($request->header('X-School-Code'));
            $school = \App\Models\School::where('school_code', $code)->first();
            if ($school) {
                session(['current_school_code' => $code]);
            }
        } elseif ($request->filled('school_code')) {
            $code = strtoupper(trim((string) $request->input('school_code')));
            $school = \App\Models\School::where('school_code', $code)->first();
            if ($school) {
                session(['current_school_code' => $code]);
            }
        }
        if (!$school && session()->has('current_school_code')) {
            $school = \App\Models\School::where('school_code', session('current_school_code'))->first();
        }

        // 2. Resolve via Domain / Subdomain if not resolved by testing fallback
        if (!$school) {
            $subdomain = null;
            $hostParts = explode('.', $host);

            // e.g., ps001.schoolwala.com, ps001.enexaerp.in, or ps001.localhost
            if (count($hostParts) > 1) {
                $lastTwo = implode('.', array_slice($hostParts, -2));
                if (in_array($lastTwo, ['schoolwala.com', 'enexaerp.in', 'localhost'], true)) {
                    $subdomain = $hostParts[0];
                    if (in_array($subdomain, ['www', 'schoolwala', 'enexaerp', 'master'], true)) {
                        $subdomain = null;
                    }
                }
            }

            if ($subdomain) {
                $school = \App\Models\School::where('subdomain', $subdomain)->where('status', 'active')->first();
            } else {
                // Check custom domains mapping
                $schoolDomain = \App\Models\SchoolDomain::where('domain', $host)->where('status', 'active')->first();
                if ($schoolDomain) {
                    $school = $schoolDomain->school;
                } else {
                    // Check direct custom domain field in schools table
                    $school = \App\Models\School::where('custom_domain', $host)->where('status', 'active')->first();
                }
            }
        }

        // 3. Connect to Tenant Database if school is found
        if ($school) {
            // Update tenant database connection config on the fly
            config([
                'database.connections.tenant.host' => $school->database_host ?? '127.0.0.1',
                'database.connections.tenant.port' => '3306',
                'database.connections.tenant.database' => $school->database_name,
                'database.connections.tenant.username' => $school->database_username ?? 'root',
                'database.connections.tenant.password' => $school->database_password ?? '',
            ]);

            // Clear old instances and set connection as default
            \Illuminate\Support\Facades\DB::purge('tenant');
            \Illuminate\Support\Facades\DB::setDefaultConnection('tenant');

            // Share current school instance globally
            app()->instance('current_school', $school);
            \Illuminate\Support\Facades\View::share('current_school', $school);

            // Block any ERP write/insert action if no active Academic Session exists yet
            if (
                $request->is('api/school/*')
                && in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)
                && session()->has('school_user_logged_in')
                && !$request->is(
                    'api/school/login',
                    'api/school/logout',
                    'api/school/select-school',
                    'api/school/switch-session',
                    'api/school/admin/academic-sessions',
                    'api/school/admin/academic-sessions/*',
                    'api/school/settings',
                    'api/school/settings/*',
                    'api/school/profile',
                    'api/school/website-cms',
                    'api/school/domains',
                    'api/school/domains/*',
                    'api/school/public-site/*',
                    'api/school/renew/*'
                )
            ) {
                $hasActiveSession = false;
                try {
                    $hasActiveSession = \App\Models\AcademicSession::where('status', 'active')->exists();
                } catch (\Throwable $e) {
                    $hasActiveSession = true;
                }
                if (!$hasActiveSession) {
                    return response()->json([
                        'message' => 'Please create an Active Academic Session first before adding or modifying any records.',
                        'requires_session' => true,
                    ], 422);
                }
            }
        }

        return $next($request);
    }
}
