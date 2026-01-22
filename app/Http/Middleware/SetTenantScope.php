<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetTenantScope
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip for unauthenticated requests
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();

        // Super Admin bisa akses semua tenant via ?sppg_id= parameter
        if ($user->isSuperAdmin()) {
            if ($request->has('sppg_id')) {
                $sppgId = (int) $request->get('sppg_id');
                // Validate SPPG exists
                if (\App\Models\Sppg::find($sppgId)) {
                    session(['current_sppg_id' => $sppgId]);
                }
            } elseif (!session()->has('current_sppg_id') && $user->sppg_id) {
                // Default to user's SPPG if no parameter
                session(['current_sppg_id' => $user->sppg_id]);
            }
        } else {
            // Regular users: scope ke SPPG mereka
            if ($user->sppg_id) {
                session(['current_sppg_id' => $user->sppg_id]);
            }
        }

        return $next($request);
    }
}
