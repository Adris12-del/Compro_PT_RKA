<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Lebih aman: jangan balikin ke login (bisa bikin loop),
        // tapi tolak akses atau lempar ke dashboard.
        if ($user->role_id !== 1) {
            // return redirect()->route('dashboard')->with('error', 'Access denied');
            abort(403, 'Forbidden'); // rekomendasi
        }

        return $next($request);
    }
}
