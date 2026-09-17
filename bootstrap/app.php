<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'super_admin' => \App\Http\Middleware\EnsureSuperAdmin::class,
            'branch_admin' => \App\Http\Middleware\EnsureBranchAdmin::class,
            'employee' => \App\Http\Middleware\EnsureEmployee::class,
            'employee_only' => \App\Http\Middleware\EnsureEmployeeOnly::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Custom exception handling
        $exceptions->render(function (Throwable $e, $request) {
            // For API requests
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $e->getMessage(),
                    'status' => method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500
                ], method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500);
            }

            // For web requests
            if ($e instanceof \Illuminate\Auth\AuthenticationException) {
                return redirect()->guest(route('login'))->with('error', 'Please login first.');
            }

            if ($e instanceof \Illuminate\Auth\Access\AuthorizationException) {
                return response()->view('errors.403', [], 403);
            }

            if ($e instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException) {
                return response()->view('errors.404', [], 404);
            }

            if ($e instanceof \Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException) {
                return response()->view('errors.405', [], 405);
            }

            if ($e instanceof \Illuminate\Database\QueryException) {
                report($e);
                return response()->view('errors.500', [], 500);
            }

            if (config('app.debug')) {
                return null; // Show default debug page
            }

            return response()->view('errors.500', [], 500);
        });
    })->create();
