@extends('front.layouts.master')
@section('content')
    <!-- Start of Main -->
    <main class="main">
        <!-- Start of Breadcrumb -->
        <div class="breadcrumb-section">
            <div class="container">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="page-title">
                            <h2>@lang('public.wishlist')</h2>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <nav aria-label="breadcrumb" class="theme-breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">@lang('public.home')</a></li>
                                <li class="breadcrumb-item active">@lang('public.wishlist')</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <!-- End of Breadcrumb -->
        <br>
        <br>
        <!-- Start of Page Content -->
        <div class="page-content mb-10 pb-2">
            <div class="container">
                <div class="text-center" style="text-align: center; justify-items: center">
                    <h4 class="text-danger text-center font-size-lg">@lang('public.empty_wishlist')</h4>
                    <br>
                    <a class="button text-center btn btn-rounded btn-dark" href="{{route('front.shop')}}">@lang('public.continue_shopping')</a>
                </div>
            </div>
            <!-- End of Compare Table -->
        </div>
        <!-- End of Page Content -->
    </main>
    <!-- End of Main -->
    <br>
    <br>
@endsection
