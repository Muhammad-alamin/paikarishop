@extends('front.layouts.master')
@section('content')

@include('front.accountBreadCum')


<!--  dashboard section start -->
<section class="dashboard-section section-b-space user-dashboard-section">
    <div class="container">
        <div class="row">
            @include('front.accountNav')
            <div class="col-lg-9">
                <div class="faq-content">
                    <div class="">
                        <div class="row">
                            <div class="col-12">
                                <div class="card dashboard-table mt-0">
                                    <div class="card-body table-responsive-sm">
                                        <div class="top-sec">
                                            <h3>@lang('public.my_order_request')</h3>
                                        </div>
                                        <div class="table-responsive-xl">
                                            <table class="table cart-table order-table">
                                                <thead>
                                                    <tr class="table-head">
                                                        <th scope="col">@lang('public.image')</th>
                                                        <th scope="col">@lang('public.product_name')</th>
                                                        <th scope="col">@lang('public.total_price')</th>
                                                        <th scope="col">@lang('public.status')</th>
                                                        <th scope="col">@lang('public.details')</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($orders as $order)
                                                        @if (is_array(json_decode($order->product_name)))
                                                            <tr>
                                                                <td>
                                                                    <a href="javascript:void(0)">
                                                                        <img src="{{asset('images/no_image.webp')}}"
                                                                            class="blur-up lazyloaded" alt="">
                                                                    </a>
                                                                </td>
                                                                <td>
                                                                    <span class="mt-0">@lang('public.custom_order_request')</span>
                                                                </td>
                                                                <td>
                                                                    <span class="fs-6">$ {{ $order->total_product_price }}</span>
                                                                </td>
                                                                <td>
                                                                    <span class="badge rounded-pill bg-primary custom-badge">{{ $order->status }}</span>
                                                                </td>
                                                                <td>
                                                                    <a href="{{ route('front.order.details', encrypt($order->id)) }}" class="btn btn-quickview btn-outline btn-default btn-rounded btn-sm mb-2 mb-lg-0">@lang('public.details')</a>
                                                                </td>
                                                            </tr>
                                                        @else
                                                            <tr>
                                                                <td>
                                                                    <a href="javascript:void(0)">
                                                                        @if (isset($order->products->product_thumbnail_image))
                                                                        <img src="{{asset('images/products/'.$order->products->product_thumbnail_image)}}"
                                                                            class="blur-up lazyloaded" alt="">
                                                                        @else
                                                                        <img src="{{asset('images/no_image.webp')}}"
                                                                            class="blur-up lazyloaded" alt="">
                                                                        @endif
                                                                    </a>
                                                                </td>
                                                                <td>
                                                                    @if (isset($order->products->product_name))
                                                                        @if (app()->getLocale() == 'arab')
                                                                        <span class="mt-0">{{ $order->products->product_name_arabic }}</span>
                                                                        @else
                                                                        <span class="mt-0">{{ $order->products->product_name }}</span>
                                                                        @endif
                                                                    @else
                                                                    <span class="mt-0">@lang('public.custom_order')</span>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    <span class="fs-6">$ {{ $order->total_product_price }}</span>
                                                                </td>
                                                                <td>
                                                                    <span class="badge rounded-pill bg-primary custom-badge">{{ $order->status }}</span>
                                                                </td>
                                                                <td>
                                                                    <a href="{{ route('front.order.details', encrypt($order->id)) }}" class="btn btn-quickview btn-outline btn-default btn-rounded btn-sm mb-2 mb-lg-0">@lang('public.details')</a>
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--  dashboard section end -->

@endsection


