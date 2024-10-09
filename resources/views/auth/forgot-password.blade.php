{{-- <x-guest-layout>
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}

@extends('front.layouts.master')
@section('content')
<main class="main">
    <section class="section-box shop-template mt-60">
      <div class="container">
        <div class="row mb-100">
          <div class="col-lg-1"></div>
          <div class="col-lg-5">
            <h3>Forgot Password</h3>
            <p class="font-md color-gray-500">Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.            </p>
            <form method="POST" action="{{ route('password.email') }}">
            @csrf
                <div class="form-register mt-30 mb-30">
                <div class="form-group">
                    <label class="mb-5 font-sm color-gray-700">Email</label>
                    <input class="form-control" type="email" name="email" id="email"   value="{{ old('email') }}" required placeholder="Example@gmail.com">
                    @error('email')
                    <span class="invalid-feedback" role="alert" style="color: red">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
                <div class="form-group">
                    <button class="font-md-bold btn btn-buy" type="submit" value="Sign Up">Email Password Reset Link</button>
                </div>
                <div class="mt-20"><span class="font-xs color-gray-500 font-medium">Already have an account?</span><a class="font-xs color-brand-3 font-medium" href="{{ route('login') }}"> Sign In</a></div>
                </div>
            </form>
          </div>
          <div class="col-lg-5"></div>
        </div>
      </div>
    </section>
</main>
@endsection
