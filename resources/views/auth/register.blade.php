{{-- <x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ml-4">
                {{ __('Register') }}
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
                    <h2>@lang('public.create_account')</h2>
                </div>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">@lang('public.home')</a></li>
                        <li class="breadcrumb-item active" aria-current="page">@lang('public.breadcrumb_create_account')</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb End -->


<!-- section start -->
<section class="register-page section-b-space">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h3>@lang('public.create_account')</h3>
                <div class="theme-card">
                    <form method="post" action="{{ route('register') }}" class="theme-form" enctype="multipart/form-data">
                        @csrf
                        <div class="form-row row">
                            <div class="col-md-6">
                                <label for="fname">@lang('public.company_name')</label>
                                <input type="text" class="form-control" id="company_name" name="company_name" placeholder="@lang('public.company_name_placeholder')" required="">
                                @error('company_name')
                                <i class="text-danger" style="color: red">{{ $message }}</i>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="lname">@lang('public.name')</label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="@lang('public.name_placeholder')" required="">
                            </div>
                        </div>
                        <div class="form-row row">
                            <div class="col-md-6">
                                <label for="fname">@lang('public.phone_number')</label>
                                <input type="text" class="form-control" id="phone" name="phone" placeholder="@lang('public.phone_number_placeholder')" required="">
                                @error('phone')
                                <i class="text-danger" style="color: red">{{ $message }}</i>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="address">@lang('public.address')</label>
                                <input type="text" class="form-control" id="address" name="address" placeholder="@lang('public.address_placeholder')" required="">
                            </div>
                        </div>
                        <div class="form-row row">
                            <div class="col-md-6">
                                <label for="cirtificate">@lang('public.registration_certificate')</label>
                                <input type="file" class="form-control" id="certificate" name="certificate" required="">
                                @error('certificate')
                                <i class="text-danger" style="color: red">{{ $message }}</i>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="lname">@lang('public.number_of_pharmacy_branches')</label>
                                <input type="text" class="form-control" id="lname" name="number_of_branch" placeholder="@lang('public.number_of_pharmacy_branches_placeholder')" required="">
                            </div>
                        </div>
                        <div class="form-row row">
                            <div class="col-md-6">
                                <label for="email">@lang('public.email')</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="@lang('public.email_placeholder')" required="">
                                @error('email')
                                <i class="text-danger" style="color: red">{{ $message }}</i>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="password">@lang('public.password')</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="@lang('public.password_placeholder')" required="">
                                @error('password')
                                <i class="text-danger" style="color: red">{{ $message }}</i>
                                @enderror
                            </div>
                        </div>
                        <div class="form-row row">
                            <div class="col-md-6">
                                <label for="password_confirmation">@lang('public.re_enter_password')</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="@lang('public.re_enter_password_placeholder')" required="">
                            </div>
                        </div>
                        <div class="form-row row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>
                                        <input class="checkagree" type="checkbox">  @lang('public.terms_and_policy')
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="form-row row">
                            <div class="col-md-12">
                                @error('g-recaptcha-response')
                                <i class="text-danger" style="color: red">{{ $message }}</i>
                                @enderror
                            </div>
                        </div>
                        <br>
                        <div class="form-row row">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-solid">@lang('public.create_account_button')</button>
                            </div>
                        </div>
                        <br>
                        <div class="form-row row mt-20">
                            <div class="col-md-12">
                                <span class="font-xs color-gray-500 font-large" style="font-size: 18px;">@lang('public.already_have_account')</span>
                                <a class="font-xs color-brand-3 font-large" style="font-size: 18px;" href="{{ route('login') }}">@lang('public.sign_in')</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section ends -->

@endsection

