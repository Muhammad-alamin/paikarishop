@extends('front.layouts.master')
@section('content')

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
@endsection

