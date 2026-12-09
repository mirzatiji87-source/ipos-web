<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureModulePermission
{
    public function handle(
        Request $request,
        Closure $next,
        string $module,
        string $action = 'view'
    ): Response {
        if ($module === 'route') {
            $slug = $request->route('slug');
            $modules = config('ipos', []);

            abort_unless(
                is_string($slug) && array_key_exists($slug, $modules),
                404
            );

            $module = $slug;
        }

        $user = $request->user();

        abort_unless(
            $user && $user->hasPermission($module, $action),
            403,
            'Anda tidak memiliki izin untuk mengakses fitur ini.'
        );

        return $next($request);
    }
}
