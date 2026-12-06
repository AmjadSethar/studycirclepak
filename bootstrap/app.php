<?php

use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\EnsureUserIsStaff;
use App\Http\Middleware\IgnoreArrayQueryParams;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\StagingGate;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Session\Middleware\AuthenticateSession;

// Fallback for hosts whose PHP lacks mbstring's regex support (mb_split).
require_once __DIR__.'/../app/Support/polyfills.php';

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->prepend(StagingGate::class);
        $middleware->prepend(IgnoreArrayQueryParams::class);
        $middleware->append(SecurityHeaders::class);
        // AuthenticateSession signs out every other session (and "remember me" cookie) once the password changes.
        $middleware->web(append: [AuthenticateSession::class, EnsureUserIsActive::class]);
        $middleware->alias(['admin' => EnsureUserIsAdmin::class, 'staff' => EnsureUserIsStaff::class]);
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => auth()->user()?->homeUrl() ?? route('dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
