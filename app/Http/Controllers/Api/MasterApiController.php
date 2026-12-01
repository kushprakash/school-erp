<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Partner;
use App\Models\PartnerPassbook;
use App\Models\Plan;
use App\Models\Promotion;
use App\Models\School;
use App\Models\SchoolDomain;
use App\Models\SchoolStatistic;
use App\Models\SiteSetting;
use App\Models\Subscription;
use App\Models\SuperAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MasterApiController extends Controller
{
    public function me()
    {
        if (!session()->has('super_admin_logged_in')) {
            return response()->json(['authenticated' => false], 401);
        }

        return response()->json([
            'authenticated' => true,
            'name' => session('super_admin_name', 'Super Admin'),
            'role' => 'Super Admin',
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $admin = SuperAdmin::where('email', $request->email)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return response()->json(['message' => 'Invalid email or password.'], 422);
        }

        if ($admin->status !== 'active') {
            return response()->json(['message' => 'This account has been suspended.'], 403);
        }

        session([
            'super_admin_logged_in' => true,
            'super_admin_name' => $admin->name,
        ]);

        return response()->json([
            'authenticated' => true,
            'name' => $admin->name,
            'role' => 'Super Admin',
        ]);
    }

    public function logout()
    {
        session()->forget(['super_admin_logged_in', 'super_admin_name']);
        return response()->json(['authenticated' => false]);
    }

    public function publicPlans()
    {
        $plans = Plan::where('status', 'active')
            ->orderBy('min_students')
            ->orderBy('max_students')
            ->get();

        return response()->json(['plans' => $plans]);
    }

    public function publicSite()
    {
        $plans = Plan::where('status', 'active')
            ->orderBy('min_students')
            ->orderBy('max_students')
            ->get();

        $blogs = Blog::where('status', 'published')
            ->latest('id')
            ->take(6)
            ->get();

        $promotions = Promotion::where('status', 'active')
            ->latest('id')
            ->get();

        return response()->json([
            'settings' => SiteSetting::getAllWithDefaults(),
            'plans' => $plans,
            'blogs' => $blogs,
            'promotions' => $promotions,
        ]);
    }

    public function publicPromotions()
    {
        $promotions = Promotion::where('status', 'active')->latest('id')->get();
        return response()->json(['promotions' => $promotions]);
    }

    public function storePromotion(Request $request)
    {
        if (!session()->has('super_admin_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'school_name' => 'required|string|max:255',
            'school_code' => 'nullable|string|max:50',
            'tagline' => 'nullable|string|max:255',
            'image_url' => 'nullable|string|max:500',
            'caption' => 'nullable|string',
            'status' => 'nullable|in:active,inactive',
        ]);

        $imageUrl = $validated['image_url'] ?: '/images/hero-school-erp-3d.jpg';
        if ($request->hasFile('image_file')) {
            $request->validate(['image_file' => 'image|max:4096']);
            $dir = public_path('uploads/promotions');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('image_file');
            $filename = 'promo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $imageUrl = '/uploads/promotions/' . $filename;
        }

        $promo = Promotion::create([
            'school_name' => $validated['school_name'],
            'school_code' => $validated['school_code'] ?? null,
            'tagline' => $validated['tagline'] ?? 'Onboarded on SchoolWala ERP',
            'image_url' => $imageUrl,
            'caption' => $validated['caption'] ?? 'Digital Campus Powered by SchoolWala Cloud ERP.',
            'status' => $validated['status'] ?? 'active',
        ]);

        return response()->json(['message' => 'Promotion slide added.', 'promotion' => $promo], 201);
    }

    public function deletePromotion(int $id)
    {
        if (!session()->has('super_admin_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        Promotion::findOrFail($id)->delete();
        return response()->json(['message' => 'Promotion slide deleted.']);
    }

    public function publicBlogs()
    {
        $blogs = Blog::where('status', 'published')->latest('id')->get();
        return response()->json(['blogs' => $blogs]);
    }

    public function publicBlogDetail(string $slug)
    {
        $blog = Blog::where('slug', $slug)->where('status', 'published')->firstOrFail();
        return response()->json(['blog' => $blog]);
    }

    public function storeBlog(Request $request)
    {
        if (!session()->has('super_admin_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:mysql.blogs,slug',
            'category' => 'nullable|string|max:100',
            'read_time' => 'nullable|string|max:50',
            'image_url' => 'nullable|string|max:500',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'status' => 'nullable|in:published,draft',
        ]);

        $slug = $validated['slug'] ?: \Illuminate\Support\Str::slug($validated['title']) . '-' . time();
        $blog = Blog::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'] ?? 'School ERP',
            'read_time' => $validated['read_time'] ?? '4 min read',
            'image_url' => $validated['image_url'] ?: '/images/hero-school-erp-3d.jpg',
            'excerpt' => $validated['excerpt'] ?? \Illuminate\Support\Str::limit(strip_tags($validated['content']), 140),
            'content' => $validated['content'],
            'status' => $validated['status'] ?? 'published',
        ]);

        return response()->json(['message' => 'Blog published successfully.', 'blog' => $blog], 201);
    }

    public function updateBlog(Request $request, int $id)
    {
        if (!session()->has('super_admin_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $blog = Blog::findOrFail($id);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'read_time' => 'nullable|string|max:50',
            'image_url' => 'nullable|string|max:500',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'status' => 'nullable|in:published,draft',
        ]);

        $blog->update($validated);
        return response()->json(['message' => 'Blog updated successfully.', 'blog' => $blog]);
    }

    public function deleteBlog(int $id)
    {
        if (!session()->has('super_admin_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        Blog::findOrFail($id)->delete();
        return response()->json(['message' => 'Blog deleted successfully.']);
    }

    public function getSiteSettings()
    {
        if (!session()->has('super_admin_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return response()->json([
            'settings' => SiteSetting::getAllWithDefaults(),
        ]);
    }

    public function updateSiteSettings(Request $request)
    {
        if (!session()->has('super_admin_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $allowedKeys = array_keys(SiteSetting::defaults());
        foreach ($allowedKeys as $key) {
            if ($request->has($key)) {
                SiteSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => (string) $request->input($key, '')]
                );
            }
        }

        $uploads = [
            'logo_file' => 'logo_url',
            'footer_logo_file' => 'footer_logo_url',
            'favicon_file' => 'favicon_url',
        ];
        foreach ($uploads as $fileInput => $settingKey) {
            if ($request->hasFile($fileInput)) {
                $request->validate([$fileInput => 'image|max:2048']);
                $dir = public_path('uploads/site');
                if (!is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }
                $file = $request->file($fileInput);
                $filename = $settingKey . '_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move($dir, $filename);
                SiteSetting::updateOrCreate(['key' => $settingKey], ['value' => '/uploads/site/' . $filename]);
            }
        }

        return response()->json([
            'message' => 'Website settings updated successfully.',
            'settings' => SiteSetting::getAllWithDefaults(),
        ]);
    }

    public function storePlan(Request $request)
    {
        if (!session()->has('super_admin_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'min_students' => 'required|integer|min:1',
            'max_students' => 'required|integer|gte:min_students',
            'max_branches' => 'nullable|integer|min:1',
            'max_users' => 'nullable|integer|min:1',
            'status' => 'nullable|in:active,inactive',
        ]);

        $plan = Plan::create([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'min_students' => $validated['min_students'],
            'max_students' => $validated['max_students'],
            'max_branches' => $validated['max_branches'] ?? 5,
            'max_users' => $validated['max_users'] ?? 50,
            'status' => $validated['status'] ?? 'active',
        ]);

        return response()->json(['message' => 'Plan created successfully.', 'plan' => $plan], 201);
    }

    public function updatePlan(Request $request, int $id)
    {
        if (!session()->has('super_admin_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $plan = Plan::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'min_students' => 'required|integer|min:1',
            'max_students' => 'required|integer|gte:min_students',
            'max_branches' => 'nullable|integer|min:1',
            'max_users' => 'nullable|integer|min:1',
            'status' => 'nullable|in:active,inactive',
        ]);

        $plan->update($validated);
        return response()->json(['message' => 'Plan updated successfully.', 'plan' => $plan]);
    }

    public function deletePlan(int $id)
    {
        if (!session()->has('super_admin_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $plan = Plan::findOrFail($id);
        if ($plan->schools()->exists()) {
            return response()->json(['message' => 'Cannot delete a plan assigned to active schools.'], 422);
        }
        $plan->delete();
        return response()->json(['message' => 'Plan deleted successfully.']);
    }

    public function dashboard()
    {
        if (!session()->has('super_admin_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $schools = School::with(['plan', 'statistics', 'partner:id,name,referral_code', 'latestSubscription'])->get();
        $plans = Plan::orderBy('min_students')->orderBy('max_students')->get();
        $blogs = Blog::latest('id')->get();
        $promotions = Promotion::latest('id')->get();
        $partners = Partner::withCount('schools')->latest('id')->get();
        $passbooks = PartnerPassbook::with(['partner:id,name,referral_code', 'school:id,school_name,school_code'])->latest('id')->get();

        return response()->json([
            'adminName' => session('super_admin_name', 'Super Admin'),
            'masterDb' => config('database.connections.mysql.database'),
            'totalSchools' => $schools->count(),
            'activeSubscriptions' => $schools->where('status', 'active')->count(),
            'totalRevenue' => (float) Subscription::where('status', 'active')->sum('amount'),
            'schools' => $schools,
            'plans' => $plans,
            'blogs' => $blogs,
            'promotions' => $promotions,
            'partners' => $partners,
            'passbooks' => $passbooks,
        ]);
    }

    public function storePartner(Request $request)
    {
        if (!session()->has('super_admin_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:mysql.partners,email',
            'mobile' => 'nullable|string|max:20',
            'password' => 'required|string|min:4',
            'referral_code' => 'required|alpha_dash|unique:mysql.partners,referral_code',
            'commission_percent' => 'required|numeric|min:0|max:100',
        ]);

        $partner = Partner::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'mobile' => $validated['mobile'] ?? '',
            'password' => $validated['password'],
            'referral_code' => strtoupper($validated['referral_code']),
            'commission_percent' => $validated['commission_percent'],
            'status' => 'active',
        ]);

        return response()->json(['message' => 'Partner created successfully.', 'partner' => $partner], 201);
    }

    public function deletePartner(int $id)
    {
        if (!session()->has('super_admin_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
        Partner::findOrFail($id)->delete();
        return response()->json(['message' => 'Partner deleted.']);
    }

    public function payoutPassbook(Request $request, int $id)
    {
        if (!session()->has('super_admin_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $request->validate(['utr_number' => 'required|string|max:100']);
        $entry = PartnerPassbook::findOrFail($id);
        $entry->update([
            'payout_status' => 'credited',
            'utr_number' => $request->utr_number,
            'credited_at' => now(),
        ]);

        return response()->json(['message' => 'Payout marked credited with UTR.', 'passbook' => $entry]);
    }

    public function renewSchool(int $id)
    {
        if (!session()->has('super_admin_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $school = School::with(['plan', 'partner', 'latestSubscription'])->findOrFail($id);
        $plan = $school->plan;
        if (!$plan) {
            return response()->json(['message' => 'No plan attached to this school.'], 422);
        }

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

        return response()->json(['message' => "Renewed '{$school->school_name}' until {$sub->end_date}."]);
    }

    public function createSchool(Request $request)
    {
        set_time_limit(0);

        if (!session()->has('super_admin_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'school_code' => 'required|alpha_dash|unique:mysql.schools,school_code',
            'school_name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'mobile' => 'required|string|max:15',
            'subdomain' => 'required|alpha_dash|unique:mysql.schools,subdomain',
            'custom_domain' => 'nullable|string|unique:mysql.schools,custom_domain',
            'plan_id' => 'required|exists:mysql.plans,id',
            'theme_color' => 'required|string',
        ]);

        $dbName = 'school_' . strtolower($request->school_code);

        try {
            DB::connection('mysql')->statement("CREATE DATABASE IF NOT EXISTS `{$dbName}`");

            $school = School::create([
                'school_code' => strtoupper($request->school_code),
                'school_name' => $request->school_name,
                'owner_name' => $request->owner_name,
                'mobile' => $request->mobile,
                'email' => $request->email,
                'logo' => null,
                'favicon' => null,
                'theme_color' => $request->theme_color,
                'database_name' => $dbName,
                'database_host' => '127.0.0.1',
                'database_username' => 'root',
                'database_password' => '',
                'subdomain' => strtolower($request->subdomain),
                'custom_domain' => $request->custom_domain ? strtolower($request->custom_domain) : null,
                'status' => 'active',
                'plan_id' => $request->plan_id,
            ]);

            SchoolDomain::create([
                'school_id' => $school->id,
                'domain' => strtolower($request->subdomain) . '.schoolwala.com',
                'is_primary' => true,
                'status' => 'active',
            ]);

            if ($request->custom_domain) {
                $customDomain = strtolower(trim($request->custom_domain));
                SchoolDomain::create([
                    'school_id' => $school->id,
                    'domain' => $customDomain,
                    'is_primary' => false,
                    'status' => 'active',
                ]);
                try {
                    app(\App\Services\DomainProvisioningService::class)->provision($customDomain);
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning("Custom domain provisioning failed for {$customDomain}: " . $e->getMessage());
                }
            }

            $plan = Plan::find($request->plan_id);
            if ($plan) {
                Subscription::create([
                    'school_id' => $school->id,
                    'plan_id' => $plan->id,
                    'amount' => $plan->price,
                    'start_date' => now(),
                    'end_date' => now()->addYear(),
                    'status' => 'active',
                ]);
            }

            config([
                'database.connections.tenant.host' => '127.0.0.1',
                'database.connections.tenant.database' => $dbName,
                'database.connections.tenant.username' => 'root',
                'database.connections.tenant.password' => '',
            ]);

            DB::purge('tenant');

            // 6. Fast-import Tenant Schema (falls back to Artisan migrate if dump missing)
            $schemaPath = database_path('schema/tenant-schema.sql');
            if (file_exists($schemaPath)) {
                $sql = "SET FOREIGN_KEY_CHECKS=0;\n" . file_get_contents($schemaPath) . "\nSET FOREIGN_KEY_CHECKS=1;\n";
                DB::connection('tenant')->unprepared($sql);
            } else {
                Artisan::call('migrate', [
                    '--database' => 'tenant',
                    '--path' => 'database/migrations/tenant',
                    '--force' => true,
                ]);
            }

            config(['tenant.current_school_id' => $school->id]);

            Artisan::call('db:seed', [
                '--class' => 'Database\\Seeders\\TenantDatabaseSeeder',
                '--force' => true,
            ]);

            $branch = \App\Models\Branch::create([
                'name' => 'Main Branch',
                'code' => strtoupper($request->school_code) . '-MAIN',
                'address' => $request->school_name . ' Campus',
                'mobile' => $request->mobile,
                'email' => $request->email,
                'status' => 'active',
            ]);

            \Database\Seeders\TenantDatabaseSeeder::seedBranchDefaults($branch->id);

            $schoolAdminRole = \App\Models\Role::where('name', 'School Admin')->first();
            $adminUser = \App\Models\User::create([
                'branch_id' => $branch->id,
                'role_id' => $schoolAdminRole ? $schoolAdminRole->id : null,
                'name' => $request->owner_name,
                'mobile' => $request->mobile,
                'email' => $request->email,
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
                'name' => $request->owner_name,
                'email' => $request->email,
                'mobile' => $request->mobile,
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
                'tagline' => 'Newly Onboarded • ' . ($plan->name ?? 'Cloud ERP'),
                'image_url' => '/images/hero-school-erp-3d.jpg',
                'caption' => "{$school->school_name} is now live on SchoolWala Cloud ERP.",
                'status' => 'active',
            ]);

            $school->load(['plan', 'statistics']);

            return response()->json([
                'message' => "School '{$request->school_name}' created with database '{$dbName}'. Admin login: {$request->email} / password",
                'school' => $school,
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Installation Failed: ' . $e->getMessage()], 500);
        }
    }
}

