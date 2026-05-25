<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
{
    $guards = empty($guards) ? [null] : $guards;

    foreach ($guards as $guard) {
        if (Auth::guard($guard)->check()) {
            // Verificar o nível do usuário logado
            $user = Auth::guard($guard)->user();

            // Redirecionar com base no nível de acesso
            if ($user->role === 'admin') {
                return redirect()->route('dashboard');
            } elseif ($user->role === 'manager') {
                return redirect()->route('manager.dashboard');
            } elseif ($user->role === 'user') {
                return redirect()->route('user.dashboard');
            }

            // Se o nível de acesso não for identificado, redirecionar para uma rota padrão
            return redirect()->route('login');
        }
    }

    return $next($request);
}

}
