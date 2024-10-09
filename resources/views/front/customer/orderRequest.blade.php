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
                                                        <th scope="col">@lang('public.approval')</th>
                                                        <th scope="col">@lang('public.contact')</th>
                                                        <th scope="col">@lang('public.details')</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($orderRequests as $orderRequest)
                                                        @if (is_array(json_decode($orderRequest->product_name)))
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
                                                                    <span class="fs-6">$ {{ $orderRequest->total_product_price + $orderRequest->shipping_negotiate_amount}}</span>
                                                                </td>
                                                                <td>
                                                                    @if ($orderRequest->status == 'Pending')
                                                                        <span class="badge rounded-pill bg-danger custom-badge">@lang('public.unapproved')</span>
                                                                    @else
                                                                        <span class="badge rounded-pill bg-success custom-badge">@lang('public.approved')</span>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    <a href="{{ URL('/chatify/'. $orderRequest->user->id)}}" class="btn btn-quickview btn-outline btn-default btn-rounded btn-sm mb-2 mb-lg-0">@lang('public.contact_supplier')</a>
                                                                </td>
                                                                @if ($orderRequest->status == 'Send')
                                                                    <td>
                                                                        <a href="{{ route('front.request.order.invoice', encrypt($orderRequest->id)) }}" style="margin-right: 10px;" class="btn btn-quickview btn-outline btn-default btn-rounded btn-sm mb-2 mb-lg-0">@lang('public.details')</a>
                                                                    </td>
                                                                @else
                                                                    <td></td>
                                                                @endif
                                                            </tr>
                                                        @else
                                                            <tr>
                                                                <td>
                                                                    <a href="javascript:void(0)">
                                                                        <img src="{{asset('images/products/'.$orderRequest->products->product_thumbnail_image)}}"
                                                                            class="blur-up lazyloaded" alt="">
                                                                    </a>
                                                                </td>
                                                                <td>
                                                                    @if (app()->getLocale() == 'arab')
                                                                    <span class="mt-0">{{ $orderRequest->products->product_name_arabic }}</span>
                                                                    @else
                                                                    <span class="mt-0">{{ $orderRequest->products->product_name }}</span>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    <span class="fs-6">$ {{ $orderRequest->total_product_price + $orderRequest->shipping_negotiate_amount}}</span>
                                                                </td>
                                                                <td>
                                                                    @if ($orderRequest->status == 'Pending')
                                                                        <span class="badge rounded-pill bg-danger custom-badge">@lang('public.unapproved')</span>
                                                                    @else
                                                                        <span class="badge rounded-pill bg-success custom-badge">@lang('public.approved')</span>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    <a href="{{ URL('/chatify/'. $orderRequest->user->id)}}"  class="btn btn-quickview btn-outline btn-default btn-rounded btn-sm mb-2 mb-lg-0">@lang('public.contact_supplier')</a>
                                                                </td>
                                                                @if ($orderRequest->status == 'Send')
                                                                    <td>
                                                                        <a href="{{ route('front.request.order.invoice', encrypt($orderRequest->id)) }}" style="margin-right: 10px;" class="btn btn-quickview btn-outline btn-default btn-rounded btn-sm mb-2 mb-lg-0">@lang('public.details')</a>
                                                                    </td>
                                                                @else
                                                                    <td></td>
                                                                @endif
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


