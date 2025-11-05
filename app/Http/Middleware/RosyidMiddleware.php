<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RosyidMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if ($user && $user->rosyid == 1) {
            return $next($request);
        }

        return redirect('/')->with('error', 'Akses admin hanya untuk user tertentu!');
    }
}
