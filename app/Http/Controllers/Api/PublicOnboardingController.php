<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Models\PartnerPassbook;
use App\Models\Plan;
use App\Models\Promotion;
use App\Models\School;
use App\Models\SchoolDomain;
use App\Models\SchoolStatistic;
use App\Models\SiteSetting;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PublicOnboardingController extends Controller
{
    public function verifyReferral(Request $request)
    {
        $code = strtoupper(trim((string) $request->query('code', '')));
        if (!$code) {
            return response()->json(['valid' => false, 'message' => 'Enter a referral code.'], 422);
        }

        $partner = Partner::where('referral_code', $code)->where('status', 'active')->first();
        if (!$partner) {
            return response()->json(['valid' => false, 'message' => 'Invalid or inactive referral code.'], 404);
        }

        return response()->json([
            'valid' => true,
            'partner_name' => $partner->name,
            'referral_code' => $partner->referral_code,
        ]);
    }

    /**
     * Step 1: Validate onboarding details, cache metadata, and generate UPI QR + Intent
     */
    public function initiateQr(Request $request)
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:mysql.plans,id',
            'referral_code' => 'nullable|string|max:50',
            'school_name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'mobile' => 'required|string|max:20',
            'email' => 'required|email|max:255',
        ]);

        if (!empty($validated['referral_code'])) {
            $partner = Partner::where('referral_code', strtoupper(trim($validated['referral_code'])))
                ->where('status', 'active')
                ->first();
            if (!$partner) {
                return response()->json(['message' => 'Invalid or inactive Referral Code. Leave blank if you do not have one.'], 422);
            }
        }

        $plan = Plan::findOrFail($validated['plan_id']);
        $vpa = config('services.paytm.upi', 'paytm.s1lcife@pty');
        $mid = config('services.paytm.key', 'oMLHAD02125387471881');
        $paytmSign = config('services.paytm.salt', '');
        $merchantName = 'SchoolWala ERP';

        $amount = (float) $plan->price;
        $formattedAmount = number_format($amount, 2, '.', '');
        $txnid = 'PG' . rand(111, 999) . time();

        if (config('services.enexa_pay.enabled')) {
            $orderId = 'ENX_SCH_' . time() . '_' . strtoupper(Str::random(6));
            $bridge = $this->initiateEnexaOrder(
                orderId: $orderId,
                amount: $amount,
                customerName: $validated['owner_name'],
                customerEmail: $validated['email'],
                customerPhone: preg_replace('/[^0-9]/', '', (string) $validated['mobile']) ?: null,
                notes: ['type' => 'school_onboard', 'plan_id' => $plan->id]
            );

            if (! $bridge['success']) {
                return response()->json(['message' => $bridge['message']], 502);
            }

            $metadata = array_merge($validated, [
                'order_id' => $orderId,
                'txnid' => $txnid,
                'bridge_token' => $bridge['bridge_token'],
                'checkout_url' => $bridge['checkout_url'],
                'plan_name' => $plan->name,
                'amount' => $amount,
            ]);

            Cache::put("school_onboard_order_{$orderId}", $metadata, now()->addHours(6));

            return response()->json([
                'success' => true,
                'gateway' => 'enexa_razorpay',
                'order_id' => $orderId,
                'bridge_token' => $bridge['bridge_token'],
                'checkout_url' => $bridge['checkout_url'],
                'amount' => $amount,
                'formatted_amount' => number_format($amount, 2),
                'plan_name' => $plan->name,
            ]);
        }

        $orderId = 'PTM_' . time() . '_' . strtoupper(Str::random(6));

        $paytmIntent = 'paytmmp://cash_wallet?pa=' . rawurlencode($vpa)
            . '&pn=' . rawurlencode('INDIA')
            . '&am=' . $formattedAmount
            . '&cu=INR'
            . '&tn=' . rawurlencode($txnid)
            . '&tr=' . rawurlencode($orderId)
            . '&mc=4722'
            . '&sign=' . rawurlencode($paytmSign)
            . '&featuretype=money_transfer';

        $upiIntentUrl = 'upi://pay?pa=' . rawurlencode($vpa)
            . '&pn=' . rawurlencode('INDIA')
            . '&am=' . $formattedAmount
            . '&tn=' . rawurlencode($txnid)
            . '&tr=' . rawurlencode($orderId);

        $qrImageUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&margin=8&data=' . urlencode($upiIntentUrl);

        $metadata = array_merge($validated, [
            'order_id' => $orderId,
            'txnid' => $txnid,
            'plan_name' => $plan->name,
            'amount' => $amount,
        ]);

        Cache::put("school_onboard_order_{$orderId}", $metadata, now()->addHours(6));

        return response()->json([
            'order_id' => $orderId,
            'amount' => $amount,
            'formatted_amount' => number_format($amount, 2),
            'vpa' => $vpa,
            'mid' => $mid,
            'merchant_name' => $merchantName,
            'plan_name' => $plan->name,
            'paytm_intent' => $paytmIntent,
            'upi_intent_url' => $upiIntentUrl,
            'qr_image_url' => $qrImageUrl,
        ]);
    }

    /**
     * Poll Paytm Gateway Order Status API
     */
    public function checkOrderStatus(Request $request)
    {
        $orderId = $request->query('order_id') ?: $request->input('order_id');
        if (!$orderId) {
            return response()->json(['success' => false, 'status' => 'INVALID', 'message' => 'Order ID required.'], 422);
        }

        return response()->json($this->queryPaytmOrderStatus($orderId));
    }

    protected function queryPaytmOrderStatus(string $orderId): array
    {
        if (config('services.enexa_pay.enabled')) {
            return $this->queryEnexaOrderStatus($orderId);
        }

        $mid = config('services.paytm.key', 'oMLHAD02125387471881');
        $jsonData = json_encode(['MID' => $mid, 'ORDERID' => $orderId]);
        $url = 'https://securegw.paytm.in/order/status?JsonData=' . urlencode($jsonData);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 8);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        Log::info("Paytm queryOrderStatus [{$orderId}] HTTP {$httpCode}: err={$curlErr}, body=" . substr((string) $response, 0, 300));

        $decoded = $response ? json_decode($response, true) : null;
        if ($decoded && ($decoded['STATUS'] ?? '') === 'TXN_SUCCESS') {
            return [
                'success' => true,
                'status' => 'TXN_SUCCESS',
                'order_id' => $orderId,
                'txn_id' => $decoded['BANKTXNID'] ?? ($decoded['TXNID'] ?? null),
                'resp_msg' => $decoded['RESPMSG'] ?? 'Txn Success',
            ];
        }

        if (!$decoded && $httpCode === 403) {
            return [
                'success' => false,
                'status' => 'GATEWAY_BLOCKED',
                'order_id' => $orderId,
                'http_code' => 403,
                'resp_msg' => 'Paytm /order/status returned HTTP 403 (Akamai Access Denied). Use Paytm v3/order/status with Merchant Key or check from whitelisted server.',
            ];
        }

        return [
            'success' => false,
            'status' => $decoded['STATUS'] ?? 'PENDING',
            'order_id' => $orderId,
            'resp_code' => (string) ($decoded['RESPCODE'] ?? ''),
            'resp_msg' => $decoded['RESPMSG'] ?? 'Waiting for payment confirmation',
        ];
    }

    /**
     * Step 2: Strictly verify Paytm TXN_SUCCESS & provision the school + partner commission
     */
    public function verifyAndOnboard(Request $request)
    {
        $request->validate([
            'order_id' => 'required|string',
        ]);

        $orderId = $request->order_id;
        $metadata = Cache::get("school_onboard_order_{$orderId}");
        if (!$metadata && is_array($request->input('school_data'))) {
            $sd = $request->input('school_data');
            if (!empty($sd['plan_id']) && !empty($sd['school_name']) && !empty($sd['owner_name']) && !empty($sd['mobile']) && !empty($sd['email'])) {
                $metadata = [
                    'plan_id' => $sd['plan_id'],
                    'referral_code' => $sd['referral_code'] ?? null,
                    'school_name' => $sd['school_name'],
                    'owner_name' => $sd['owner_name'],
                    'mobile' => $sd['mobile'],
                    'email' => $sd['email'],
                ];
            }
        }
        if (!$metadata) {
            return response()->json(['message' => 'Payment session expired. Please fill the signup form again.'], 422);
        }

        // Strict Paytm Gateway verification (same as shoppy)
        $paytmStatus = $this->queryPaytmOrderStatus($orderId);
        if (($paytmStatus['status'] ?? '') !== 'TXN_SUCCESS') {
            return response()->json([
                'success' => false,
                'status' => $paytmStatus['status'] ?? 'PENDING',
                'message' => 'Payment not received yet (' . ($paytmStatus['resp_msg'] ?? 'PENDING') . '). Please scan & pay via UPI.',
            ], 402);
        }

        $res = $this->provisionSchool($metadata);
        if ($res->getStatusCode() === 201) {
            Cache::forget("school_onboard_order_{$orderId}");
        }
        return $res;
    }

    public function onboard(Request $request)
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:mysql.plans,id',
            'referral_code' => 'nullable|string|max:50',
            'school_name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'mobile' => 'required|string|max:20',
            'email' => 'required|email|max:255',
        ]);

        return $this->provisionSchool($validated);
    }

    protected function provisionSchool(array $validated)
    {
        set_time_limit(0);

        $partner = null;
        if (!empty($validated['referral_code'])) {
            $partner = Partner::where('referral_code', strtoupper(trim($validated['referral_code'])))
                ->where('status', 'active')
                ->first();
            if (!$partner) {
                return response()->json(['message' => 'Invalid or inactive Referral Code.'], 422);
            }
        }

        do {
            $schoolCode = 'SCH' . random_int(10000, 99999);
        } while (School::where('school_code', $schoolCode)->exists());

        $baseSubdomain = Str::slug($validated['school_name']) ?: 'school';
        $subdomain = $baseSubdomain . '-' . strtolower($schoolCode);
        $dbName = 'school_' . strtolower($schoolCode);
        $plan = Plan::findOrFail($validated['plan_id']);

        try {
            $dbHost = config('database.connections.mysql.host', '127.0.0.1');
            $dbUser = config('database.connections.mysql.username', 'root');
            $dbPass = config('database.connections.mysql.password', '');

            DB::connection('mysql')->statement("CREATE DATABASE IF NOT EXISTS `{$dbName}`");

            $school = School::create([
                'school_code' => $schoolCode,
                'school_name' => $validated['school_name'],
                'owner_name' => $validated['owner_name'],
                'mobile' => $validated['mobile'],
                'email' => $validated['email'],
                'logo' => null,
                'favicon' => null,
                'theme_color' => '#0ea5e9',
                'database_name' => $dbName,
                'database_host' => $dbHost,
                'database_username' => $dbUser,
                'database_password' => $dbPass,
                'subdomain' => $subdomain,
                'custom_domain' => null,
                'status' => 'active',
                'plan_id' => $plan->id,
                'partner_id' => $partner?->id,
                'referral_code_used' => $partner?->referral_code,
            ]);

            SchoolDomain::create([
                'school_id' => $school->id,
                'domain' => $subdomain . '.schoolwala.com',
                'is_primary' => true,
                'status' => 'active',
            ]);

            $subscription = Subscription::create([
                'school_id' => $school->id,
                'plan_id' => $plan->id,
                'amount' => $plan->price,
                'start_date' => now()->toDateString(),
                'end_date' => now()->addMonthNoOverflow()->toDateString(),
                'status' => 'active',
            ]);

            if ($partner) {
                $commissionAmount = round(($plan->price * $partner->commission_percent) / 100, 2);
                PartnerPassbook::create([
                    'partner_id' => $partner->id,
                    'school_id' => $school->id,
                    'subscription_id' => $subscription->id,
                    'type' => 'onboard',
                    'plan_name' => $plan->name,
                    'plan_amount' => $plan->price,
                    'commission_percent' => $partner->commission_percent,
                    'commission_amount' => $commissionAmount,
                    'payout_date' => now()->addMonthNoOverflow()->startOfMonth()->toDateString(),
                    'payout_status' => 'pending',
                ]);
            }

            config([
                'database.connections.tenant.host' => $dbHost,
                'database.connections.tenant.database' => $dbName,
                'database.connections.tenant.username' => $dbUser,
                'database.connections.tenant.password' => $dbPass,
            ]);
            DB::purge('tenant');

            $schemaPath = database_path('schema/tenant-schema.sql');
            if (file_exists($schemaPath)) {
                $sql = "SET FOREIGN_KEY_CHECKS=0;\n" . file_get_contents($schemaPath) . "\nSET FOREIGN_KEY_CHECKS=1;\n";
                DB::connection('tenant')->unprepared($sql);
            } else {
                Artisan::call('migrate', ['--database' => 'tenant', '--path' => 'database/migrations/tenant', '--force' => true]);
            }

            config(['tenant.current_school_id' => $school->id]);
            Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\TenantDatabaseSeeder', '--force' => true]);

            $branch = \App\Models\Branch::create([
                'name' => 'Main Branch',
                'code' => $schoolCode . '-MAIN',
                'address' => $validated['school_name'] . ' Campus',
                'mobile' => $validated['mobile'],
                'email' => $validated['email'],
                'status' => 'active',
            ]);

            \Database\Seeders\TenantDatabaseSeeder::seedBranchDefaults($branch->id);

            $schoolAdminRole = \App\Models\Role::where('name', 'School Admin')->first();
            $adminUser = \App\Models\User::create([
                'branch_id' => $branch->id,
                'role_id' => $schoolAdminRole ? $schoolAdminRole->id : null,
                'name' => $validated['owner_name'],
                'mobile' => $validated['mobile'],
                'email' => $validated['email'],
                'password' => bcrypt('password'),
                'status' => 'active',
            ]);

            $deptId = \App\Models\Department::where('name', 'Administration')->value('id') ?? \App\Models\Department::value('id') ?? 1;
            $desigId = \App\Models\Designation::where('name', 'Principal')->value('id') ?? \App\Models\Designation::value('id') ?? 1;

            \App\Models\Employee::create([
                'branch_id' => $branch->id,
                'user_id' => $adminUser->id,
                'department_id' => $deptId,
                'designation_id' => $desigId,
                'employee_code' => 'EMP001',
                'name' => $validated['owner_name'],
                'email' => $validated['email'],
                'mobile' => $validated['mobile'],
                'joining_date' => now()->toDateString(),
                'status' => 'active',
            ]);

            SchoolStatistic::create([
                'school_id' => $school->id,
                'students' => 0,
                'teachers' => 0,
                'branches' => 1,
                'fee_collection' => 0.00,
                'last_sync' => now(),
            ]);

            Promotion::create([
                'school_id' => $school->id,
                'school_name' => $school->school_name,
                'school_code' => $school->school_code,
                'tagline' => 'Newly Onboarded • ' . $plan->name,
                'image_url' => '/images/hero-school-erp-3d.jpg',
                'caption' => "{$school->school_name} is now live on Enexa ERP.",
                'status' => 'active',
            ]);

            // Send welcome credentials email via services.enexa_mail
            try {
                $mailCfg = config('services.enexa_mail');
                if (!empty($mailCfg['host']) && !empty($mailCfg['username'])) {
                    config([
                        'mail.mailers.enexa_smtp' => [
                            'transport' => 'smtp',
                            'host' => $mailCfg['host'],
                            'port' => $mailCfg['port'],
                            'encryption' => $mailCfg['encryption'],
                            'username' => $mailCfg['username'],
                            'password' => $mailCfg['password'],
                            'local_domain' => $mailCfg['ehlo_domain'] ?? 'enexa.in',
                        ],
                    ]);
                    $appUrl = rtrim((string) config('app.url', 'https://enexaerp.in'), '/');
                    $emailData = [
                        'ownerName' => $validated['owner_name'],
                        'schoolName' => $school->school_name,
                        'schoolCode' => $schoolCode,
                        'employeeCode' => 'EMP001',
                        'email' => $validated['email'],
                        'password' => 'password',
                        'planName' => $plan->name,
                        'expiryDate' => $subscription->end_date,
                        'loginUrl' => "{$appUrl}/school?school_code={$schoolCode}",
                        'websiteUrl' => "{$appUrl}/school/{$schoolCode}",
                    ];
                    \Illuminate\Support\Facades\Mail::mailer('enexa_smtp')->send(
                        ['emails.welcome_school', 'emails.welcome_school_plain'],
                        $emailData,
                        function ($m) use ($validated, $mailCfg, $school) {
                            $m->from($mailCfg['from_address'], $mailCfg['from_name'] ?: 'Enexa ERP')
                              ->to($validated['email'], $validated['owner_name'])
                              ->subject("Welcome to Enexa ERP — {$school->school_name} ({$school->school_code}) Activated!");
                        }
                    );
                }
            } catch (\Throwable $mailErr) {
                // Non-blocking mail fallback
            }

            // Auto-login the newly created school admin so the user launches directly into the dashboard
            $currentSession = \App\Models\AcademicSession::where(function ($q) use ($branch) {
                $q->where('branch_id', $branch->id)->orWhereNull('branch_id');
            })->where('is_current', true)->first()
                ?? \App\Models\AcademicSession::where('status', 'active')->orderBy('start_date', 'desc')->first();

            session([
                'current_school_code' => $school->school_code,
                'school_user_logged_in' => true,
                'school_user_id' => $adminUser->id,
                'school_user_name' => $adminUser->name,
                'school_user_employee_code' => 'EMP001',
                'school_user_role' => $schoolAdminRole ? $schoolAdminRole->name : 'School Admin',
                'school_user_branch_id' => $branch->id,
                'school_academic_session_id' => $currentSession?->id,
                'school_academic_session_name' => $currentSession?->session_name ?? 'Current',
            ]);

            return response()->json([
                'message' => 'Payment verified & School onboarded successfully!',
                'auto_logged_in' => true,
                'credentials' => [
                    'school_code' => $schoolCode,
                    'school_name' => $school->school_name,
                    'database_name' => $dbName,
                    'employee_code' => 'EMP001',
                    'email' => $validated['email'],
                    'password' => 'password',
                    'plan_name' => $plan->name,
                    'expiry_date' => $subscription->end_date,
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Onboarding Failed: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Initiate School Subscription Renewal via Enexa Razorpay Bridge
     */
    public function initiateRenewal(Request $request)
    {
        $validated = $request->validate([
            'school_code' => 'required|string|max:64',
            'plan_id' => 'nullable|exists:mysql.plans,id',
        ]);

        $school = School::with(['plan', 'latestSubscription'])
            ->where('school_code', strtoupper(trim($validated['school_code'])))
            ->first();

        if (! $school) {
            return response()->json(['success' => false, 'message' => 'School not found.'], 404);
        }

        $plan = ! empty($validated['plan_id']) ? Plan::findOrFail($validated['plan_id']) : $school->plan;
        if (! $plan) {
            return response()->json(['success' => false, 'message' => 'No plan attached to this school.'], 422);
        }

        $orderId = 'ENX_REN_' . time() . '_' . strtoupper(Str::random(6));
        $amount = (float) $plan->price;

        $bridge = $this->initiateEnexaOrder(
            orderId: $orderId,
            amount: $amount,
            customerName: $school->owner_name ?: $school->school_name,
            customerEmail: $school->email,
            customerPhone: preg_replace('/[^0-9]/', '', (string) $school->mobile) ?: null,
            notes: ['type' => 'school_renew', 'plan_id' => $plan->id]
        );

        if (! $bridge['success']) {
            return response()->json(['success' => false, 'message' => $bridge['message']], 502);
        }

        Cache::put("school_renew_order_{$orderId}", [
            'school_id' => $school->id,
            'school_code' => $school->school_code,
            'plan_id' => $plan->id,
            'amount' => $amount,
            'bridge_token' => $bridge['bridge_token'],
        ], now()->addHours(6));

        return response()->json([
            'success' => true,
            'gateway' => 'enexa_razorpay',
            'order_id' => $orderId,
            'bridge_token' => $bridge['bridge_token'],
            'checkout_url' => $bridge['checkout_url'],
            'amount' => $amount,
            'formatted_amount' => number_format($amount, 2),
            'plan_name' => $plan->name,
        ]);
    }

    /**
     * Poll School Renewal Order Status
     */
    public function checkRenewalStatus(Request $request)
    {
        $orderId = $request->query('order_id') ?: $request->input('order_id');
        if (! $orderId) {
            return response()->json(['success' => false, 'status' => 'INVALID', 'message' => 'Order ID required.'], 422);
        }

        return response()->json($this->queryEnexaOrderStatus($orderId));
    }

    /**
     * Verify Payment & Renew School Subscription
     */
    public function verifyRenewal(Request $request)
    {
        $request->validate(['order_id' => 'required|string']);
        $orderId = $request->order_id;
        $metadata = Cache::get("school_renew_order_{$orderId}");

        if (! $metadata) {
            return response()->json(['success' => false, 'message' => 'Renewal session expired.'], 422);
        }

        $status = $this->queryEnexaOrderStatus($orderId);
        if (($status['status'] ?? '') !== 'TXN_SUCCESS') {
            return response()->json([
                'success' => false,
                'status' => $status['status'] ?? 'PENDING',
                'message' => 'Payment not completed yet.',
            ], 402);
        }

        $school = School::with(['partner', 'latestSubscription'])->findOrFail($metadata['school_id']);
        $plan = Plan::findOrFail($metadata['plan_id']);

        $baseDate = ($school->latestSubscription && $school->latestSubscription->end_date && now()->lt($school->latestSubscription->end_date))
            ? \Carbon\Carbon::parse($school->latestSubscription->end_date)
            : now();

        $sub = Subscription::create([
            'school_id' => $school->id,
            'plan_id' => $plan->id,
            'amount' => $plan->price,
            'start_date' => $baseDate->toDateString(),
            'end_date' => $baseDate->copy()->addMonthNoOverflow()->toDateString(),
            'status' => 'active',
        ]);

        $school->update(['plan_id' => $plan->id, 'status' => 'active']);

        if ($school->partner && $school->partner->status === 'active') {
            $commission = round(($plan->price * $school->partner->commission_percent) / 100, 2);
            PartnerPassbook::create([
                'partner_id' => $school->partner->id,
                'school_id' => $school->id,
                'subscription_id' => $sub->id,
                'type' => 'renewal',
                'plan_name' => $plan->name,
                'plan_amount' => $plan->price,
                'commission_percent' => $school->partner->commission_percent,
                'commission_amount' => $commission,
                'payout_date' => now()->addMonthNoOverflow()->startOfMonth()->toDateString(),
                'payout_status' => 'pending',
            ]);
        }

        Cache::forget("school_renew_order_{$orderId}");

        return response()->json([
            'success' => true,
            'message' => "Renewed '{$school->school_name}' until {$sub->end_date}.",
            'subscription' => $sub,
            'valid_until' => $sub->end_date,
        ]);
    }

    protected function initiateEnexaOrder(
        string $orderId,
        float $amount,
        ?string $customerName,
        ?string $customerEmail,
        ?string $customerPhone,
        array $notes = []
    ): array {
        try {
            $res = Http::timeout(15)->withHeaders([
                'X-API-KEY' => (string) config('services.enexa_pay.key'),
                'X-API-SECRET' => (string) config('services.enexa_pay.secret'),
                'Accept' => 'application/json',
            ])->post(config('services.enexa_pay.url') . '/api/v1/payments/initiate', [
                'order_ref' => $orderId,
                'amount' => $amount,
                'currency' => 'INR',
                'mode' => 'popup',
                'customer_name' => $customerName,
                'customer_email' => $customerEmail,
                'customer_phone' => $customerPhone,
                'notes' => $notes,
            ]);

            $json = $res->json();
            if (! $res->successful() || empty($json['success'])) {
                return [
                    'success' => false,
                    'message' => $json['message'] ?? 'Could not initiate payment on Enexa Payment Gateway.',
                ];
            }

            return [
                'success' => true,
                'bridge_token' => $json['data']['bridge_token'] ?? null,
                'checkout_url' => $json['data']['checkout_url'] ?? null,
            ];
        } catch (\Throwable $e) {
            Log::error('Enexa PayBridge initiate error: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Payment gateway connection failed. Please try again.',
            ];
        }
    }

    protected function queryEnexaOrderStatus(string $orderId): array
    {
        try {
            $res = Http::timeout(12)->withHeaders([
                'X-API-KEY' => (string) config('services.enexa_pay.key'),
                'X-API-SECRET' => (string) config('services.enexa_pay.secret'),
                'Accept' => 'application/json',
            ])->post(config('services.enexa_pay.url') . '/api/v1/payments/verify', [
                'order_ref' => $orderId,
            ]);

            if (! $res->successful()) {
                return [
                    'success' => false,
                    'status' => 'PENDING',
                    'order_id' => $orderId,
                    'resp_msg' => 'Checking payment status...',
                ];
            }

            $json = $res->json();
            $data = $json['data'] ?? [];

            if (! empty($json['is_paid'])) {
                return [
                    'success' => true,
                    'status' => 'TXN_SUCCESS',
                    'order_id' => $orderId,
                    'txn_id' => $data['razorpay_payment_id'] ?? $orderId,
                    'resp_msg' => 'Payment verified via Razorpay!',
                ];
            }

            if (! empty($json['is_failed'])) {
                return [
                    'success' => false,
                    'status' => 'TXN_FAILURE',
                    'order_id' => $orderId,
                    'resp_msg' => $data['failure_reason'] ?? 'Payment failed or cancelled.',
                ];
            }
        } catch (\Throwable $e) {
            Log::warning("Enexa queryEnexaOrderStatus [{$orderId}]: " . $e->getMessage());
        }

        return [
            'success' => false,
            'status' => 'PENDING',
            'order_id' => $orderId,
            'resp_msg' => 'Waiting for payment confirmation...',
        ];
    }
}
