<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Depoit
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if(auth()->user()->role == 0){
            return response()->json([
                'message' => 'Sorry | you are not allow to be here',
            ]);
        }
        return $next($request);
    }
}
