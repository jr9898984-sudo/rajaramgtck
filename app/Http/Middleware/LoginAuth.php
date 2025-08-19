<?php

namespace App\Http\Middleware;

use Auth;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LoginAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(Auth::guest()) {
            // Store intended URL except for login/logout routes
            $currentUrl = $request->fullUrl();
            $loginUrl = url('/');
            $logoutUrl = url('/logout');
            if ($currentUrl !== $loginUrl && $currentUrl !== $logoutUrl) {
                session(['url.intended' => $currentUrl]);
            }
            return redirect('/');
        }

        // Force password change if first_login is true and not already on change password route
        $user = Auth::user();
        if ($user && $user->first_login ) {
            return redirect()->route('password.change');
        }

        return $next($request);
    }
}
