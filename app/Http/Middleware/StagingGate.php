<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Password-protects a whole site with HTTP Basic auth when STAGING_PASSWORD is set in .env
 * (used on staging.studycirclepak.com). Does nothing when it is empty, as on the live site.
 * Done in the app rather than with cPanel "Directory Privacy" because deploys overwrite public/.htaccess.
 */
class StagingGate
{
    public function handle(Request $request, Closure $next): Response
    {
        $password = (string) config('app.staging_password');
        if ($password === '' || $request->is('up')) {
            return $next($request);
        }

        $userOk = hash_equals((string) config('app.staging_user'), (string) $request->getUser());
        $passOk = hash_equals($password, (string) $request->getPassword());
        if (! ($userOk && $passOk)) {
            return response('Staging site: sign-in required.', 401, [
                'WWW-Authenticate' => 'Basic realm="StudyCirclePak staging", charset="UTF-8"',
                'X-Robots-Tag' => 'noindex, nofollow',
            ]);
        }

        return $next($request);
    }
}
