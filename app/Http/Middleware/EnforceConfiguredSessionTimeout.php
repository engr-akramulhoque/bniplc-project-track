<?php

namespace App\Http\Middleware;

use App\Services\SystemSettings;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnforceConfiguredSessionTimeout
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()) {
            $timeout = max(5, min(1440, (int) app(SystemSettings::class)->get('session_timeout', config('session.lifetime', 120))));
            $last = (int) $request->session()->get('bni_last_activity', now()->timestamp);
            if (now()->timestamp - $last > $timeout * 60) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('login')->withErrors(['email' => 'Your session expired due to inactivity. Please sign in again.']);
            }
            $request->session()->put('bni_last_activity', now()->timestamp);
        }
        return $next($request);
    }
}
