<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\School;
use App\Models\SchoolDomain;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SuperAdmin;
use App\Models\SchoolStatistic;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MasterController extends Controller
{
    public function showLoginForm()
    {
        if (session()->has('super_admin_logged_in')) {
            return redirect()->route('master.dashboard');
        }
        return view('master.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $admin = SuperAdmin::where('email', $request->email)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            if ($admin->status !== 'active') {
                return back()->withErrors(['email' => 'This account has been suspended.']);
            }
            session(['super_admin_logged_in' => true]);
            session(['super_admin_name' => $admin->name]);
            return redirect()->route('master.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid email or password.']);
    }

    public function logout()
    {
        session()->forget(['super_admin_logged_in', 'super_admin_name']);
        return redirect()->route('master.login');
    }

    public function dashboard()
    {
        if (!session()->has('super_admin_logged_in')) {
            return redirect()->route('master.login');
        }

        $schools = School::with(['plan', 'statistics'])->get();
        $plans = Plan::all();
        
        $totalSchools = $schools->count();
        $totalRevenue = Subscription::where('status', 'active')->sum('amount');
        
        return view('master.dashboard', compact('schools', 'plans', 'totalSchools', 'totalRevenue'));
    }

    public function createSchool(Request $request)
    {
        if (!session()->has('super_admin_logged_in')) {
            return redirect()->route('master.login');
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
            // 1. Create Database dynamically
            DB::connection('mysql')->statement("CREATE DATABASE IF NOT EXISTS `{$dbName}`");

            // 2. Insert school record in Master DB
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

            // 3. Create Domain mapping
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

            // 4. Create default subscription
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

            // 5. Configure connection to tenant DB dynamically
            config([
                'database.connections.tenant.host' => '127.0.0.1',
                'database.connections.tenant.database' => $dbName,
                'database.connections.tenant.username' => 'root',
                'database.connections.tenant.password' => '',
            ]);

            DB::purge('tenant');

            // 6. Run Migrations for the new tenant
            Artisan::call('migrate', [
                '--database' => 'tenant',
                '--path' => 'database/migrations/tenant',
                '--force' => true,
            ]);

            // 7. Inject school_id and Run Seeders
            config(['tenant.current_school_id' => $school->id]);

            Artisan::call('db:seed', [
                '--class' => 'Database\\Seeders\\TenantDatabaseSeeder',
                '--force' => true,
            ]);

            // 8. Create Default Branch (within Tenant DB)
            $branch = \App\Models\Branch::create([
                'name' => 'Main Branch',
                'code' => strtoupper($request->school_code) . '-MAIN',
                'address' => $request->school_name . ' Campus',
                'mobile' => $request->mobile,
                'email' => $request->email,
                'status' => 'active',
            ]);

            \Database\Seeders\TenantDatabaseSeeder::seedBranchDefaults($branch->id);

            // 9. Create Default School Admin (within Tenant DB)
            $schoolAdminRole = \App\Models\Role::where('name', 'School Admin')->first();
            $adminUser = \App\Models\User::create([
                'branch_id' => $branch->id,
                'role_id' => $schoolAdminRole ? $schoolAdminRole->id : null,
                'name' => $request->owner_name,
                'mobile' => $request->mobile,
                'email' => $request->email,
                'password' => bcrypt('password'), // default password
                'status' => 'active',
            ]);

            // 10. Create Statistics record (Master DB)
            SchoolStatistic::create([
                'school_id' => $school->id,
                'students' => 0,
                'teachers' => 0,
                'branches' => 1,
                'fee_collection' => 0.00,
                'last_sync' => now(),
            ]);

            return back()->with('success', "School '{$request->school_name}' created successfully with database '{$dbName}'. Admin login: {$request->email} / password");

        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Installation Failed: ' . $e->getMessage()]);
        }
    }
}
