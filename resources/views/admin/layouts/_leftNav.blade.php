<div class="nk-sidebar" data-content="sidebarMenu">
    <div class="nk-sidebar-main is-light">
        <div class="nk-sidebar-inner" data-simplebar>
            <div class="nk-menu-content menu-active" data-content="navDashboards">
                {{-- <img class="text-center" src="{{asset('assets/admin_logo.png')}}" style="width: 180px"> --}}
                <br>
                <br>
                <ul class="nk-menu">
                    <li class="nk-menu-item">
                        <a href="{{route('admin.dashboard')}}" class="nk-menu-link @if(request()->routeIs('admin.dashboard'))  active @endif">
                            <span class="nk-menu-icon"><em class="icon ni ni-dashboard-fill"></em></span>
                            <span class="nk-menu-text">Dashboard</span>
                        </a>
                    </li><!-- .nk-menu-item -->
                    <li class="nk-menu-item has-sub">
                        <a href="javascript:void(0)" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="ni ni-menu-squared"></em></span>
                            <span class="nk-menu-text">Category</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{route('admin.category.create')}}" class="nk-menu-link @if(request()->routeIs('admin.category.create'))  active @endif">
                                    <span class="nk-menu-text">Category Create</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{route('admin.category.index')}}" class="nk-menu-link @if(request()->routeIs('admin.category.index'))  active @endif">
                                    <span class="nk-menu-text">Category List</span>
                                </a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item -->

                    <li class="nk-menu-item has-sub">
                        <a href="javascript:void(0)" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="ni ni-menu-squared"></em></span>
                            <span class="nk-menu-text">Sub Category</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{route('admin.parent-sub-category')}}" class="nk-menu-link @if(request()->routeIs('admin.parent-sub-category'))  active @endif">
                                    <span class="nk-menu-text">Sub Category Create</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{route('admin.parent-sub-category.list')}}" class="nk-menu-link @if(request()->routeIs('admin.parent-sub-category.list'))  active @endif">
                                    <span class="nk-menu-text">Sub Category List</span>
                                </a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item -->

                    {{-- <li class="nk-menu-item has-sub">
                        <a href="javascript:void(0)" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="ni ni-menu-squared"></em></span>
                            <span class="nk-menu-text">Child Sub Category</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{route('admin.child-sub-category')}}" class="nk-menu-link @if(request()->routeIs('admin.child-sub-category'))  active @endif">
                                    <span class="nk-menu-text">Child Parent Sub Category Create</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{route('admin.child-sub-category.list')}}" class="nk-menu-link @if(request()->routeIs('admin.child-sub-category.list'))  active @endif">
                                    <span class="nk-menu-text">Child Parent Sub Category List</span>
                                </a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item --> --}}

                    <li class="nk-menu-item has-sub">
                        <a href="javascript:void(0)" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="ni ni-view-x7"></em></span>
                            <span class="nk-menu-text">Slider</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{route('admin.slider.create')}}" class="nk-menu-link @if(request()->routeIs('admin.slider.create'))  active @endif"><span class="nk-menu-text">Slider Create</span></a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{route('admin.slider.index')}}" class="nk-menu-link @if(request()->routeIs('admin.slider.index'))  active @endif"><span class="nk-menu-text">Slider List</span></a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item -->
                    {{-- <li class="nk-menu-item has-sub">
                        <a href="javascript:void(0)" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-package-fill"></em></span>
                            <span class="nk-menu-text">Product</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{route('admin.products.create')}}" class="nk-menu-link @if(request()->routeIs('admin.products.create'))  active @endif"><span class="nk-menu-text">Product Create</span></a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{route('admin.products.index')}}" class="nk-menu-link @if(request()->routeIs('admin.products.index'))  active @endif"><span class="nk-menu-text">Product List</span></a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item --> --}}
                    <li class="nk-menu-item has-sub">
                        <a href="javascript:void(0)" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-users-fill"></em></span>
                            <span class="nk-menu-text">User Management</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{route('admin.customerList')}}" class="nk-menu-link "><span class="nk-menu-text">Manage pharmacist</span></a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{route('admin.sellerList')}}" class="nk-menu-link"><span class="nk-menu-text ">Manage Vendor</span></a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item -->
                    <li class="nk-menu-item has-sub">
                        <a href="javascript:void(0)" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="ni ni-money"></em></span>
                            <span class="nk-menu-text">Vendor Commission</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{route('admin.brandCommission.create')}}" class="nk-menu-link @if(request()->routeIs('admin.brandCommission.create'))  active @endif"><span class="nk-menu-text">Set Commission</span></a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{route('admin.brandCommission.index')}}" class="nk-menu-link @if(request()->routeIs('admin.brandCommission.index'))  active @endif"><span class="nk-menu-text">Commission List</span></a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item -->

                    <li class="nk-menu-item">
                        <a href="{{route('admin.Account-info.verification.index')}}" class="nk-menu-link @if(request()->routeIs('admin.Account-info.verification.index'))  active @endif">
                            <span class="nk-menu-icon"><em class="icon ni ni-bag-fill"></em></span>
                            <span class="nk-menu-text">Verification Center</span>
                        </a>
                    </li>
                    <li class="nk-menu-item">
                        <a href="{{route('order.index')}}" class="nk-menu-link @if(request()->routeIs('order.index'))  active @endif">
                            <span class="nk-menu-icon"><em class="icon ni ni-bag-fill"></em></span>
                            <span class="nk-menu-text">Orders</span>
                        </a>
                    </li>

                    <li class="nk-menu-item has-sub">
                        <a href="javascript:void(0)" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="ni ni-menu-squared"></em></span>
                            <span class="nk-menu-text">Parent Footer</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{route('admin.parent_footer.create')}}" class="nk-menu-link @if(request()->routeIs('admin.parent_footer.create'))  active @endif">
                                    <span class="nk-menu-text">Parent Footer Create</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{route('admin.parent_footer.index')}}" class="nk-menu-link @if(request()->routeIs('admin.parent_footer.index'))  active @endif">
                                    <span class="nk-menu-text">Parent Footer List</span>
                                </a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item -->
                    <li class="nk-menu-item has-sub">
                        <a href="javascript:void(0)" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="ni ni-menu-squared"></em></span>
                            <span class="nk-menu-text">Child Footer</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{route('admin.child_footer.create')}}" class="nk-menu-link @if(request()->routeIs('admin.child_footer.create'))  active @endif">
                                    <span class="nk-menu-text">Child Footer Create</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{route('admin.child_footer.index')}}" class="nk-menu-link @if(request()->routeIs('admin.child_footer.index'))  active @endif">
                                    <span class="nk-menu-text">Child Footer List</span>
                                </a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item -->
                    <li class="nk-menu-item has-sub">
                        <a href="javascript:void(0)" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="ni ni-menu-squared"></em></span>
                            <span class="nk-menu-text">Footer Content</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{route('admin.footer_content.create')}}" class="nk-menu-link @if(request()->routeIs('admin.footer_content.create'))  active @endif">
                                    <span class="nk-menu-text">Footer Content Create</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{route('admin.footer_content.index')}}" class="nk-menu-link @if(request()->routeIs('admin.footer_content.index'))  active @endif">
                                    <span class="nk-menu-text">Footer Content List</span>
                                </a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item -->
                    <li class="nk-menu-item has-sub">
                        <a href="javascript:void(0)" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="ni ni-menu-squared"></em></span>
                            <span class="nk-menu-text">Header Content</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{route('admin.header_content.create')}}" class="nk-menu-link @if(request()->routeIs('admin.header_content.create'))  active @endif">
                                    <span class="nk-menu-text">Header Content Create</span>
                                </a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item -->
                    <li class="nk-menu-item has-sub">
                        <a href="javascript:void(0)" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="ni ni-menu-squared"></em></span>
                            <span class="nk-menu-text">SEO</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{route('admin.mainPage_seo.create')}}" class="nk-menu-link @if(request()->routeIs('admin.mainPage_seo.create'))  active @endif">
                                    <span class="nk-menu-text">Main Page Seo</span>
                                </a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item -->
                    <li class="nk-menu-item has-sub">
                        <a href="javascript:void(0)" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-wallet"></em></span>
                            <span class="nk-menu-text">Withdraw</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{route('withdraw.index')}}" class="nk-menu-link @if(request()->routeIs('withdraw.index'))  active @endif"><span class="nk-menu-text">Approved Withdraw</span></a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item -->
                    <li class="nk-menu-item">
                        <a href="{{route('admin.conversation')}}" class="nk-menu-link @if(request()->routeIs('admin.conversation'))  active @endif">
                            <span class="nk-menu-icon"><em class="icon ni ni-setting"></em></span>
                            <span class="nk-menu-text">Conversation</span>
                        </a>
                    </li><!-- .nk-menu-item -->
                    <li class="nk-menu-item">
                        <a href="{{route('admin.customerMessage')}}" class="nk-menu-link @if(request()->routeIs('admin.customerMessage'))  active @endif">
                            <span class="nk-menu-icon"><em class="icon ni ni-setting"></em></span>
                            <span class="nk-menu-text">Customer Message</span>
                        </a>
                    </li>
                    <li class="nk-menu-item has-sub">
                        <a href="javascript:void(0)" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="ni ni-view-x7"></em></span>
                            <span class="nk-menu-text">Trade assurance Category</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{route('admin.trade.category.create')}}" class="nk-menu-link @if(request()->routeIs('admin.trade.category.create'))  active @endif"><span class="nk-menu-text">Category Create</span></a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{route('admin.trade.category.index')}}" class="nk-menu-link @if(request()->routeIs('admin.trade.category.index'))  active @endif"><span class="nk-menu-text">Category List</span></a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item -->

                    <li class="nk-menu-item has-sub">
                        <a href="javascript:void(0)" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="ni ni-menu-squared"></em></span>
                            <span class="nk-menu-text">Trade assurance Content</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{route('admin.trade_assurance_content.create')}}" class="nk-menu-link @if(request()->routeIs('admin.trade_assurance_content.create'))  active @endif">
                                    <span class="nk-menu-text">Trade assurance Content Create</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{route('admin.trade_assurance_content.index')}}" class="nk-menu-link @if(request()->routeIs('admin.trade_assurance_content.index'))  active @endif">
                                    <span class="nk-menu-text">Trade assurance Content List</span>
                                </a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item -->
                </ul><!-- .nk-menu -->
            </div>
        </div>
    </div>
</div>
