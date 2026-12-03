<?php

use App\Support\InicioPanel;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Exceptions\UnauthorizedException;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        RedirectIfAuthenticated::redirectUsing(function (Request $request): string {
            if ($request->is('iniciar-sesion', 'registro')) {
                return route('home');
            }

            // No todos los roles tienen permiso "dashboard": se manda al
            // primer módulo permitido para no caer en un 403 tras el login.
            return InicioPanel::para(Auth::guard('web')->user());
        });

        $middleware->alias([
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Un rol sin permiso "dashboard" que abre esa ruta vuelve a su módulo
        // en vez de recibir un 403 sin salida. El resto de 403 usa la vista
        // errors/403.blade.php, que ofrece "Ir a mi panel" y "Cerrar sesión".
        $exceptions->render(function (UnauthorizedException $e, Request $request) {
            if ($request->routeIs('admin.dashboard') && $request->user()) {
                return redirect()->to(InicioPanel::para($request->user()));
            }
        });
    })->create();
