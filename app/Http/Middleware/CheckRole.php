<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\SuperUser;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = Auth::user();

        if (!$user) {
            return abort(403, 'Unauthorized');
        }

        $userRole = $user->perananId;

        if ($userRole === 2) {
            $superUser = SuperUser::where('userId', $user->id)->first();

            if ($superUser) {
                return abort(403, 'Unauthorized');
            }
        }

        if (!in_array($userRole, $roles)) {
            return abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
