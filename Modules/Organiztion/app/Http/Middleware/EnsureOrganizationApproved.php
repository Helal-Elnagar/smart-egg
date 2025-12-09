<?php

namespace Modules\Organiztion\App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureOrganizationApproved
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if ($user instanceof \Modules\Organiztion\App\Models\Organization) {
            if (! $user->otp_verified || $user->account_status !== 'approved') {
                return response()->json([
                    'success' => false,
                    'message' => 'Organization not approved',
                    'data' => null,
                ], 403);
            }
        }

        return $next($request);
    }
}
