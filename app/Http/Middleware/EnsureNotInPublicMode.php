<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureNotInPublicMode
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ((bool) $request->session()->get('public_mode_locked')) {
            $fallbackUrl = $request->session()->get('public_mode_return_url', route('home'));

            return new RedirectResponse($fallbackUrl, 302, [
                'Cache-Control' => 'no-store, no-cache, must-revalidate',
            ]);
        }

        return $next($request);
    }
}
