<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, $role)
    {
        if (!auth()->check()) {
            return redirect('login');
        }

        if (auth()->user()->role !== $role) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak bisa melakukan aksi ini karena Anda login sebagai ' . auth()->user()->role
                ], 403);
            }
            
            if (auth()->user()->role === 'admin') {
                return redirect()->route('dashboard');
            } else {
                return redirect()->route('pelanggan.home');
            }
        }

        return $next($request);
    }
}
