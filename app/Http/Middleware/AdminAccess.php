<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAccess
{
    public function handle(Request $request, Closure $next, string $permission = null)
    {
        if (!Auth::check() || !Auth::user()->hasRole('admin')) {
            abort(403, 'دسترسی غیرمجاز');
        }

        if ($permission && !Auth::user()->can($permission)) {
            abort(403, 'شما مجوز دسترسی به این بخش را ندارید');
        }

        return $next($request);
    }
}
