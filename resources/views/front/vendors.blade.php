@extends('front.layouts.master')
@section('content')
<!-- breadcrumb start -->
<div class="breadcrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <div class="page-title">
                    <h2>@lang('public.suppliers')</h2>
                </div>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">@lang('public.home')</a></li>
                        <li class="breadcrumb-item active" aria-current="page">@lang('public.suppliers')</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb end -->


<!-- section start -->
<section class="section-b-space ratio_asos">
    <div class="collection-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-sm-3 collection-filter">
                    <!-- side-bar colleps block stat -->
                    <div class="collection-filter-block">
                        <!-- brand filter start -->
                        <div class="collection-mobile-back"><span class="filter-back"><i class="fa fa-angle-left" aria-hidden="true"></i> @lang('public.back')</span></div>
                        <div class="collection-collapse-block open">
                            <h3 class="collapse-block-title">@lang('public.supplier_by_categories')</h3>
                            <br>
                            <div class="collection-collapse-block-content">
                                <ul class="list-nav-arrow">
                                    @php $limit = 8; @endphp
                                    @foreach($categories->take($limit) as $category)
                                        <li style="padding: 10px;">
                                            @if (app()->getLocale() == 'arab')
                                            <a href="{{ route('category.vendor', encrypt($category->id)) }}" style="font-size: medium; color: grey;">
                                                {{ $category->category_name_arabic }}
                                                {{-- <span class="number">{{ $category->products()->count() }}</span> --}}
                                            </a>
                                            @else
                                            <a href="{{ route('category.vendor', encrypt($category->id)) }}" style="font-size: medium; color: grey;">
                                                {{ $category->category_name }}
                                                {{-- <span class="number">{{ $category->products()->count() }}</span> --}}
                                            </a>
                                            @endif

                                        </li>
                                    @endforeach
                                </ul>
                                <div>
                                    <div class="collapse" id="moreMenu">
                                        <ul class="list-nav-arrow">
                                            @foreach($categories->slice($limit) as $category)
                                                <li style="padding: 10px;">
                                                    @if (app()->getLocale() == 'arab')
                                                    <a href="{{ route('category.vendor', encrypt($category->id)) }}" style="font-size: medium; color: grey;">
                                                        {{ $category->category_name_arabic }}
                                                        {{-- <span class="number">{{ $category->products()->count() }}</span> --}}
                                                    </a>
                                                    @else
                                                    <a href="{{ route('category.vendor', encrypt($category->id)) }}" style="font-size: medium; color: grey;">
                                                        {{ $category->category_name }}
                                                        {{-- <span class="number">{{ $category->products()->count() }}</span> --}}
                                                    </a>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <a class="link-see-more mt-5" data-bs-toggle="collapse" href="#moreMenu" role="button" aria-expanded="false" aria-controls="moreMenu" style="font-size: medium; color: orange;">@lang('public.see_more')</a>
                                </div>
                            </div>
                        </div>
                        <!-- brand filter end -->
                        <!-- Supplier by Specification start -->
                        <div class="collection-collapse-block open">
                            <h3 class="collapse-block-title">@lang('public.supplier_by_specification')</h3>
                            <br>
                            <div class="collection-collapse-block-content">
                                <div class="content-slider mb-50">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <a class="btn btn-border mr-5" href="{{ route('all.vendors', ['sort' => 'platinum']) }}" style="padding-left: 0px !important;">
                                                <img src="{{ asset('images/platinum.png') }}" style="width: 80px;">
                                            </a>
                                        </div>
                                        <div class="col-lg-6">
                                            <a class="btn btn-border mr-5" href="{{ route('all.vendors', ['sort' => 'verified']) }}" style="padding-left: 0px !important;">
                                                <img src="{{ asset('images/verified.png') }}" style="width: 80px;">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Supplier by Specification end -->
                        <!-- Filter by Supplier start -->
                        <div class="collection-collapse-block border-0 open">
                            <h3 class="collapse-block-title">@lang('public.filter_by_supplier')</h3>
                            <br>
                            <div class="collection-collapse-block-content">
                                <form action="{{ route('all.vendors') }}" method="GET" enctype="multipart/form-data">
                                    <div class="widget widget-collapsible">
                                        <div class="widget-body">
                                            <span>@lang('public.filter'): </span>
                                            <button type="submit" class="btn btn-sm btn-primary" style="margin-left: 70px">@lang('public.filter')</button>
                                        </div>
                                        <br>
                                        <ul class="list-checkbox">
                                            @php $checked = []; @endphp <!-- Initialize $checked -->
                                            @foreach($supplier as $eachsupplier)
                                            @if (app()->getLocale() == 'arab')
                                            <li style="margin-bottom: 5px;">
                                                <label class="cb-container" style="color: grey;">
                                                    <input type="checkbox" name="brandFilter[]" value="{{ $eachsupplier->id }}" @if(in_array($eachsupplier->id,$checked)) checked @endif >
                                                    <span class="text-small" style="margin-left: 10px;">{{ $eachsupplier->company_name_arabic }}</span>
                                                    <span class="checkmark"></span>
                                                </label>
                                            </li>
                                            @else
                                            <li style="margin-bottom: 5px;">
                                                <label class="cb-container" style="color: grey;">
                                                    <input type="checkbox" name="brandFilter[]" value="{{ $eachsupplier->id }}" @if(in_array($eachsupplier->id,$checked)) checked @endif >
                                                    <span class="text-small" style="margin-left: 10px;">{{ $eachsupplier->name }}</span>
                                                    <span class="checkmark"></span>
                                                </label>
                                            </li>
                                            @endif

                                            @endforeach
                                        </ul>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!-- Filter by Supplier end -->
                    </div>
                    <!-- side-bar colleps block end here -->
                </div>
                <div class="collection-content col">
                    <div class="page-main-content">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="collection-product-wrapper">
                                    <div class="row mt-20">
                                        @foreach ($vendors as $vendor)
                                            {{-- Count the products for the specific vendor --}}
                                            @php
                                                $productsCount = DB::table('products')
                                                    ->where('vendor_id', $vendor->id)
                                                    ->count();
                                            @endphp
                                            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12" style="margin-bottom: 20px;">
                                                <div class="card-vendor" style="border: 1px solid #ccc; border-radius: 5px; padding: 10px;">
                                                    <div class="card-top-vendor">
                                                        @if (!empty($vendor->logo))
                                                            <div class="card-top-vendor-left">
                                                                <a href="{{ route('vendor.details', encrypt($vendor->id)) }}">
                                                                    <img src="{{ asset('images/logo/' . $vendor->logo) }}" style="height: 40px;" alt="Ecom">
                                                                </a>
                                                            </div>
                                                        @else
                                                            <div class="card-top-vendor-left">
                                                                <a href="{{ route('vendor.details', encrypt($vendor->id)) }}">
                                                                    <img src="{{ asset('front/assets/imgs/No_Image_profile.jpg') }}" style="height: 40px;" alt="Ecom">
                                                                </a>
                                                            </div>
                                                        @endif
                                                        <div class="card-top-vendor-right">
                                                            @if ($vendor->verified_vendor == 1)
                                                                <img src="{{ asset('images/verified.png') }}" style="width: 80px;">
                                                            @elseif ($vendor->platinum_vendor == 1)
                                                                <img src="{{ asset('images/platinum.png') }}" style="width: 80px;">
                                                            @else
                                                                <span class="big-deal mb-5" style="width: 80px; padding: 4px; padding-left: 26px;">@lang('public.seller')</span>
                                                            @endif
                                                            <a class="btn btn-gray" href="{{ route('vendor.details', encrypt($vendor->id)) }}">{{ $productsCount }} @lang('public.products')</a>
                                                            <p class="font-xs color-gray-500 mt-10">@lang('public.member_since') {{ $vendor->member_since }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="card-bottom-vendor">
                                                        <p class="font-sm color-gray-500 location mb-10"><i class="fas fa-map-marker-alt"></i> {{ $vendor->address .' '.$vendor->city}}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="product-pagination">
                                        <div class="theme-paggination-block">
                                            <div class="row">
                                                <div class="col-xl-6 col-md-6 col-sm-12">
                                                    <nav aria-label="Page navigation">
                                                        <ul class="pagination">
                                                            <!-- Previous Page Link -->
                                                            @if ($vendors->previousPageUrl())
                                                                <li class="page-item"><a class="page-link" href="{{ $vendors->previousPageUrl() }}" aria-label="Previous">&laquo;</a></li>
                                                            @else
                                                                <li class="page-item disabled"><a class="page-link" aria-hidden="true">&laquo;</a></li>
                                                            @endif

                                                            <!-- Pagination Elements -->
                                                            @for ($i = 1; $i <= $vendors->lastPage(); $i++)
                                                                <li class="page-item {{ $vendors->currentPage() === $i ? 'active' : '' }}"><a class="page-link" href="{{ $vendors->url($i) }}">{{ $i }}</a></li>
                                                            @endfor

                                                            <!-- Next Page Link -->
                                                            @if ($vendors->nextPageUrl())
                                                                <li class="page-item"><a class="page-link" href="{{ $vendors->nextPageUrl() }}" aria-label="Next">&raquo;</a></li>
                                                            @else
                                                                <li class="page-item disabled"><a class="page-link" aria-hidden="true">&raquo;</a></li>
                                                            @endif
                                                        </ul>
                                                    </nav>
                                                </div>
                                                <div class="col-xl-6 col-md-6 col-sm-12">
                                                    <div class="product-search-count-bottom">
                                                        <h5>@lang('public.showing_products') {{ $vendors->firstItem() }}-{{ $vendors->lastItem() }} @lang('public.of') {{ $vendors->total() }} @lang('public.results')</h5>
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
        </div>
    </div>
</section>
<!-- section End -->
@endsection
