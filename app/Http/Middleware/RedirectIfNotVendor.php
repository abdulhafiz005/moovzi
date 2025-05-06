<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfNotVendor
{
    /**
     * Handle an incoming request.
     */
    public function handle($request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('vendor.login');
        }
        
        $user = Auth::user();
        if ($user->profile_completed != '1' && $request->route()->getName() !== 'vendor.profile.edit') {
        return redirect()->route('vendor.profile.edit');
    }
    elseif ($user->profile_completed == '1' && $user->card_saved != '1' && $request->route()->getName() !== 'user_cards.create') {
        return redirect()->route('user_cards.create');
    }
        

        return $next($request);
    }
}
