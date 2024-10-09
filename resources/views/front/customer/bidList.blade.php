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
                                            <h3>@lang('public.bid_list')</h3>
                                        </div>
                                        <div class="product-wrapper-grid">
                                            <div class="row margin-res">
                                                @foreach ($bids as $bid)
                                                <div class="col-xl-3 col-6 col-grid-box">
                                                    <div class="card product-card border-0 rounded">
                                                        <div class="product-box">
                                                            <div class="img-wrapper">
                                                                <div class="front text-center">
                                                                    <a href="{{ route('front.product.details',encrypt($bid->product->id)) }}">
                                                                        <img src="{{ asset('images/products/'. $bid->product->product_thumbnail_image) }}" class="img-fluid" alt="" style="width: 500px;">
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            <div class="product-detail text-center p-3">
                                                                <a href="{{ route('front.product.details',encrypt($bid->product->id)) }}">
                                                                    @if (app()->getLocale() == 'arab')
                                                                    <h6>{{ $bid->product->product_name_arabic }}</h6>
                                                                    @else
                                                                    <h6>{{ $bid->product->product_name }}</h6>
                                                                    @endif
                                                                </a>
                                                                @if (app()->getLocale() == 'arab')
                                                                <div class="rating">@lang('public.vendor_company', ['company_name' => $bid->vendor->company_name_arabic])</div>
                                                                @else
                                                                <div class="rating">@lang('public.vendor_name', ['vendor_name' => $bid->vendor->name])</div>
                                                                @endif
                                                                <div class="price-info">
                                                                    @if ($bid->vendor->verified_vendor == 1)
                                                                    <img src="{{ asset('images/verified.png') }}" style="width: 80px;">
                                                                    @elseif ($bid->vendor->platinum_vendor == 1)
                                                                    <img src="{{ asset('images/platinum.png') }}" style="width: 80px;">
                                                                    @else
                                                                    <span class="big-deal mb-5" style="width: 80px; padding: 4px; padding-left: 26px;">@lang('public.seller')</span>
                                                                    @endif
                                                                </div>
                                                                <div class="mt-3">
                                                                    <a class="btn btn-quickview btn-outline btn-default btn-sm mb-2" href="{{ URL('/chatify/'.$bid->vendor->id)}}" target="_blank">@lang('public.contact_seller')</a>
                                                                </div>
                                                                <div>
                                                                    <a class="btn btn-quickview btn-outline btn-default btn-sm" href="{{ route('front.product.details',encrypt($bid->product->id)) }}" target="_blank">@lang('public.see_details')</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        <div class="row justify-content-center mt-4">
                                            <div class="col-auto">
                                                {{ $bids->links('front.pagination.custom') }}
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
    </div>
</section>
<!--  dashboard section end -->

@endsection


