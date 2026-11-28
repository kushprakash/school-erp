<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MasterApiController;
use App\Http\Controllers\Api\PartnerApiController;
use App\Http\Controllers\Api\PublicOnboardingController;
use App\Http\Controllers\Api\SchoolApiController;
use App\Http\Controllers\Api\ModuleCrudApiController;

// Public Website APIs
Route::get('/public/plans', [MasterApiController::class, 'publicPlans']);
Route::get('/public/site', [MasterApiController::class, 'publicSite']);
Route::get('/public/blogs', [MasterApiController::class, 'publicBlogs']);
Route::get('/public/blogs/{slug}', [MasterApiController::class, 'publicBlogDetail']);
Route::get('/public/promotions', [MasterApiController::class, 'publicPromotions']);
Route::get('/public/verify-referral', [PublicOnboardingController::class, 'verifyReferral']);
Route::post('/public/onboard-school', [PublicOnboardingController::class, 'onboard']);
Route::post('/public/onboard/initiate-qr', [PublicOnboardingController::class, 'initiateQr']);
Route::get('/public/onboard/order-status', [PublicOnboardingController::class, 'checkOrderStatus']);
Route::post('/public/onboard/verify-qr', [PublicOnboardingController::class, 'verifyAndOnboard']);

// Partner Portal APIs
Route::prefix('partner')->group(function () {
    Route::post('/login', [PartnerApiController::class, 'login']);
    Route::post('/logout', [PartnerApiController::class, 'logout']);
    Route::get('/dashboard', [PartnerApiController::class, 'dashboard']);
});

// Master Portal (SaaS Super Admin) APIs
Route::prefix('master')->group(function () {
    Route::get('/me', [MasterApiController::class, 'me']);
    Route::post('/login', [MasterApiController::class, 'login']);
    Route::post('/logout', [MasterApiController::class, 'logout']);
    Route::get('/dashboard', [MasterApiController::class, 'dashboard']);
    Route::post('/schools', [MasterApiController::class, 'createSchool']);
    Route::post('/schools/{id}/renew', [MasterApiController::class, 'renewSchool']);
    Route::post('/plans', [MasterApiController::class, 'storePlan']);
    Route::put('/plans/{id}', [MasterApiController::class, 'updatePlan']);
    Route::delete('/plans/{id}', [MasterApiController::class, 'deletePlan']);
    Route::post('/partners', [MasterApiController::class, 'storePartner']);
    Route::delete('/partners/{id}', [MasterApiController::class, 'deletePartner']);
    Route::post('/passbooks/{id}/payout', [MasterApiController::class, 'payoutPassbook']);
    Route::get('/site-settings', [MasterApiController::class, 'getSiteSettings']);
    Route::post('/site-settings', [MasterApiController::class, 'updateSiteSettings']);
    Route::post('/blogs', [MasterApiController::class, 'storeBlog']);
    Route::put('/blogs/{id}', [MasterApiController::class, 'updateBlog']);
    Route::delete('/blogs/{id}', [MasterApiController::class, 'deleteBlog']);
    Route::post('/promotions', [MasterApiController::class, 'storePromotion']);
    Route::delete('/promotions/{id}', [MasterApiController::class, 'deletePromotion']);
});

// School Tenant ERP APIs
Route::prefix('school')->group(function () {
    Route::get('/public-schools', [SchoolApiController::class, 'publicSchools']);
    Route::post('/select-school', [SchoolApiController::class, 'selectSchool']);
    Route::get('/me', [SchoolApiController::class, 'me']);
    Route::post('/login', [SchoolApiController::class, 'login']);
    Route::post('/logout', [SchoolApiController::class, 'logout']);
    Route::post('/switch-session', [SchoolApiController::class, 'switchSession']);
    Route::get('/dashboard', [SchoolApiController::class, 'dashboard']);
    Route::get('/students', [SchoolApiController::class, 'students']);
    Route::get('/teachers', [SchoolApiController::class, 'teachers']);
    Route::get('/branches', [SchoolApiController::class, 'branches']);
    Route::get('/fees', [SchoolApiController::class, 'fees']);
    Route::get('/settings', [SchoolApiController::class, 'settings']);
    Route::post('/settings', [SchoolApiController::class, 'updateSettings']);
    Route::get('/profile', [SchoolApiController::class, 'profile']);
    Route::post('/profile', [SchoolApiController::class, 'updateProfile']);

    // Unified CRUD API for all School ERP Modules
    Route::prefix('modules/{module}')->group(function () {
        Route::get('/', [ModuleCrudApiController::class, 'index']);
        Route::post('/', [ModuleCrudApiController::class, 'store']);
        Route::put('/{id}', [ModuleCrudApiController::class, 'update']);
        Route::delete('/{id}', [ModuleCrudApiController::class, 'destroy']);
    });
});
