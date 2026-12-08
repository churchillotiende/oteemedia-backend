<?php

namespace App\Http\Middleware;

use Auth;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordIsNotInvalidated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (
            Auth::check()
            && ! empty(Auth::user()->email)
            && ! empty(Auth::user()->password_invalidated_at)
        ) {
            $email = Auth::user()->email;

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('password.request', ['email' => $email])
                ->with('message.info', 'Please reset your password to access your account.');
        }

        return $next($request);
    }
}
