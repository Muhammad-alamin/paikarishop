@extends('front.layouts.master')
@section('content')

@include('front.accountBreadCum')


<!--  dashboard section start -->
<section class="dashboard-section section-b-space user-dashboard-section">
    <div class="container">
        <div class="row">
            @include('front.accountNav')
            <div class="col-lg-9">
                <div class="tab-pane fade active show" id="wishlist" role="tabpanel">
                    <div class="row">
                        <div class="col-12">
                            <div class="card dashboard-table mt-0">
                                <div class="card-body table-responsive-sm">
                                    <div class="top-sec">
                                        <h3>@lang('public.my_wishlist')</h3>
                                    </div>
                                    <div class="table-responsive-xl">
                                        <table class="table cart-table wishlist-table">
                                            <thead>
                                                <tr class="table-head">
                                                    <th scope="col">@lang('public.image')</th>
                                                    <th scope="col">@lang('public.stock')</th>
                                                    <th scope="col">@lang('public.product_details')</th>
                                                    <th scope="col">@lang('public.price')</th>
                                                    <th scope="col">@lang('public.action')</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($wishlist as $eachWishlist)
                                                <tr>
                                                    <td>
                                                        <a href="javascript:void(0)">
                                                            <img src="{{asset('images/products/'.$eachWishlist->product->product_thumbnail_image)}}" class="blur-up lazyloaded" alt="">
                                                        </a>
                                                    </td>
                                                    <td>
                                                        @php($attrPro = \App\Models\Attributes::where('product_id',$eachWishlist->product->id)->count())
                                                        @if($eachWishlist->product->product_quantity > 0)
                                                            <label class="product-label label-discount" style="color: green">@lang('public.stock_in')</label>
                                                        @elseif($attrPro > 0)
                                                            <label class="product-label label-discount" style="color: rebeccapurple">@lang('public.variant_product')</label>
                                                        @else
                                                            <label class="product-label label-discount"  style="color: red">@lang('public.stock_out')</label>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if (app()->getLocale() == 'arab')
                                                        <span>{{$eachWishlist->product->product_name_arabic}}</span>
                                                        @else
                                                        <span>{{$eachWishlist->product->product_name}}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($eachWishlist->product->product_discount_price == null)
                                                            <span class="new-price">$ {{ number_format($eachWishlist->product->product_regular_price) }}</span>
                                                        @else
                                                            <span class="new-price">$ {{ number_format($eachWishlist->product->product_discount_price )}}</span>
                                                            <span class="old-price">$ {{number_format($eachWishlist->product->product_regular_price)}}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="d-lg-flex">
                                                            <a href="{{ route('front.product.details',encrypt($eachWishlist->product->id)) }}"
                                                                style="margin-right: 10px;" class="btn btn-quickview btn-outline btn-default btn-rounded btn-sm mb-2 mb-lg-0">@lang('public.details')</a>
                                                            <form action="{{route('delete.wishlist.product',$eachWishlist->id)}}" onclick="return confirm('@lang('public.confirm_delete')')" method="post" enctype="multipart/form-data">
                                                                @csrf
                                                            <button type="submit" class="btn btn-quickview btn-outline btn-default btn-rounded btn-sm mb-2 mb-lg-0 btn-cart">@lang('public.remove')</button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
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
</section>
<!--  dashboard section end -->


@endsection


