<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
class LocalizationMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->role_as === 'vendor') {

            if(Session::get('locale') != null){
                App::setLocale(Session::get('locale'));
            }
            else{
                Session::put('locale','arab');
                App::setLocale(Session::get('locale'));
            }
            return $next($request);
        }
        else{

            App::setLocale('en'); // Set the locale statically to Arabic
            return $next($request);

        }

    }
}
