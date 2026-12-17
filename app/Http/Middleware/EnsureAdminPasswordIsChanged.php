<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminPasswordIsChanged
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $routeName = $request->route()?->getName();

        if (
            $user?->is_admin
            && $user->must_change_password
            && ! in_array($routeName, ['admin.password.edit', 'admin.password.update', 'admin.logout'], true)
        ) {
            return redirect()
                ->route('admin.password.edit')
                ->with('status', __('admin.password_change_required'));
        }

        return $next($request);
    }
}
