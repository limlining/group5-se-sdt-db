<?php

use App\Http\Middleware\PreventStaleFormCache;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
<<<<<<< Updated upstream
        $middleware->trustProxies(at: '*');
=======
>>>>>>> Stashed changes
        $middleware->web(append: [
            PreventStaleFormCache::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->respond(function (Response $response, \Throwable $e, Request $request) {
            if ($response->getStatusCode() === 419 && !$request->expectsJson()) {
                if ($request->is('logout')) {
                    return redirect()->route('login');
                }
                if ($request->is('admin/logout')) {
                    return redirect()->route('admin.login');
                }
                if ($request->is('admin/login')) {
                    return redirect()->route('admin.login')
                        ->withInput($request->except(['password', '_token']))
                        ->withErrors(['login' => 'Session refreshed. Please sign in again.']);
                }
                if ($request->is('login')) {
                    return redirect()->route('login')
                        ->withInput($request->except(['password', '_token']))
                        ->withErrors(['email' => 'Session refreshed. Please sign in again.']);
                }

                return redirect()->back()
                    ->withInput($request->except(['password', 'password_confirmation', '_token']))
                    ->withErrors(['session' => 'Session refreshed. Please try again.']);
            }

            return $response;
        });
    })->create();
