<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            \App\Http\Middleware\TenantDatabaseResolver::class,
        ]);

        // Enable session + tenant DB resolution for same-origin React SPA API calls
        $middleware->api(prepend: [
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
        ]);
        $middleware->api(append: [
            \App\Http\Middleware\TenantDatabaseResolver::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Throwable $e, \Illuminate\Http\Request $request) {
            if (
                $request->is('api/*')
                && !$e instanceof \Illuminate\Validation\ValidationException
                && !$e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface
            ) {
                return response()->json([
                    'message' => 'Something went wrong while processing your request. Please try again or contact support.',
                    'debug_error' => $e->getMessage() ?: 'Server Error',
                    'exception' => class_basename($e),
                    'file' => basename($e->getFile()) . ':' . $e->getLine(),
                ], 500);
            }
            return null;
        });
    })->create();
