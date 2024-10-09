<div class="row margin-res">
    @foreach ($products as $product)
    <div class="col-xl-3 col-6 col-grid-box">
        <div class="product-box">
            <div class="img-wrapper">
                <div class="front">
                    <a href="{{ route('front.product.details',encrypt($product->id)) }}"><img src="{{ asset('images/products/'. $product->product_thumbnail_image) }}"
                            class="img-fluid blur-up lazyload bg-img"
                            alt=""></a>
                </div>
                <div class="back">
                    <a href="{{ route('front.product.details',encrypt($product->id)) }}"><img src="{{ asset('images/products/'. $product->product_thumbnail_image) }}"
                            class="img-fluid blur-up lazyload bg-img"
                            alt=""></a>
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
                <div>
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
                        <span href="#" class="rating-reviews">@lang('public.no_review')</span>
                    </div>
                    @endif
                    <a href="product-page(no-sidebar).html">
                        @if (app()->getLocale() == 'arab')
                        <h6>{{$product->product_name_arabic}}</h6>
                        @else
                        <h6>{{$product->product_name}}</h6>
                        @endif
                    </a>
                    <p>{!! \Illuminate\Support\Str::limit(strip_tags($product->product_description), 1500) !!}</p>
                    <h4>$ {{number_format($product->product_regular_price,2)}}</h4>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>


