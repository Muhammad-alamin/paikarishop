@extends('seller.layouts.master')

@section('content')


    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <br>
                    <div class="nk-block-head nk-block-head-sm">
                        <div class="nk-block-between g-3">
                            <div class="nk-block-head-content">
                                <h3 class="nk-block-title page-title">@lang('public.product_details_title') / <strong class="text-primary small">@lang('public.details')</strong></h3>
                            </div>
                            <div class="nk-block-head-content">
                                <a href="{{route('seller.products.index')}}" class="btn btn-outline-light bg-white d-none d-sm-inline-flex"><em class="icon ni ni-arrow-left"></em><span>@lang('public.back')</span></a>
                                <a href="{{route('seller.products.index')}}" class="btn btn-icon btn-outline-light bg-white d-inline-flex d-sm-none"><em class="icon ni ni-arrow-left"></em></a>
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
                                                <h5 class="title">@lang('public.product_details_title')</h5>
                                                <p></p>
                                            </div><!-- .nk-block-head -->
                                            <div class="profile-ud-list">
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.product_name')</span>
                                                        <span class="profile-ud-value">{{$product->product_name}}</span>
                                                    </div>
                                                </div>
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.category_name')</span>
                                                        <span class="profile-ud-value">{{$product->category->category_name}}</span>
                                                    </div>
                                                </div>
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.vendor_name')</span>
                                                        <span class="profile-ud-value">{{$product->user->name}}</span>
                                                    </div>
                                                </div>
                                                <div class="profile-ud-item col-lg-12">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.product_description')</span>
                                                        <span class="profile-ud-value">{{$product->product_description}}</span>
                                                    </div>
                                                </div>
                                            </div><!-- .profile-ud-list -->
                                        </div><!-- .nk-block -->
                                        <div class="nk-block">
                                            <div class="profile-ud-list">
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.product_sku')</span>
                                                        <span class="profile-ud-value">{{$product->product_sku}}</span>
                                                    </div>
                                                </div>
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.product_code')</span>
                                                        <span class="profile-ud-value">{{$product->product_code}}</span>
                                                    </div>
                                                </div>
                                                <div class="profile-ud-item " >
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.product_buying_date')</span>
                                                        <span class="profile-ud-value">{{$product->product_buying_date}}</span>
                                                    </div>
                                                </div>

                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.product_image')</span>
                                                        @php($images = json_decode($product->product_image))
                                                        @foreach($images as $eachimage)

                                                            <img src="{{asset('images/products/'.$eachimage)}}" class="img-fluid " alt="" style="height: 40px; width: 40px; margin-left: 3px">

                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.product_thumbnail_image')</span>

                                                            <img src="{{asset('images/products/'. $product->product_thumbnail_image)}}" class="img-fluid " alt="" style="height: 40px; width: 40px;">

                                                    </div>
                                                </div>
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.product_regular_price')</span>
                                                        <span class="profile-ud-value">{{$product->product_regular_price}}</span>
                                                    </div>
                                                </div>
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.product_stock')</span>
                                                        <span class="profile-ud-value">{{$product->stock}}</span>
                                                    </div>
                                                </div>

                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.product_status')</span>
                                                        @if($product->product_status == 'Active')
                                                            <span class="profile-ud-value text-success">@lang('public.active')</span>
                                                        @else
                                                            <span class="profile-ud-value text-danger">@lang('public.inactive')</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div><!-- .profile-ud-list -->
                                        </div><!-- .nk-block -->
                                    </div><!-- .card-inner -->
                                </div><!-- .card-content -->
                            </div><!-- .card-aside-wrap -->
                        </div><!-- .card -->
                    </div><!-- .nk-block -->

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
                                                <h5 class="title">@lang('public.varient_details')</h5>
                                                <p></p>
                                            </div><!-- .nk-block-head -->
                                            <div class="profile-ud-list">
                                                @foreach ($product->attributes as $attributes)
                                                <div class="profile-ud-item col-lg-2">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.sku')</span>
                                                        <span class="profile-ud-value">{{$attributes->attributes_sku}}</span>
                                                    </div>
                                                </div>
                                                <div class="profile-ud-item col-lg-2">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.colour')</span>
                                                        <span class="profile-ud-value">{{$attributes->attributes_colour}}</span>
                                                    </div>
                                                </div>
                                                <div class="profile-ud-item col-lg-3" style="margin-left: 20px">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.size')</span>
                                                        <span class="profile-ud-value">{{$attributes->attributes_size}}</span>
                                                    </div>
                                                </div>
                                                <div class="profile-ud-item col-lg-2">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.price')</span>
                                                        <span class="profile-ud-value">{{$attributes->attributes_price}}</span>
                                                    </div>
                                                </div>
                                                <div class="profile-ud-item col-lg-2">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.stock')</span>
                                                        <span class="profile-ud-value">{{$attributes->attributes_stock}}</span>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div><!-- .profile-ud-list -->
                                        </div><!-- .nk-block -->
                                    </div><!-- .card-inner -->
                                </div><!-- .card-content -->
                            </div><!-- .card-aside-wrap -->
                        </div><!-- .card -->
                    </div><!-- .nk-block -->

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
                                                <h5 class="title">@lang('public.whole_sale_price_details')</h5>
                                                <p></p>
                                            </div><!-- .nk-block-head -->
                                            <div class="profile-ud-list">
                                                @foreach ($product->priceRanges as $priceRanges)
                                                <div class="profile-ud-item col-lg-2">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.min_quantity')</span>
                                                        <span class="profile-ud-value">{{$priceRanges->min_quantity_range}}</span>
                                                    </div>
                                                </div>
                                                <div class="profile-ud-item col-lg-2">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.selector_range')</span>
                                                        <span class="profile-ud-value">{{$priceRanges->selector_range}}</span>
                                                    </div>
                                                </div>
                                                <div class="profile-ud-item col-lg-2" style="margin-left: 20px">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.max_quantity')</span>
                                                        <span class="profile-ud-value">{{$priceRanges->max_quantity_range}}</span>
                                                    </div>
                                                </div>
                                                <div class="profile-ud-item col-lg-2">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.price_range')</span>
                                                        <span class="profile-ud-value">{{$priceRanges->price_range}}</span>
                                                    </div>
                                                </div>
                                                @endforeach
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

