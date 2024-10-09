@extends('front.layouts.master')
@section('content')


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-DHSJ/kGGSAX1A+eFZyPLga5HDz76PSMNtdPfU9A7kPMzrc9QI8k0ekntucWdxrOrbQusqyWbFXQNyUj5IOaK9g==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<section class="p-0">
    <div class="slider-animate home-slider">
        @foreach($sliders as $slider)
        <div>
            <div class="home">
                <img src="{{ asset($slider->slider_image) }}" alt="" class="bg-img blur-up lazyload">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="slider-contain product-detail">
                                <div>
                                    @if (app()->getLocale() == "en")
                                        <h1 class="animated font-cormorant" data-animation-in="fadeInUp"
                                        data-delay-in="1.3">{{ $slider->slider_title }}</h1>
                                    <p class="animated d-lg-block d-none" data-delay-in="1.4"
                                        data-animation-in="fadeInUp">{{ $slider->slider_description }}</p>
                                    <a href="{{ $slider->link }}" class="btn btn-solid animated" data-animation-in="fadeInUp"
                                        data-delay-in="0.5">shop now</a>
                                    @else
                                        <h1 class="animated font-cormorant" data-animation-in="fadeInUp"
                                        data-delay-in="1.3">{{ $slider->title_arabic }}</h1>
                                    <p class="animated d-lg-block d-none" data-delay-in="1.4"
                                        data-animation-in="fadeInUp">{{ $slider->slider_description_arabic }}</p>
                                    <a href="{{ $slider->link }}" class="btn btn-solid animated" data-animation-in="fadeInUp"
                                        data-delay-in="0.5">تسوق الآن</a>
                                    @endif

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>


<!-- Paragraph-->
<div class="title1 section-t-space">
    {{-- <h4>@lang('public.special_offer')</h4> --}}
    <h2 class="title-inner1">@lang('public.all_vendor')</h2>
</div>
<div class="container">
    <div class="row">
        <div class="col-lg-6 offset-lg-3">
            <div class="product-para">
                <p class="text-center"></p>
            </div>
        </div>
    </div>
</div>
<!-- Paragraph end -->
<br>
<br>
<br>
<!-- vendor list -->
<section class="vector-category">
    <div class="container">
      <div class="vector-slide-8 category-slide margin-default ratio_square">
        @foreach ($vendors as $vendor)
        <div>
            <a href="{{ route('vendor.details',encrypt($vendor->id)) }}">
              <div class="img-category">
                <div class="img-sec">
                  <img src="{{ asset('images/logo/'. $vendor->logo) }}" class="img-fluid" alt="">
                </div>
                @if (app()->getLocale() == 'arab')
                <h4>{{$vendor->company_name_arabic}}</h4>
                @else
                <h4>{{$vendor->name}}</h4>
                @endif
              </div>
            </a>
          </div>
        @endforeach
      </div>
    </div>
  </section>

<!-- vendor list end -->


 <!-- Paragraph-->
 <div class="title1 section-t-space">
    <h2 class="title-inner1">@lang('public.featured_vendor')</h2>
</div>
<div class="container">
    <div class="row">
        <div class="col-lg-6 offset-lg-3">
            <div class="product-para">
                <p class="text-center">@lang('public.latest_trends_description')</p>
            </div>
        </div>
    </div>
</div>
<!-- Paragraph end -->


<!-- featured vendor list -->
<section class="vector-category">
    <div class="container">
      <div class="vector-slide-8 category-slide margin-default ratio_square">
        @foreach ($featured_vendors as $vendor)
        <div>
            <a href="{{ route('vendor.details',encrypt($vendor->id)) }}">
              <div class="img-category">
                <div class="img-sec">
                  <img src="{{ asset('images/logo/'. $vendor->logo) }}" class="img-fluid" alt="">
                </div>
                @if (app()->getLocale() == 'arab')
                <h4>{{$vendor->company_name_arabic}}</h4>
                @else
                <h4>{{$vendor->name}}</h4>
                @endif
              </div>
            </a>
          </div>
        @endforeach
      </div>
    </div>
  </section>

<!--featured vendor list end -->

 <!-- Paragraph-->
 <div class="title1 section-t-space">
    {{-- <h4>@lang('public.special_offer')</h4> --}}
    <h2 class="title-inner1">@lang('public.featured_products')</h2>
</div>
<div class="container">
    <div class="row">
        <div class="col-lg-6 offset-lg-3">
            <div class="product-para">
                <p class="text-center">@lang('public.latest_trends_description')</p>
            </div>
        </div>
    </div>
</div>
<!-- Paragraph end -->


<!-- featured Product slider -->
<section class="section-b-space pt-0 ratio_asos">
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="product-4 product-m no-arrow">
                    @foreach ($featured_products as $product)
                    <div class="product-box">
                        <div class="img-wrapper">
                            <div class="front">
                                <a href="{{ route('front.product.details',encrypt($product->id)) }}"><img src="{{ asset('images/products/'. $product->product_thumbnail_image) }}"
                                        class="img-fluid blur-up lazyload bg-img" alt=""></a>
                            </div>
                            <div class="back">
                                <a href="{{ route('front.product.details',encrypt($product->id)) }}"><img src="{{ asset('images/products/'. $product->product_thumbnail_image) }}"
                                        class="img-fluid blur-up lazyload bg-img" alt=""></a>
                            </div>
                            @if(\Illuminate\Support\Facades\Auth::check())
                            @php($countWishlist = \App\Models\Wishlist::where(['user_id' => auth()->user()->id, 'w_product_id' => $product->id ])->count())
                            <div class="cart-info cart-wrap">
                                <a
                                    href="javascript:void(0)" title="@lang('public.add_to_wishlist')" data-pro_id="{{$product->id}}" class="updateWishlist">
                                    <i class=" @if($countWishlist > 0) fa-solid fa-heart @else fa-regular fa-heart @endif ">
                                    </i>
                                </a>
                            </div>
                            @else
                            <div class="cart-info cart-wrap">
                                <a
                                    href="javascript:void(0)" class="userLogin" title="@lang('public.add_to_wishlist')">
                                    <i class="fa-regular fa-heart"></i>
                                </a>
                            </div>
                            @endif
                        </div>
                        <div class="product-detail">
                            @if(App\Models\Rating::where('rating_approval','=', 'Approved')
                            ->where('product_id',$product->id)->sum('rating'))
                            <?php
                            $relatedRatingSum = App\Models\Rating::where('rating_approval','=', 'Approved')
                                ->where('product_id',$product->id)->sum('rating');
                            $relatedRatingCount = App\Models\Rating::where('rating_approval','=', 'Approved')
                                ->where('product_id',$product->id)->count();

                            if ($relatedRatingCount>0){
                                $relatedAvarageRating = round($relatedRatingSum/$relatedRatingCount,2);
                                $relatedAvarageStarRating = round($relatedRatingSum/$relatedRatingCount);
                            }else{
                                $relatedAvarageStarRating = 0;
                                $relatedAvarageRating = 0;
                            }
                            ?>
                            <div class="rating">

                                @for($star = 1; $star <= $relatedAvarageStarRating; $star++)

                                    <i class="fa fa-star" style="color: darkorange; font-size: 10px;"></i>
                                @endfor

                                @for ($j = $relatedAvarageStarRating+1; $j <= 5; $j++)

                                    <i class="fa fa-star" style="color: lightgrey; font-size: 10px;"></i>
                                @endfor

                                <a href="product-default.html" class="font-xs color-gray-500">({{$relatedRatingCount}})</a>
                            </div>
                            @else
                            <br>
                            <div>
                                <span href="javascript:void(0)" class="rating-reviews">@lang('public.no_review')</span>
                            </div>
                            @endif
                            <a href="{{ route('front.product.details',encrypt($product->id)) }}">
                                @if (app()->getLocale() == 'arab')
                                <h6>{{$product->product_name_arabic}}</h6>
                                @else
                                <h6>{{$product->product_name}}</h6>
                                @endif
                            </a>
                            <h4>$ {{number_format($product->product_regular_price,2)}}</h4>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
<!-- featured Product slider end -->


 <!-- Paragraph-->
 <div class="title1 section-t-space">
    {{-- <h4>@lang('public.special_offer')</h4> --}}
    <h2 class="title-inner1">@lang('public.top_selling_product')</h2>
</div>
<div class="container">
    <div class="row">
        <div class="col-lg-6 offset-lg-3">
            <div class="product-para">
                <p class="text-center">@lang('public.latest_trends_description')</p>
            </div>
        </div>
    </div>
</div>
<!-- Paragraph end -->


<!-- top selling Product slider -->
<section class="section-b-space pt-0 ratio_asos">
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="product-4 product-m no-arrow">
                    @foreach ($best_selling_products as $product)
                    <div class="product-box">
                        <div class="img-wrapper">
                            <div class="front">
                                <a href="{{ route('front.product.details',encrypt($product->id)) }}"><img src="{{ asset('images/products/'. $product->product_thumbnail_image) }}"
                                        class="img-fluid blur-up lazyload bg-img" alt=""></a>
                            </div>
                            <div class="back">
                                <a href="{{ route('front.product.details',encrypt($product->id)) }}"><img src="{{ asset('images/products/'. $product->product_thumbnail_image) }}"
                                        class="img-fluid blur-up lazyload bg-img" alt=""></a>
                            </div>
                            @if(\Illuminate\Support\Facades\Auth::check())
                            @php($countWishlist = \App\Models\Wishlist::where(['user_id' => auth()->user()->id, 'w_product_id' => $product->id ])->count())
                            <div class="cart-info cart-wrap">
                                <a
                                    href="javascript:void(0)" title="@lang('public.add_to_wishlist')" data-pro_id="{{$product->id}}" class="updateWishlist">
                                    <i class=" @if($countWishlist > 0) fa-solid fa-heart @else fa-regular fa-heart @endif ">
                                    </i>
                                </a>
                            </div>
                            @else
                            <div class="cart-info cart-wrap">
                                <a
                                    href="javascript:void(0)" class="userLogin" title="@lang('public.add_to_wishlist')">
                                    <i class="fa-regular fa-heart"></i>
                                </a>
                            </div>
                            @endif
                        </div>
                        <div class="product-detail">
                            @if(App\Models\Rating::where('rating_approval','=', 'Approved')
                            ->where('product_id',$product->id)->sum('rating'))
                            <?php
                            $relatedRatingSum = App\Models\Rating::where('rating_approval','=', 'Approved')
                                ->where('product_id',$product->id)->sum('rating');
                            $relatedRatingCount = App\Models\Rating::where('rating_approval','=', 'Approved')
                                ->where('product_id',$product->id)->count();

                            if ($relatedRatingCount>0){
                                $relatedAvarageRating = round($relatedRatingSum/$relatedRatingCount,2);
                                $relatedAvarageStarRating = round($relatedRatingSum/$relatedRatingCount);
                            }else{
                                $relatedAvarageStarRating = 0;
                                $relatedAvarageRating = 0;
                            }
                            ?>
                            <div class="rating">

                                @for($star = 1; $star <= $relatedAvarageStarRating; $star++)

                                    <i class="fa fa-star" style="color: darkorange; font-size: 10px;"></i>
                                @endfor

                                @for ($j = $relatedAvarageStarRating+1; $j <= 5; $j++)

                                    <i class="fa fa-star" style="color: lightgrey; font-size: 10px;"></i>
                                @endfor

                                <a href="product-default.html" class="font-xs color-gray-500">({{$relatedRatingCount}})</a>
                            </div>
                            @else
                            <br>
                            <div>
                                <span href="javascript:void(0)" class="rating-reviews">@lang('public.no_review')</span>
                            </div>
                            @endif
                            <a href="{{ route('front.product.details',encrypt($product->id)) }}">
                                @if (app()->getLocale() == 'arab')
                                <h6>{{$product->product_name_arabic}}</h6>
                                @else
                                <h6>{{$product->product_name}}</h6>
                                @endif
                            </a>
                            <h4>$ {{number_format($product->product_regular_price,2)}}</h4>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
<!-- top selling product end -->

@endsection

