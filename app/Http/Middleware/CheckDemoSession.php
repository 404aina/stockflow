<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckDemoSession
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('stockflow_demo')) {
            $user = $request->user();

            if ($user->role !== 'demo' || (int) $user->getKey() !== config('demo.user_id')) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login');
            }
        }

        return $next($request);
    }
}
