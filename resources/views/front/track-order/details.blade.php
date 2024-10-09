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

    <!-- tracking page start -->
    <section class="tracking-page section-b-space">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <h3>@lang('public.status_for_order_no'): {{ $order_num->order_id }}</h3>
                    <div class="row border-part">
                        <div class="col-xl-2 col-md-3 col-sm-4">
                            <div class="product-detail">
                                <img src="{{ asset('images/products/'. $order_num->products->product_thumbnail_image) }}" class="img-fluid blur-up lazyload" alt="">
                            </div>
                        </div>
                        <div class="col-xl-12 col-lg-5 col-sm-8">
                            <div class="tracking-detail">
                                <ul>
                                    <li>
                                        <div class="left">
                                            <span>@lang('public.customer_name')</span>
                                        </div>
                                        <div class="right">
                                            <span>{{ $order_num->customer->name }}</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="left">
                                            <span>@lang('public.order_date')</span>
                                        </div>
                                        <div class="right">
                                            <span>{{ $order_num->order_date }}</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="left">
                                            <span>@lang('public.total_amount')</span>
                                        </div>
                                        <div class="right">
                                            <span>$ {{ number_format($order_num->total_product_price,2) }}</span>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="wrapper">
                        <div class="arrow-steps clearfix">
                            <div class="step done"> <span>@lang('public.order_placed')</span> </div>
                            @if ($order_num->status == 'Processing')
                                <div class="step current"> <span>@lang('public.processing')</span> </div>
                            @elseif ($order_num->status == 'Shipped')
                                <div class="step current"><span>@lang('public.shipped')</span> </div>
                            @elseif ($order_num->status == 'Delivered')
                                <div class="step current"><span>@lang('public.delivered')</span> </div>
                            @elseif ($order_num->status == 'Canceled')
                                <div class="step current"><span>@lang('public.canceled')</span> </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- tracking page end -->

@endsection
