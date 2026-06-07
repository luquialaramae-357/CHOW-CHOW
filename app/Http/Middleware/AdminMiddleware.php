<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->session()->has('adm_id')) {
            return redirect()->route('admin.login')->with('error', 'Please login first.');
        }

        return $next($request);
    }
}
