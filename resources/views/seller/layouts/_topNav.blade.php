<div class="nk-wrap "> main header @s --> <div class="nk-header nk-header-fixed is-light">
    <div class="container-fluid">
        <div class="nk-header-wrap">
            <div class="nk-menu-trigger d-xl-none ml-n1">
                <a href="#" class="nk-nav-toggle nk-quick-nav-icon" data-target="sidebarMenu"><em class="icon ni ni-menu"></em></a>
            </div>
            <div class="nk-header-brand d-xl-none">
                <a href="javascript:void(0)" class="logo-link">
                    <img class="logo-light logo-img" src="{{asset('assets/vendor_logo.png')}}" srcset="{{asset('assets/vendor_logo.png')}} 2x" alt="@lang('public.logo')">
                    <img class="logo-dark logo-img" src="{{asset('assets/vendor_logo.png')}}" srcset="{{asset('assets/vendor_logo.png')}} 2x" alt="@lang('public.logo')">
                </a>
            </div><!-- .nk-header-brand -->
            <div class="nk-header-tools">
                <ul class="nk-quick-nav">
                    <form method="post" action="{{route('vendor.cacheClear')}}">
                        @csrf
                        <div class="nk-header-search ms-3 ms-xl-0 d-mb-flex hide-mb-xs">
                            <button type="submit" class="btn btn-outline-info">@lang('public.clear_cache')</button>
                        </div><!-- .nk-header-news -->
                    </form>
                    <li class="dropdown language-dropdown d-none d-sm-block me-n1">
                        <a class="dropdown-toggle nk-quick-nav-icon show" onclick="toggleLanguageDropdown()" aria-expanded="false">
                            <div class="quick-icon border border-light">
                                @if(app()->getLocale() == 'en')
                                <img class="icon" src="{{ asset('assets/english.png') }}" alt="">
                                @else
                                <img class="icon" src="{{ asset('assets/uae.png') }}" alt="">
                                @endif
                            </div>
                        </a>
                        <div id="languageDropdown" class="dropdown-menu dropdown-menu-end dropdown-menu-s1" style="display: none;">
                            <ul class="language-list">
                                <li>
                                    <a href="{{ route('set.language', ['lang' => 'en']) }}" class="dropdown-item language-item">
                                        <img src="{{ asset('assets/english.png') }}" alt="" class="language-flag">
                                        <span class="language-name">@lang('public.english')</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('set.language', ['lang' => 'arab']) }}" class="dropdown-item language-item">
                                        <img src="{{ asset('assets/uae.png') }}" alt="" class="language-flag">
                                        <span class="language-name">@lang('public.arabic')</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="">
                        <a href="{{route('home')}}" class=" nk-quick-nav-icon" >
                            <div class="icon-status icon-status-na"><em class="icon ni ni-globe"></em></div>
                        </a>
                    </li>
                    <li class="dropdown user-dropdown">
                        <a href="#" class="dropdown-toggle mr-n1" data-toggle="dropdown">
                            <div class="user-toggle">
                                <div class="user-avatar sm">
                                    <img src="{{asset('images/logo/'.auth()->user()->logo)}}">
                                </div>
                                <div class="user-info d-none d-xl-block">
                                    @lang('public.user_role')
                                    <div class="user-name dropdown-indicator">{{ Auth::user()->name }}</div>
                                </div>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
                            <div class="dropdown-inner user-card-wrap bg-lighter d-none d-md-block">
                                <div class="user-card">
                                    <div class="user-avatar">
                                        <img src="{{asset('images/logo/'.auth()->user()->logo)}}">
                                    </div>
                                    <div class="user-info">
                                        <span class="lead-text">{{ Auth::user()->name }}</span>
                                        <span class="sub-text">{{ Auth::user()->email }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="dropdown-inner">
                                <ul class="link-list">
                                    {{-- <li><a href="{{route('seller.view.profile')}}"><em class="icon ni ni-user-alt"></em><span>@lang('public.view_profile')</span></a></li> --}}
                                    <li><a class="dark-switch" href="#"><em class="icon ni ni-moon"></em><span>@lang('public.dark_mode')</span></a></li>
                                </ul>
                            </div>
                            <div class="dropdown-inner">
                                <ul class="link-list">
                                    <li>
                                        <a class="" href="{{ route('logout') }}"
                                           onclick="event.preventDefault();
                                                 document.getElementById('logout-form').submit();">
                                            <em class="icon ni ni-signout"></em><span>@lang('public.sign_out')</span>
                                        </a>

                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                            @csrf
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div><!-- .nk-header-wrap -->
    </div><!-- .container-fliud -->

    </div>
    <!-- main header @e -->

    <script>
        function toggleLanguageDropdown() {
            var dropdown = document.getElementById("languageDropdown");
            if (dropdown.style.display === "none") {
                dropdown.style.display = "block";
            } else {
                dropdown.style.display = "none";
            }
        }
    </script>
