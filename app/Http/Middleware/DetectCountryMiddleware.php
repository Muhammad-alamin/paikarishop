<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Stevebauman\Location\Facades\Location;
use Symfony\Component\HttpFoundation\Response;

class DetectCountryMiddleware
{
    public function handle($request, Closure $next)
    {
        // Check if the selected country is already set in the session
        $selectedCountry = $request->session()->get('selected_country');

        // If the selected country is not already set in the session, auto-detect based on IP
        if (!$selectedCountry) {
            // Get the user's IP address
            $userIp = $request->ip();

            // Get the location information based on the user's IP address
            $location = Location::get($userIp);

            // Get the country based on the user's IP address
            $country = $location->countryName ?? 'Unknown';

            // Store the detected country in the session
            $request->session()->put('selected_country', $country);
        }

        return $next($request);
    }
}
