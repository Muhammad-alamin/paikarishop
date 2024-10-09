<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\NewUserRegistered;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            // 'g-recaptcha-response' => 'required|captcha',
        ]);


        $user = new User();

        $user->name =  $request->name;
        $user->company_name = $request->company_name;
        $user->mobile = $request->phone;
        $user->address = $request->address;
        $user->number_of_branch = $request->number_of_branch;
        $user->email = $request->email;
        $user->status = 'Inactive';
        $user->password = Hash::make($request->password);

        if ($request->hasFile('certificate')) {

            $path = 'images/certificate';
            $img = $request->file('certificate');
            $file_name = rand(0000, 9999) . '-' . $img->getClientOriginalName();
            $img->move($path, $file_name);

            $user->cirtificate = $path . '/' . $file_name;
        }


        $user->save();

        $admin = User::where('role_as','admin')->first();
         // Send email notification to admin
        Mail::to($admin->email)->send(new NewUserRegistered($user));

        // event(new Registered($user));

        // Auth::login($user);

        return redirect()->route('login');
    }
}
