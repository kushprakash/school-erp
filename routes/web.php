<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — React SPA Entrypoint
|--------------------------------------------------------------------------
| All application views are rendered by React in resources/js/app.jsx
| and all data/actions run through routes/api.php.
*/
Route::get('/{any?}', function () {
    $initialSite = null;
    try {
        $initialSite = [
            'settings' => \App\Models\SiteSetting::getAllWithDefaults(),
            'plans' => \App\Models\Plan::where('status', 'active')->orderBy('min_students')->orderBy('max_students')->get(),
            'blogs' => \App\Models\Blog::where('status', 'published')->latest('id')->take(6)->get(),
            'promotions' => \App\Models\Promotion::where('status', 'active')->latest('id')->get(),
        ];
    } catch (\Throwable $e) {
        $initialSite = null;
    }

    return view('react.app', compact('initialSite'));
})
    ->where('any', '^(?!api|assets|build|storage).*$')
    ->name('react.app');
