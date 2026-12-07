<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'hide.admin'  => \App\Http\Middleware\HideAdminForbidden::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
        $exceptions->render(function (\Illuminate\Auth\AuthenticationException $e, Request $request) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        });

        // 2. Authorization → 403
        $exceptions->render(function (\Illuminate\Auth\Access\AuthorizationException $e, Request $request) {
            return response()->json(['message' => $e->getMessage() ?: 'Forbidden.'], 403);
        });

        // 3. Model binding failures → 404
        $exceptions->render(function (\Illuminate\Database\Eloquent\ModelNotFoundException $e, Request $request) {
            return response()->json(['message' => 'Resource not found.'], 404);
        });

        // 4. Validation → 422
        $exceptions->render(function (\Illuminate\Validation\ValidationException $e, Request $request) {
            return response()->json([
                'message' => 'Validation failed.',
                'errors'  => $e->errors(),
            ], 422);
        });

        // 5. Any other HTTP exception (404 route, 405 method, 429 throttle…) → preserve status
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $e, Request $request) {
            return response()->json(
                ['message' => $e->getMessage() ?: 'Error'],
                $e->getStatusCode(),
                $e->getHeaders()
            );
        });

        // 6. Genuine 500s only — with detailed info in local
        $exceptions->render(function (\Throwable $e, Request $request) {
            if (app()->environment('local')) {
                return response()->json([
                    'message' => 'Internal server error.',
                    'error'   => $e->getMessage(),
                    'file'    => $e->getFile(),
                    'line'    => $e->getLine(),
                ], 500);
            }
            return response()->json(['message' => 'Internal server error.'], 500);
        });
    })->create();
