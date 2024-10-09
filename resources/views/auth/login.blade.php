{{-- <x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="remember">
                <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ml-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}


@extends('front.layouts.master')
@section('content')
 <!-- breadcrumb start -->
 <div class="breadcrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <div class="page-title">
                    <h2>@lang('public.customer_login')</h2>
                </div>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">@lang('public.home')</a></li>
                        <li class="breadcrumb-item active">@lang('public.login')</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb End -->
<br>
@if (session('status'))
<div class="container">
    <div class="row">
        <div class="alert alert-danger" role="alert">
            {{ session('status') }}
        </div>
    </div>
</div>
@endif

<!-- Your login form goes here -->


<!-- section start -->
<section class="login-page section-b-space">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <h3>@lang('public.login')</h3>
                <div class="theme-card">
                    <form method="POST" action="{{ route('login') }}" class="theme-form">
                        @csrf
                        <div class="form-group">
                            <label for="email">@lang('public.email')</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" placeholder="@lang('public.email')" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="password">@lang('public.password')</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" placeholder="@lang('public.enter_your_password')" name="password" required autocomplete="current-password">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-solid">@lang('public.login')</button>
                        <br>
                        <br>
                        <div class="form-row row mt-20">
                            <div class="col-md-12">
                                <span class="font-xs color-gray-500 font-large" style="font-size: 18px;">@lang('public.register_as_drug_store')</span>
                                <a class="font-xs color-brand-3 font-large" style="font-size: 18px;" href="{{ route('contact') }}">@lang('public.click_here')</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-6 right-login">
                <h3>@lang('public.register_as_pharmacist')</h3>
                <div class="theme-card authentication-right">
                    <h6 class="title-font">@lang('public.create_an_account')</h6>
                    <p>@lang('public.sign_up_free_account')</p>
                    <a href="{{ route('register') }}" class="btn btn-solid">@lang('public.register_an_account')</a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Section ends -->


@endsection

