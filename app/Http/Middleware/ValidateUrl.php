<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateUrl
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Recoger la URL de la imagen
        $url = $request->input('img_url');

    // Comprobar si la URL es correcta
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return redirect('/')
                ->with('error', 'La URL de la imagen no es válida');
        }    
        return $next($request);
    }
}
