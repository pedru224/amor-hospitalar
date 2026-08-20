<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
       if (!Auth::check() || Auth::user()->role !== $role){
        abort(403, 'Acesso negado');
       }
    return $next($request);
    } 
}
