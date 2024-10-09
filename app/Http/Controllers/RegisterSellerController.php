<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Auth\Events\Registered;

class RegisterSellerController extends Controller
{
    public function index()
    {
        return view('RegisterSeller');
    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:users',
            'mobile' => 'required|unique:users',
            'password' => 'required|confirmed',
            // 'g-recaptcha-response' => 'required|captcha',
        ]);

        $user = new User();

        $user->name = $request->name;
        $user->email = $request->email;
        $user->mobile = $request->mobile;
        $user->company_name = $request->company_name;
        $user->country = $request->country;
        $user->role_as = 'vendor';
        $user->status = 'Active';
        $user->password = Hash::make($request->password);

        $user->save();

        return redirect()->route('login');
    }
}
