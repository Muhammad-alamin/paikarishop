@extends('seller.layouts.master')

@section('content')

<!-- content @s -->
<div class="nk-content ">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between g-3">
                        <div class="nk-block-head-content">
                            <h3 class="nk-block-title page-title">Product Details</h3>
                            <div class="nk-block-des text-soft">
                                <p>An example page for product details</p>
                            </div>
                        </div>
                        <div class="nk-block-head-content">
                            <a href="html/product-list.html" class="btn btn-outline-light bg-white d-none d-sm-inline-flex"><em class="icon ni ni-arrow-left"></em><span>Back</span></a>
                            <a href="html/product-list.html" class="btn btn-icon btn-outline-light bg-white d-inline-flex d-sm-none"><em class="icon ni ni-arrow-left"></em></a>
                        </div>
                    </div>
                </div><!-- .nk-block-head -->
                <div class="nk-block">
                    <div class="card card-bordered">
                        <div class="card-inner">
                            <div class="row pb-5">
                                <div class="col-lg-6">
                                    <div class="product-gallery me-xl-1 me-xxl-5">
                                        <div class="slider-init" id="sliderFor" data-slick='{"arrows": false, "fade": true, "asNavFor":"#sliderNav", "slidesToShow": 1, "slidesToScroll": 1}'>
                                            <div class="slider-item rounded">
                                                <img src="{{asset('images/products/'.$details->products->product_thumbnail_image)}}" class="rounded w-100" alt="">
                                            </div>
                                            @php($images = json_decode($details->products->product_image))
                                            @if($images)
                                            @foreach($images as $eachimage)
                                            <div class="slider-item rounded">
                                                <img src="{{asset('images/products/'.$eachimage)}}" class="rounded w-100" alt="">
                                            </div>
                                            @endforeach
                                            @endif
                                        </div><!-- .slider-init -->
                                        <div class="slider-init slider-nav" id="sliderNav" data-slick='{"arrows": false, "slidesToShow": 5, "slidesToScroll": 1, "asNavFor":"#sliderFor", "centerMode":true, "focusOnSelect": true,
                                                "responsive":[ {"breakpoint": 1539,"settings":{"slidesToShow": 4}}, {"breakpoint": 768,"settings":{"slidesToShow": 3}}, {"breakpoint": 420,"settings":{"slidesToShow": 2}} ]
                                            }'>
                                            <div class="slider-item">
                                                <div class="thumb">
                                                    <img src="{{asset('images/products/'.$details->products->product_thumbnail_image)}}" class="rounded" alt="">
                                                </div>
                                            </div>
                                            @php($images = json_decode($details->products->product_image))
                                            @if($images)
                                            @foreach($images as $eachimage)
                                            <div class="slider-item">
                                                <div class="thumb">
                                                    <img src="{{asset('images/products/'.$eachimage)}}" class="rounded" alt="">
                                                </div>
                                            </div>
                                            @endforeach
                                            @endif
                                        </div><!-- .slider-nav -->
                                    </div><!-- .product-gallery -->
                                </div><!-- .col -->
                                <div class="col-lg-6">
                                    <div class="product-info mt-5 me-xxl-5">
                                        <h4 class="product-price text-primary">$ {{number_format($details->products->product_regular_price,2)}}</h4>
                                        <h2 class="product-title">{{ $details->products->product_name }}</h2>

                                        <div class="product-excrept text-soft">
                                            <p class="lead">Min Order : {{ $details->products->order_min_quantity }} {{ $details->products->product_form }}</p>
                                        </div>
                                        <?php
                                            $priceRange = DB::table('product_price_ranges')->where('product_id', $details->product_id)->get();
                                        ?>
                                        @if (empty($priceRange))
                                        @else
                                        <div class="product-meta">
                                            <ul class="d-flex g-3 gx-5">
                                                @foreach ($priceRange as $priceRange)
                                                <li>
                                                    <div class="fs-16px fw-bold text-secondary ">{{ $priceRange->min_quantity_range }} {{ $priceRange->selector_range }} {{ $priceRange->max_quantity_range }}</div>
                                                    <div class="fs-14px text-muted">USD {{ $priceRange->price_range }}</div>
                                                </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                        @endif
                                        @if (!empty($details->each_product_price))
                                        <div class="box-product-style-size mt-30">
                                            <div class="row">
                                                <p class="font-lg color-gray-900"><span class="color-brand-2 nameColor">Variant:</span></p>
                                                <br>
                                                <div class="col-lg-8 col-md-12 mb-20">
                                                    <?php
                                                        $eachProductPrices = json_decode($details->each_product_price, true);
                                                    ?>
                                                    @foreach ($eachProductPrices as $attributeId => $price)
                                                        <?php
                                                            $attribute = DB::table('attributes')->where('id', $attributeId)->first();
                                                            $orderRequests = DB::table('order_requests')->get(); // Fetch the data from the order_requests table
                                                        ?>
                                                        @if ($attribute)
                                                            <ul class="list-attributes">
                                                                <li class="attribute-item" title="Color">{{ $attribute->attributes_colour }}</li>
                                                                <li class="attribute-item" title="Size">{{ $attribute->attributes_size }}</li>
                                                                <li class="attribute-item" title="Price">$ {{ $price }}</li>
                                                                <li class="attribute-item" title="Quantity">
                                                                    <input type="button" value="-" class="qtyPlus btnItemUpdate" data-attribute_id="{{ $attribute->id }}" data-attribute_price="{{ $attribute->attributes_price }}" data-product_id="{{ $attribute->product_id }}" onclick="changeQuantity(this, -1)" />
                                                                    @foreach ($orderRequests as $orderRequest)
                                                                        <?php
                                                                            $totalProductQuantity = json_decode($orderRequest->total_product_quantity, true);
                                                                        ?>
                                                                        @foreach ($totalProductQuantity as $attributeId => $quantity)
                                                                            <input type="text" name="quantity" value="{{ $quantity }}" class="quantity-input" style="width: 30px; text-align: center;" />
                                                                        @endforeach
                                                                    @endforeach
                                                                    <input type="button" value="+" class="qtyMinus btnItemUpdate" data-attribute_id="{{ $attribute->id }}" data-attribute_price="{{ $attribute->attributes_price }}" data-product_id="{{ $attribute->product_id }}" onclick="changeQuantity(this, 1)" />
                                                                </li>
                                                            </ul>
                                                        @endif
                                                    @endforeach
                                                </div>
                                                <div class="col-lg-4 col-md-12 mb-20">
                                                    <div class="banner-small banner-laptop bg-16 text-center">
                                                        <span class="color-brand-3 font-md">New Arrivals</span>
                                                        <h4 class="mb-10 color-gray-1000">Tables Collection</h4>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                        <div class="product-meta">
                                            <ul class="d-flex flex-wrap ailgn-center g-2 pt-1">
                                                <li class="w-140px">
                                                    <div class="form-control-wrap number-spinner-wrap">
                                                        <button class="btn btn-icon btn-outline-light number-spinner-btn number-minus" data-number="minus"><em class="icon ni ni-minus"></em></button>
                                                        <input type="number" class="form-control number-spinner" value="0">
                                                        <button class="btn btn-icon btn-outline-light number-spinner-btn number-plus" data-number="plus"><em class="icon ni ni-plus"></em></button>
                                                    </div>
                                                </li>
                                                <li>
                                                    <button class="btn btn-primary">Add to Cart</button>
                                                </li>
                                                <li class="ms-n1">
                                                    <button class="btn btn-icon btn-trigger text-primary"><em class="icon ni ni-heart"></em></button>
                                                </li>
                                            </ul>
                                        </div><!-- .product-meta -->
                                    </div><!-- .product-info -->
                                </div><!-- .col -->
                            </div><!-- .row -->
                        </div>
                    </div>
                </div><!-- .nk-block -->
            </div>
        </div>
    </div>
</div>
<!-- content @e -->

@endsection
