<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Batasi akses route hanya untuk role tertentu.
     * Contoh pemakaian: ->middleware('role:seller') atau ->middleware('role:seller,lecturer').
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! in_array($user->role, $roles, true)) {
            $dashboard = match ($user->role) {
                'seller' => 'seller.dashboard',
                'lecturer' => 'lecturer.dashboard',
                'customer' => 'customer.dashboard',
                default => null,
            };

            if ($dashboard) {
                return redirect()
                    ->route($dashboard)
                    ->with('error', 'Kamu tidak punya akses ke halaman itu.');
            }

            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}
