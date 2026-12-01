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
                'database_host' => '127.0.0.1',
                'database_username' => 'root',
                'database_password' => '',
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
                'database.connections.tenant.host' => '127.0.0.1',
                'database.connections.tenant.database' => $dbName,
                'database.connections.tenant.username' => 'root',
                'database.connections.tenant.password' => '',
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
                'caption' => "{$school->school_name} is now live on SchoolWala Cloud ERP.",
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
                    \Illuminate\Support\Facades\Mail::mailer('enexa_smtp')->raw(
                        "Welcome to SchoolWala ERP!\n\nSchool Name: {$school->school_name}\nSchool Code: {$schoolCode}\nLogin Email: {$validated['email']}\nPassword: password\nPlan: {$plan->name}\nExpiry Date: {$subscription->end_date}",
                        function ($m) use ($validated, $mailCfg, $school) {
                            $m->from($mailCfg['from_address'], $mailCfg['from_name'])
                              ->to($validated['email'], $validated['owner_name'])
                              ->subject("SchoolWala ERP Activated - {$school->school_name} ({$school->school_code})");
                        }
                    );
                }
            } catch (\Throwable $mailErr) {
                // Non-blocking mail fallback
            }

            return response()->json([
                'message' => 'Payment verified & School onboarded successfully!',
                'credentials' => [
                    'school_code' => $schoolCode,
                    'school_name' => $school->school_name,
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
}
