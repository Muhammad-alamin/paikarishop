<!DOCTYPE html>
<html lang="en">

@include('front.layouts._head')

<body class="theme-color-27  @if(app()->getLocale() == 'arab') rtl @endif">

    {{-- <!-- loader start -->
    <div class="loader_skeleton">
        <header class="header-style-5 color-style style-classic">
            <div class="top-header top-header-theme">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="header-contact">
                                <ul>
                                    <li>Welcome to Our store Multikart</li>
                                    <li><i class="fa fa-phone" aria-hidden="true"></i>Call Us: 123 - 456 - 7890</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-6 text-end">
                            <ul class="header-dropdown">
                                <li class="mobile-wishlist"><a href="#"><i class="fa fa-heart"
                                            aria-hidden="true"></i></a>
                                </li>
                                <li class="onhover-dropdown mobile-account"> <i class="fa fa-user"
                                        aria-hidden="true"></i>
                                    My Account
                                    <ul class="onhover-show-div">
                                        <li><a href="login.html">Login</a></li>
                                        <li><a href="register.html">register</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="main-menu">
                            <div class="menu-left">
                                <div class="navbar d-block d-xl-none">
                                    <a href="javascript:void(0)">
                                        <div class="bar-style" id="toggle-sidebar-res"><i class="fa fa-bars sidebar-bar"
                                                aria-hidden="true"></i>
                                        </div>
                                    </a>
                                </div>
                                <div class="brand-logo">
                                    <a href="index.html"><img src="../assets/images/icon/logo/f11.png"
                                            class="img-fluid blur-up lazyload" alt=""></a>
                                </div>
                            </div>
                            <div>
                                <form class="form_search" role="form">
                                    <input id="query search-autocomplete" type="search"
                                        placeholder="Search any Device or Gadgets..."
                                        class="nav-search nav-search-field" aria-expanded="true">
                                    <button type="submit" name="nav-submit-button" class="btn-search">
                                        <i class="ti-search"></i>
                                    </button>
                                </form>
                            </div>
                            <div class="menu-right pull-right">
                                <nav class="text-start">
                                    <div class="toggle-nav"><i class="fa fa-bars sidebar-bar"></i></div>
                                </nav>
                                <div>
                                    <div class="icon-nav d-none d-sm-block">
                                        <ul>
                                            <li class="onhover-div mobile-search d-xl-none d-inline-block">
                                                <div><img src="../assets/images/icon/search.png" onclick="openSearch()"
                                                        class="img-fluid blur-up lazyload" alt=""> <i class="ti-search"
                                                        onclick="openSearch()"></i></div>
                                            </li>
                                            <li class="onhover-div d-sm-inline-block d-none">
                                                <a href="compare.html"><img src="../assets/images/icon/rotate.png"
                                                        class="img-fluid blur-up lazyload" title="compare" alt=""></a>
                                            </li>
                                            <li class="onhover-div mobile-setting">
                                                <div><img src="../assets/images/icon/setting.png"
                                                        class="img-fluid blur-up lazyload" alt=""> <i
                                                        class="ti-settings"></i></div>
                                            </li>
                                            <li class="onhover-div mobile-cart">
                                                <div><img src="../assets/images/icon/cart.png"
                                                        class="img-fluid blur-up lazyload" alt=""> <i
                                                        class="ti-shopping-cart"></i></div>
                                                <span class="cart_qty_cls">2</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bottom-part">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-3">
                            <div class="category-menu d-none d-xl-block h-100">
                                <div class="toggle-sidebar">
                                    <i class="fa fa-bars sidebar-bar"></i>
                                    <h5 class="mb-0">shop by category</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-9">
                            <div class="main-nav-center">
                                <nav class="text-start">
                                    <!-- Sample menu definition -->
                                    <ul class="sm pixelstrap sm-horizontal">
                                        <li>
                                            <div class="mobile-back text-end">Back<i class="fa fa-angle-right ps-2"
                                                    aria-hidden="true"></i></div>
                                        </li>
                                        <li><a href="index.html">Home</a></li>
                                        <li class="mega"><a href="#">feature <div class="lable-nav">new</div></a></li>
                                        <li><a href="#">shop</a> </li>
                                        <li><a href="#">product</a></li>
                                        <li><a href="#">pages</a></li>
                                        <li><a href="#">blog</a></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <section class="p-0 layout-7">
            <div class="home-slider">
                <div class="home"></div>
            </div>
        </section>
        <section class="banner-padding absolute-banner pb-0 tools-service">
            <div class="container absolute-bg">
                <div class="service p-0 ">
                    <div class="row">
                        <div class="col-lg-3 col-sm-6 service-block">
                            <div class="media">
                                <svg></svg>
                                <div class="media-body">
                                    <h4></h4>
                                    <p></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 service-block">
                            <div class="media">
                                <svg></svg>
                                <div class="media-body">
                                    <h4></h4>
                                    <p></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 service-block">
                            <div class="media">
                                <svg></svg>
                                <div class="media-body">
                                    <h4></h4>
                                    <p></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 service-block">
                            <div class="media">
                                <svg></svg>
                                <div class="media-body">
                                    <h4></h4>
                                    <p></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="section-b-space ratio_square">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="title-basic">
                            <h2 class="title font-fraunces"></h2>
                        </div>
                    </div>
                    <div class="col">
                        <div class="slide-6-product product-m no-arrow">
                            <div class="product-box product-sm">
                                <div class="img-wrapper"></div>
                                <div class="product-detail">
                                    <h4></h4>
                                    <h5></h5>
                                    <h5 class="second"></h5>
                                </div>
                            </div>
                            <div class="product-box product-sm">
                                <div class="img-wrapper"></div>
                                <div class="product-detail">
                                    <h4></h4>
                                    <h5></h5>
                                    <h5 class="second"></h5>
                                </div>
                            </div>
                            <div class="product-box product-sm">
                                <div class="img-wrapper"></div>
                                <div class="product-detail">
                                    <h4></h4>
                                    <h5></h5>
                                    <h5 class="second"></h5>
                                </div>
                            </div>
                            <div class="product-box product-sm">
                                <div class="img-wrapper"></div>
                                <div class="product-detail">
                                    <h4></h4>
                                    <h5></h5>
                                    <h5 class="second"></h5>
                                </div>
                            </div>
                            <div class="product-box product-sm">
                                <div class="img-wrapper"></div>
                                <div class="product-detail">
                                    <h4></h4>
                                    <h5></h5>
                                    <h5 class="second"></h5>
                                </div>
                            </div>
                            <div class="product-box product-sm">
                                <div class="img-wrapper"></div>
                                <div class="product-detail">
                                    <h4></h4>
                                    <h5></h5>
                                    <h5 class="second"></h5>
                                </div>
                            </div>
                            <div class="product-box product-sm">
                                <div class="img-wrapper"></div>
                                <div class="product-detail">
                                    <h4></h4>
                                    <h5></h5>
                                    <h5 class="second"></h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <!-- loader end --> --}}

    <!-- header start -->
    @include('front.layouts._mainNav')
    <!-- header end -->

    @yield('content')


    <!-- footer start -->
    @include('front.layouts._footer')

    <!-- footer end -->

    {!! Toastr::message() !!}
    @include('front.layouts._jsScript')

    <script>
        $(window).on('load', function () {
            setTimeout(function () {
                $('#exampleModal').modal('show');
            }, 2500);
        });

        feather.replace();

        function openSearch() {
            document.getElementById("search-overlay").style.display = "block";
        }

        function closeSearch() {
            document.getElementById("search-overlay").style.display = "none";
        }
    </script>

</body>

</html>
