<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$permissions): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        if (!$user->hasAnyPermission($permissions)) {
            \Log::error('Permission check failed', [
                'user_id' => $user->id,
                'user_permissions' => $user->getAllPermissions()->pluck('name'),
                'required_permissions' => $permissions,
                'expects_json' => $request->expectsJson(),
                'is_json' => $request->isJson(),
                'wants_json' => $request->wantsJson(),
                'content_type' => $request->header('Content-Type'),
                'accept' => $request->header('Accept')
            ]);
            
            if ($request->expectsJson() || $request->isJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient permissions. Required permission: ' . implode(', ', $permissions),
                    'error' => 'Insufficient permissions'
                ], 403);
            }

            abort(403, 'Insufficient permissions. Required permission: ' . implode(', ', $permissions));
        }

        return $next($request);
    }
}
