@extends('seller.layouts.master')

@section('content')


<div class="nk-content ">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <br>
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between g-3">
                        <div class="nk-block-head-content">
                            <h3 class="nk-block-title page-title">@lang('public.rfq') / <strong class="text-primary small">@lang('public.details')</strong></h3>
                        </div>
                        <div class="nk-block-head-content">
                            <a href="{{route('seller.rfq')}}" class="btn btn-outline-light bg-white d-none d-sm-inline-flex"><em class="icon ni ni-arrow-left"></em><span>@lang('public.back')</span></a>
                            <a href="{{route('seller.rfq')}}" class="btn btn-icon btn-outline-light bg-white d-inline-flex d-sm-none"><em class="icon ni ni-arrow-left"></em></a>
                        </div>
                    </div>
                </div><!-- .nk-block-head -->
                <div class="nk-block">
                    <div class="card card-bordered">
                        <div class="card-aside-wrap">
                            <div class="card-content">
                                <ul class="nav nav-tabs nav-tabs-mb-icon nav-tabs-card">
                                    <li class="nav-item">
                                        <a class="nav-link active"><em class="icon ni ni-product-circle"></em><span>@lang('public.details')</span></a>
                                    </li>
                                </ul><!-- .nav-tabs -->
                                <div class="card-inner">
                                    <div class="nk-block">
                                        <div class="nk-block-head">
                                            <h5 class="title">@lang('public.rfq_details')</h5>
                                            <p></p>
                                        </div><!-- .nk-block-head -->
                                        <div class="profile-ud-list">
                                            <div class="profile-ud-item">
                                                <div class="profile-ud wider">
                                                    <span class="profile-ud-label">@lang('public.product_name')</span>
                                                    <span class="profile-ud-value">{{$rfqs->product_name_rfq}}</span>
                                                </div>
                                            </div>
                                            <div class="profile-ud-item">
                                                <div class="profile-ud wider">
                                                    <span class="profile-ud-label">@lang('public.quantity')</span>
                                                    <span class="profile-ud-value">{{$rfqs->product_quantity_rfq}} {{$rfqs->product_form_rfq}}</span>
                                                </div>
                                            </div>
                                            @if (isset($rfqs->product_file_rfq))
                                            <div class="profile-ud-item">
                                                <div class="profile-ud wider">
                                                    <span class="profile-ud-label">@lang('public.file')</span>
                                                    <span class="profile-ud-value"><a href="{{ asset('images/rfq/' . $rfqs->product_file_rfq) }}" target="_blank">@lang('public.view_file')</a></span>
                                                </div>
                                            </div>
                                            @else
                                            N/A
                                            @endif
                                            <div class="profile-ud-item col-lg-12">
                                                <div class="profile-ud wider">
                                                    <span class="profile-ud-label">@lang('public.description')</span>
                                                    <span class="profile-ud-value">{{$rfqs->product_description_rfq}}</span>
                                                </div>
                                            </div>
                                        </div><!-- .profile-ud-list -->
                                    </div><!-- .nk-block -->
                                    <div class="nk-block">
                                        <div class="profile-ud-list">
                                            <div class="profile-ud-item">
                                                <div class="profile-ud wider">
                                                    <span class="profile-ud-label">@lang('public.created_at')</span>
                                                    <span class="profile-ud-value">{{ \Carbon\Carbon::parse($rfqs->created_at)->diffForHumans() }}</span>
                                                </div>
                                            </div>
                                        </div><!-- .profile-ud-list -->
                                    </div><!-- .nk-block -->
                                </div><!-- .card-inner -->
                            </div><!-- .card-content -->
                        </div><!-- .card-aside-wrap -->
                    </div><!-- .card -->
                </div><!-- .nk-block -->
            </div>
        </div>
    </div>
</div>
<!-- content @e -->


@endsection
