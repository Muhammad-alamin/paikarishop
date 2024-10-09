@extends('front.layouts.master')
@section('content')

<!-- breadcrumb start -->
<div class="breadcrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <div class="page-title">
                    <h2>@lang('public.shop')</h2>
                </div>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">@lang('public.home')</a></li>
                        <li class="breadcrumb-item active" aria-current="page">@lang('public.shop')</li>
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
                        <div class="collection-mobile-back"><span class="filter-back"><i class="fa fa-angle-left"
                                    aria-hidden="true"></i> @lang('public.back')</span></div>
                        <div class="collection-collapse-block open">
                            <h3 class="collapse-block-title">@lang('public.category')</h3>
                            <br>
                            <div class="collection-collapse-block-content">
                                <ul class="list-nav-arrow">
                                    @php $limit = 8; @endphp
                                    @foreach($categories->take($limit) as $category)
                                        <li style="padding: 10px;">
                                            @if (app()->getLocale() == 'arab')
                                                <a href="javascript:void(0);" class="category-link" data-category-id="{{ $category->id }}" style="font-size: medium; color: grey;">
                                                    {{ $category->category_name_arabic }}
                                                </a>
                                            @else
                                                <a href="javascript:void(0);" class="category-link" data-category-id="{{ $category->id }}" style="font-size: medium; color: grey;">
                                                    {{ $category->category_name }}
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
                                                        <a href="javascript:void(0);" class="category-link" data-category-id="{{ $category->id }}" style="font-size: medium; color: grey;">
                                                            {{ $category->category_name_arabic }}
                                                        </a>
                                                    @else
                                                        <a href="javascript:void(0);" class="category-link" data-category-id="{{ $category->id }}" style="font-size: medium; color: grey;">
                                                            {{ $category->category_name }}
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
                        <!-- price filter start here -->
                        <div class="collection-collapse-block open">
                            <h3 class="collapse-block-title">@lang('public.price_range')</h3>
                            <br>
                            <div class="collection-collapse-block-content">
                                <div class="box-slider-range">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <form class="price-range" action="{{ route('front.shop') }}" method="GET">
                                                <!-- Hidden input for category filter -->
                                                <input type="hidden" name="category_id" value="{{ request()->input('category_id') }}">
                                                <!-- Hidden inputs for retaining previous filter values -->
                                                <!-- Add more hidden inputs for other filters as needed -->

                                                <div class="input-group flex">
                                                    <input type="text" name="min_price" class="form-control min_price" placeholder="@lang('public.min')" value="{{ request()->input('min_price') }}">
                                                    <input type="text" name="max_price" class="form-control max_price" placeholder="@lang('public.max')" value="{{ request()->input('max_price') }}">
                                                    {{-- <button type="submit" class="btn btn-primary btn-rounded">@lang('public.go')</button> --}}
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- company filter start here -->
                        <div class="collection-collapse-block border-0 open">
                            <h3 class="collapse-block-title">@lang('public.filter_by_company')</h3>
                            <br>
                            <div class="collection-collapse-block-content">
                                <div class="collection-brand-filter">
                                    <form action="{{ route('front.shop') }}" method="GET" enctype="multipart/form-data" class="brand-filter">
                                        <div class="widget widget-collapsible">
                                            {{-- <div class="widget-body">
                                                <span>@lang('public.filter'): </span>
                                                <button type="button" class="btn btn-sm btn-primary" style="margin-left: 70px">@lang('public.filter')</button>
                                            </div> --}}
                                            <br>
                                            <ul class="list-checkbox">
                                                @foreach($brand as $eachbrand)
                                                    @php
                                                        $checked = [];
                                                        if (isset($_GET['brandFilter'])) {
                                                            $checked = $_GET['brandFilter'];
                                                        }
                                                    @endphp
                                                    <li style="margin-bottom: 5px;">
                                                        <label class="cb-container" style="color: grey;">
                                                            <input type="checkbox" name="brandFilter[]" value="{{ $eachbrand->id }}" @if(in_array($eachbrand->id,$checked)) checked @endif>
                                                            <span class="text-small" style="margin-left: 5px;">{{ $eachbrand->name }}</span><span class="checkmark"></span>
                                                        </label>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- Country filter start here -->
                        <?php
                        $countries = DB::table('products')->distinct()->pluck('product_country');
                        ?>
                        <div class="collection-collapse-block border-0 open">
                            <h3 class="collapse-block-title">@lang('public.filter_by_country')</h3>
                            <br>
                            <div class="collection-collapse-block-content">
                                <div class="collection-brand-filter" style="max-height: 200px; overflow-y: auto;">
                                    <form action="{{ route('front.shop') }}" method="GET" enctype="multipart/form-data">
                                        <div class="widget widget-collapsible">
                                            <br>
                                            <ul class="list-checkbox">
                                                @foreach($countries as $country)
                                                <li style="margin-bottom: 5px; display: block;">
                                                    <label class="cb-container" style="color: grey;">
                                                        <input type="checkbox" name="countryFilter[]" value="{{ $country }}" @if(in_array($country, $checked)) checked @endif >
                                                        <span class="text-small" style="margin-left: 5px;">{{ $country }}</span><span class="checkmark"></span>
                                                    </label>
                                                </li>
                                                @endforeach
                                            </ul>
                                            {{-- <button type="submit" class="btn btn-sm btn-primary">@lang('public.filter')</button> --}}
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- Country filter end here -->

                    </div>
                    <!-- silde-bar colleps block end here -->

                    <!-- side-bar banner start here -->
                    <div class="collection-sidebar-banner">
                        <a href="#"><img src="../assets/images/side-banner.png" class="img-fluid blur-up lazyload"
                                alt=""></a>
                    </div>
                    <!-- side-bar banner end here -->
                </div>
                <div class="collection-content col">
                    <div class="page-main-content">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="collection-product-wrapper">
                                    <div class="product-top-filter">
                                        <div class="row">
                                            <div class="col-xl-12">
                                                <div class="filter-main-btn"><span
                                                        class="filter-btn btn btn-theme"><i class="fa fa-filter"
                                                            aria-hidden="true"></i> @lang('public.filter')</span></div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="product-filter-content">
                                                    <div class="search-count">
                                                        <h5>@lang('public.showing_products', ['start' => $products->firstItem(), 'end' => $products->lastItem(), 'total' => $products->total()])</h5>
                                                    </div>
                                                    <div class="collection-view">
                                                        <ul>
                                                            <li><i class="fa fa-th grid-layout-view"></i></li>
                                                            <li><i class="fa fa-list-ul list-layout-view"></i></li>
                                                        </ul>
                                                    </div>
                                                    <div class="collection-grid-view">
                                                        {{-- <ul>
                                                            <li><img src="../assets/images/icon/2.png" alt=""
                                                                    class="product-2-layout-view"></li>
                                                            <li><img src="../assets/images/icon/3.png" alt=""
                                                                    class="product-3-layout-view"></li>
                                                            <li><img src="../assets/images/icon/4.png" alt=""
                                                                    class="product-4-layout-view"></li>
                                                            <li><img src="../assets/images/icon/6.png" alt=""
                                                                    class="product-6-layout-view"></li>
                                                        </ul> --}}
                                                    </div>
                                                    <div class="product-page-filter">
                                                        <div class="d-inline-block">
                                                            <div class="dropdown dropdown-sort border-1-right">
                                                                <button class="btn dropdown-toggle font-sm color-gray-900 font-medium" id="dropdownSort" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="margin-top: 10px;">@lang('public.sorting_items')</button>
                                                                <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="dropdownSort" style="margin: 0px;">
                                                                    <a class="dropdown-item @if(!isset($_GET['sort']) || $_GET['sort'] == 'popularity') active @endif" href="{{ route('front.shop', ['sort' => 'popularity']) }}">@lang('public.popular_products')</a>
                                                                    <a class="dropdown-item @if(isset($_GET['sort']) && $_GET['sort'] == 'latest') active @endif" href="{{ route('front.shop', ['sort' => 'latest']) }}">@lang('public.latest_products')</a>
                                                                    <a class="dropdown-item @if(isset($_GET['sort']) && $_GET['sort'] == 'price_asc') active @endif" href="{{ route('front.shop', ['sort' => 'price_asc']) }}">@lang('public.sort_by_price_low_to_high')</a>
                                                                    <a class="dropdown-item @if(isset($_GET['sort']) && $_GET['sort'] == 'price_desc') active @endif" href="{{ route('front.shop', ['sort' => 'price_desc']) }}">@lang('public.sort_by_price_high_to_low')</a>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="product-wrapper-grid" id="product-list">
                                        @include('front.product-list')
                                    </div>
                                    <div class="product-pagination">
                                        <div class="theme-paggination-block">
                                            <div class="row">
                                                <div class="col-xl-6 col-md-6 col-sm-12">
                                                    <nav aria-label="Page navigation">
                                                        <ul class="pagination">
                                                            <!-- Previous Page Link -->
                                                            @if ($products->previousPageUrl())
                                                                <li class="page-item"><a class="page-link" href="{{ $products->previousPageUrl() }}" aria-label="@lang('public.previous')">&laquo;</a></li>
                                                            @else
                                                                <li class="page-item disabled"><a class="page-link" aria-hidden="true">&laquo;</a></li>
                                                            @endif

                                                            <!-- Pagination Elements -->
                                                            @for ($i = 1; $i <= $products->lastPage(); $i++)
                                                                <li class="page-item {{ $products->currentPage() === $i ? 'active' : '' }}"><a class="page-link" href="{{ $products->url($i) }}">{{ $i }}</a></li>
                                                            @endfor

                                                            <!-- Next Page Link -->
                                                            @if ($products->nextPageUrl())
                                                                <li class="page-item"><a class="page-link" href="{{ $products->nextPageUrl() }}" aria-label="@lang('public.next')">&raquo;</a></li>
                                                            @else
                                                                <li class="page-item disabled"><a class="page-link" aria-hidden="true">&raquo;</a></li>
                                                            @endif
                                                        </ul>
                                                    </nav>
                                                </div>
                                                <div class="col-xl-6 col-md-6 col-sm-12">
                                                    <div class="product-search-count-bottom">
                                                        <h5>@lang('public.showing_products', ['start' => $products->firstItem(), 'end' => $products->lastItem(), 'total' => $products->total()])</h5>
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


    @if(isset($category_banner->category_banner_image))
        @if ($category_banner->category_banner_status == 'on')
        <section class="p-0">
            <div class="slider-animate home-slider">
                <div>
                    <div class="home">
                        <img src="{{ asset($category_banner->category_banner_image) }}" alt="" class="bg-img blur-up lazyload">
                        <div class="container">
                            <div class="row">
                                <div class="col">
                                    <div class="slider-contain product-detail">
                                        <div>
                                            <h1 class="animated font-cormorant" data-animation-in="fadeInUp" data-delay-in="0.3">{{ $category_banner->category_banner_title }}</h1>
                                            <p class="animated d-lg-block d-none" data-delay-in="0.4" data-animation-in="fadeInUp">
                                                {{ $category_banner->category_banner_description }}
                                            </p>
                                            <a href="{{ $category_banner->category_banner_link }}" class="btn btn-solid animated" data-animation-in="fadeInUp" data-delay-in="0.5">shop now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif
    @elseif(isset($subCategory->sub_cat_banner_image))
        @if ($subCategory->sub_cat_banner_status == 'on')
        <section class="p-0">
            <div class="slider-animate home-slider">
                <div>
                    <div class="home">
                        <img src="{{ asset($subCategory->sub_cat_banner_image) }}" alt="" class="bg-img blur-up lazyload">
                        <div class="container">
                            <div class="row">
                                <div class="col">
                                    <div class="slider-contain product-detail">
                                        <div>
                                            <h1 class="animated font-cormorant" data-animation-in="fadeInUp" data-delay-in="0.3">{{ $subCategory->sub_cat_banner_title }}</h1>
                                            <p class="animated d-lg-block d-none" data-delay-in="0.4" data-animation-in="fadeInUp">
                                                {{ $subCategory->sub_cat_banner_description }}
                                            </p>
                                            <a href=" {{ $subCategory->sub_cat_banner_link }}" class="btn btn-solid animated" data-animation-in="fadeInUp" data-delay-in="0.5">shop now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif
    @endif

@endsection
