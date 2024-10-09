@extends('front.layouts.master')
@section('content')
    <!-- Start of Main -->
    <main class="main">
       <!-- breadcrumb start -->
    <div class="breadcrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <div class="page-title">
                        <h2>@lang('public.track_order')</h2>
                    </div>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb" class="theme-breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">@lang('public.home')</a></li>
                            <li class="breadcrumb-item active" aria-current="page">@lang('public.track_order')</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb End -->
        <br>
        <br>

        <section class="authentication-page">
            <div class="container">
                <section class="search-block">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-6 offset-lg-3">
                                <form class="form-header" action="{{route('track.order.search')}}"  method="get">
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="order_num" aria-label="Amount (to the nearest dollar)" placeholder="@lang('public.enter_order_number')">
                                        <div class="input-group-append">
                                            <button type="submit" class="btn btn-solid"><i class="fa fa-search"></i>@lang('public.track')</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </section>
        <br>
        <br>
        <!-- Start of Page Content -->
        <div class="page-content mb-10 pb-2">
            <div class="container">
                <div class="text-center" style="text-align: center; justify-items: center">
                    <h4 class="text-danger text-center font-size-lg">@lang('public.no_order_found')</h4>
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
