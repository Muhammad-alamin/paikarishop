@extends('front.layouts.master')
@section('content')

<main class="main">
    <div class="section-box">
      <div class="breadcrumbs-div">
        <div class="container">
          <ul class="breadcrumb">
            <li><a class="font-xs color-gray-1000" href="{{ route('home') }}">Home</a></li>
            <li><a class="font-xs color-gray-500" href="javascript:void(0)">{{ $vendor->name }}</a></li>
          </ul>
        </div>
      </div>
    </div>
    <section class="section-box shop-template mt-30">
      <div class="container">
        <div class="d-flex box-banner-vendor">
          <div class="vendor-left">
            <div class="banner-vendor"><img src="{{ asset('images/cover_image/' . $vendor->cover_image) }}" style="width:825px; height: 250px;" alt="Ecom">
              <div class="d-flex box-info-vendor">
                <div class="avarta"><img class="mb-5" src="{{ asset('images/logo/' . $vendor->logo) }}" style="height: 40px;" alt="Ecom"><a class="btn btn-buy font-xs" href="shop-fullwidth.html">{{ $totalProducts }} Products</a></div>
                <div class="info-vendor">
                  <h4 class="mb-5">{{ $vendor->name }}</h4><span class="font-xs color-gray-500 mr-20">Member since {{ $vendor->member_since }}</span>
                  <div class="d-inline-block">
                    @if ($vendor->verified_vendor == 1)
                    <img src="{{ asset('images/verified.png') }}" style="width: 80px;">
                    @elseif ($vendor->platinum_vendor == 1)
                    <img src="{{ asset('images/platinum.png') }}" style="width: 80px;">
                    @else
                    <span class="big-deal mb-5" style="width: 80px; padding: 4px; padding-left: 26px;">Seller</span>
                    @endif
                  </div>
                  <img src="{{ asset('images/india_flag_icon.png') }}" style="margin-left:10px; width: 20px; height: 20px">
                  @if(App\Models\VendoRating::where('rating_approval','=', 'Approved')
                  ->where('vendor_id',$vendor->id)->sum('rating'))
                  <?php
                  $relatedRatingSum = App\Models\VendoRating::where('rating_approval','=', 'Approved')
                      ->where('vendor_id',$vendor->id)->sum('rating');
                  $relatedRatingCount = App\Models\VendoRating::where('rating_approval','=', 'Approved')
                      ->where('vendor_id',$vendor->id)->count();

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

                          <i class="fas fa-star" style="color: darkorange; font-size: 10px;"></i>
                      @endfor

                      @for ($j = $relatedAvarageStarRating+1; $j <= 5; $j++)

                          <i class="fas fa-star" style="color: lightgrey; font-size: 10px;"></i>
                      @endfor

                      <a href="product-default.html" class="font-xs color-gray-500">({{$relatedRatingCount}})</a>
                  </div>
                  @else
                  <br>
                  <div>
                      <span href="#" class="rating-reviews">No Review</span>
                  </div>
                  @endif
                </div>
                {{-- <div class="vendor-contact">
                  <div class="row">
                    <div class="col-xl-7 col-lg-12">
                      <div class="d-inline-block font-md color-gray-500 location mb-10">{{ $vendor->address .' '.$vendor->city .' '.$vendor->country}}</div>
                    </div>
                    <div class="col-xl-5 col-lg-12">
                      <div class="d-inline-block font-md color-gray-500 phone">{{ $vendor->mobile }}<br>{{ $vendor->alternate_mobile_no }}</div>
                    </div>
                  </div>
                </div> --}}
              </div>
            </div>
          </div>
          <div class="vendor-right">
            <div class="box-featured-product">
                <div class="item-featured">
                    <div class="featured-icon"><i class="fas fa-truck"></i></div>
                    <div class="featured-info">
                        <span class="font-sm-bold color-gray-1000">Wide Range of Products</span>
                        <p class="font-sm color-gray-500 font-medium">Explore diverse products from trusted suppliers.</p>
                    </div>
                </div>
                <div class="item-featured">
                    <div class="featured-icon"><i class="fas fa-headset"></i></div>
                    <div class="featured-info">
                        <span class="font-sm-bold color-gray-1000">Custom Solutions</span>
                        <p class="font-sm color-gray-500 font-medium">Collaborate for tailored business solutions.</p>
                    </div>
                </div>
                <div class="item-featured">
                    <div class="featured-icon"><i class="fas fa-undo"></i></div>
                    <div class="featured-info">
                        <span class="font-sm-bold color-gray-1000">Reliable Supply Chain</span>
                        <p class="font-sm color-gray-500 font-medium">Secure and reliable supply chain.</p>
                    </div>
                </div>
                <div class="item-featured">
                    <div class="featured-icon"><i class="fas fa-lock"></i></div>
                    <div class="featured-info">
                        <span class="font-sm-bold color-gray-1000">Streamlined Ordering Process</span>
                        <p class="font-sm color-gray-500 font-medium">Efficient and accurate ordering process.</p>
                    </div>
                </div>
            </div>
          </div>
        </div>
        <div class="border-bottom mb-20 border-vendor"></div>
        <div class="comments-area">
            <div class="row">
              <div class="col-lg-6">
                <h4 class="mb-30 title-question">Submit Your Review</h4>
                <div class="review-form-wrapper">
                    <p class="mb-3">Your email address will not be published. Required
                        fields are marked *</p>
                    <form action="{{route('seller.rating.store')}}" method="post" class="review-form" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" value="{{$vendor->id}}" name="vendor_id">
                        <div class="rating-container">
                            <label for="5-stars" class="star rating-label">Rate this Seller :</label>
                            <div class="star-rating">
                              <input type="radio" id="5-stars" name="rating" value="5" />
                              <label for="5-stars" class="star">&#9733;</label>
                              <input type="radio" id="4-stars" name="rating" value="4" />
                              <label for="4-stars" class="star">&#9733;</label>
                              <input type="radio" id="3-stars" name="rating" value="3" />
                              <label for="3-stars" class="star">&#9733;</label>
                              <input type="radio" id="2-stars" name="rating" value="2" />
                              <label for="2-stars" class="star">&#9733;</label>
                              <input type="radio" id="1-star" name="rating" value="1" />
                              <label for="1-star" class="star">&#9733;</label>
                            </div>
                        </div>
                        @error('rating')<i class="text-danger" style="color: red">{{$message}}</i>@enderror
                        <br>
                        <textarea cols="30" rows="6" placeholder="Write Your Review Here..."  class="form-control" id="review" name="review" required></textarea>
                        @error('review')<i class="text-danger" style="color: red">{{$message}}</i>@enderror
                        <br>
                        <button type="submit" class="btn btn-dark">Submit
                            Review</button>
                    </form>
                </div>
              </div>
              <div class="col-lg-6">
                <h4 class="mb-30 title-question">Customer reviews</h4>
                @if(count($ratings)>0)
                  @foreach($ratings as $rating)
                  <div class="comment-list">
                    <div class="single-comment justify-content-between d-flex mb-30 hover-up">
                      <div class="user justify-content-between d-flex">
                        {{-- <div class="thumb text-center"><a class="font-heading text-brand" href="#">{{$rating['users'] ['name']}}</a></div> --}}
                        <div class="desc">
                          <div class="d-flex justify-content-between mb-10">
                            <div class="d-flex align-items-center"><span class="font-xs color-gray-700">{{date("d-m-Y H:i:s", strtotime($rating ['created_at']))}}</span></div>
                            <div class=" d-inline-block" style="margin-left: 10px">
                              @for($star = 1; $star <= $rating['rating']; $star++)

                              <i class="fas fa-star" style="color: darkorange"></i>
                              @endfor

                              @for ($j = $avarageStarRating+1; $j <= 5; $j++)

                              <i class="fas fa-star" style="color: lightgrey"></i>
                              @endfor
                            </div>
                          </div>
                          <p class="mb-10 font-sm color-gray-900">{{$rating['review']}}</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  @endforeach
                  @else
                  <br>
                  <h4 class="alert-title text-center text-danger"><i class="fas fa-comments"></i> Reviews not found!</h4>
                @endif
                <div class="tab tab-nav-boxed tab-nav-outline tab-nav-center">
                    <!-- Modal HTML embedded directly into document -->
                    <div id="ex1" class="modal" style="margin-top: 100px;">
                        <div class="tab-content">
                            @if(count($AllRatings)>0)
                                @foreach($AllRatings as $rating)
                                <div class="comment-list">
                                    <div class="single-comment justify-content-between d-flex mb-30 hover-up">
                                      <div class="user justify-content-between d-flex">
                                        {{-- <div class="thumb text-center"><a class="font-heading text-brand" href="#">{{$rating['users'] ['name']}}</a></div> --}}
                                        <div class="desc">
                                          <div class="d-flex justify-content-between mb-10">
                                            <div class="d-flex align-items-center" style="margin-left: 10px"><span class="font-xs color-gray-700">{{date("d-m-Y H:i:s", strtotime($rating ['created_at']))}}</span></div>
                                            <div class=" d-inline-block" style="margin-left: 10px">
                                              @for($star = 1; $star <= $rating['rating']; $star++)

                                              <i class="fas fa-star" style="color: darkorange"></i>
                                              @endfor

                                              @for ($j = $avarageStarRating+1; $j <= 5; $j++)

                                              <i class="fas fa-star" style="color: lightgrey"></i>
                                              @endfor
                                            </div>
                                          </div>
                                          <p class="mb-10 font-sm color-gray-900">{{$rating['review']}}</p>
                                          <div class="profile-ud-item">
                                            @if($rating->rating_image)
                                                <div class="profile-ud wider">
                                                    @php($images = json_decode($rating->rating_image))
                                                    @foreach($images as $eachimage)
                                                        <img src="{{asset('images/rating/images/'.$eachimage)}}" class="img-fluid " alt="" style="height: 80px; width: 80px;"
                                                             data-zoom-image="{{asset('images/rating/images/'.$eachimage)}}" width="400" height="400">
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                @endforeach
                                    <hr>
                            @else
                                <br>
                                <h4 class="alert-title text-center text-danger">
                                    <i class="fas fa-comments"></i> Reviews not found!</h4>
                            @endif
                        </div>
                        <a href="#" rel="modal:close">Close</a>
                    </div>

                    <br>
                    <!-- Link to open the modal -->
                    <div class="text-center">
                        <a href="#ex1"  class="btn btn-small btn-success btn-outline btn-ellipse"  rel="modal:open">All Reviews</a>
                    </div>
                </div>
              </div>
            </div>
          </div>
      </div>
    </section>
  </main>
@endsection
