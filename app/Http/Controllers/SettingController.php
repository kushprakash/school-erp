<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\School;

class SettingController extends Controller
{
    private function checkAuth()
    {
        return session()->has('school_user_logged_in');
    }

    public function index(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $school = app('current_school');
        $settingsData = Setting::all()->pluck('key_value', 'key_name')->toArray();
        
        $tab = $request->session()->get('active_tab', 'global');

        return view('school.settings.index', compact('school', 'settingsData', 'tab'));
    }

    public function update(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $school = app('current_school');
        
        $inputs = $request->except(['_token', 'active_tab']);
        $activeTab = $request->input('active_tab', 'global');

        $request->validate([
            'school_name' => 'required|string',
            'theme_color' => 'required|string',
        ]);

        $school->school_name = $inputs['school_name'] ?? $school->school_name;
        $school->theme_color = $inputs['theme_color'] ?? $school->theme_color;
        $school->mobile = $inputs['mobile'] ?? $school->mobile;
        $school->email = $inputs['email'] ?? $school->email;
        
        if (isset($inputs['custom_domain']) && $inputs['custom_domain'] !== $school->custom_domain) {
            $oldCustomDomain = $school->custom_domain;
            $school->custom_domain = $inputs['custom_domain'] ? strtolower(trim($inputs['custom_domain'])) : null;

            $domainService = app(\App\Services\DomainProvisioningService::class);
            if ($oldCustomDomain && $oldCustomDomain !== $school->custom_domain) {
                try {
                    $domainService->remove($oldCustomDomain);
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning("Failed removing old custom domain {$oldCustomDomain}: " . $e->getMessage());
                }
            }

            if ($school->custom_domain) {
                \App\Models\SchoolDomain::updateOrCreate(
                    ['school_id' => $school->id, 'is_primary' => false],
                    ['domain' => $school->custom_domain, 'status' => 'active']
                );
                try {
                    $domainService->provision($school->custom_domain);
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning("Custom domain provisioning failed for {$school->custom_domain}: " . $e->getMessage());
                }
            } else {
                \App\Models\SchoolDomain::where('school_id', $school->id)->where('is_primary', false)->delete();
            }
        }

        // First save Bunny credentials from the request so they are in the DB and loaded by the service
        $bunnyKeys = ['bunny_storage_api_key', 'bunny_storage_zone', 'bunny_storage_region', 'bunny_cdn_hostname'];
        foreach ($bunnyKeys as $key) {
            if (isset($inputs[$key])) {
                Setting::updateOrCreate(
                    ['school_id' => $school->id, 'key_name' => $key],
                    ['key_value' => $inputs[$key]]
                );
            }
        }

        // Generate dynamic Bunny Storage folder path organized by school code and branch code
        $schoolCode = $school->school_code ?? 'school_' . $school->id;
        $branchId = session('school_user_branch_id') ?? 1;
        $branch = \App\Models\Branch::find($branchId);
        $branchCode = $branch ? $branch->code : 'branch_' . $branchId;
        $folderPath = "schools/{$schoolCode}/branches/{$branchCode}/settings";

        // Handle file uploads
        if ($request->hasFile('logo')) {
            $bunnyService = new \App\Services\BunnyStorageService();
            if ($bunnyService->isConfigured()) {
                $uploadResult = $bunnyService->upload($request->file('logo'), $folderPath);
                if ($uploadResult['success']) {
                    $school->logo = $uploadResult['url'];
                } else {
                    $request->file('logo')->move(public_path('uploads/settings'), $request->file('logo')->getClientOriginalName());
                    $school->logo = asset('uploads/settings/' . $request->file('logo')->getClientOriginalName());
                }
            } else {
                $request->file('logo')->move(public_path('uploads/settings'), $request->file('logo')->getClientOriginalName());
                $school->logo = asset('uploads/settings/' . $request->file('logo')->getClientOriginalName());
            }
        }
        $school->save();
        
        unset($inputs['school_name'], $inputs['theme_color'], $inputs['custom_domain'], $inputs['logo'], $inputs['mobile'], $inputs['email']);
        foreach ($bunnyKeys as $key) {
            unset($inputs[$key]);
        }

        $fileFields = ['principal_signature', 'chairman_signature', 'stamp_pad', 'favicon'];
        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                $bunnyService = new \App\Services\BunnyStorageService();
                if ($bunnyService->isConfigured()) {
                    $uploadResult = $bunnyService->upload($request->file($field), $folderPath);
                    if ($uploadResult['success']) {
                        $inputs[$field] = $uploadResult['url'];
                    } else {
                        $request->file($field)->move(public_path('uploads/settings'), $request->file($field)->getClientOriginalName());
                        $inputs[$field] = asset('uploads/settings/' . $request->file($field)->getClientOriginalName());
                    }
                } else {
                    $request->file($field)->move(public_path('uploads/settings'), $request->file($field)->getClientOriginalName());
                    $inputs[$field] = asset('uploads/settings/' . $request->file($field)->getClientOriginalName());
                }
            }
        }

        // Loop through everything else and save in Settings table
        foreach ($inputs as $key => $value) {
            Setting::updateOrCreate(
                ['school_id' => $school->id, 'key_name' => $key],
                ['key_value' => $value]
            );
        }

        AuditLogController::log('Settings', 'update', "Updated portal settings");

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Settings updated successfully.'
            ]);
        }

        return back()->with('success', 'Settings updated successfully.')->with('active_tab', $activeTab);
    }
}
