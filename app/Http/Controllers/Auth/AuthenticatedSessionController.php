<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
       // Check if the user is authenticated
    if (Auth::check()) {
        // If authenticated, check user's role
        if (Auth::user()->role_as == 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif (Auth::user()->role_as == 'vendor') {
            return redirect()->route('seller.dashboard');
        } else {
            return redirect()->route('home');
        }
    }

    // If not authenticated, show the login view
    return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request)
    {
        $request->authenticate();

        $request->session()->regenerate();

            if (Auth::user()->role_as == 'admin')

            return redirect()->route('admin.dashboard');

            elseif (Auth::user()->role_as == 'vendor'){

                return redirect()->route('seller.dashboard');
            }
            else{
                return redirect()->route('home');
            }


        // return redirect()->intended(RouteServiceProvider::HOME);
    }


    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

}
