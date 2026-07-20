<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProValidated
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->role === 'pro' && ! $user->valide) {
            abort(403, "Votre compte professionnel est en attente de validation par un administrateur.");
        }

        return $next($request);
    }
}