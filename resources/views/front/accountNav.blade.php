<div class="col-lg-3">
    <div class="dashboard-sidebar">
        <div class="profile-top">
            <div class="profile-detail">
                <h5>{{ auth()->user()->name }}</h5>
                <h6>{{ auth()->user()->email }}</h6>
            </div>
        </div>
        <div class="faq-tab">
            <ul class="nav nav-tabs" id="top-tab" role="tablist">
                <li class="nav-item"><a href="{{ route('front.account.edit', encrypt(auth()->user()->id)) }}" class="nav-link">@lang('public.dashboard')</a></li>
                <li class="nav-item"><a href="{{ route('front.order.request') }}" class="nav-link">@lang('public.order_request')</a></li>
                <li class="nav-item"><a href="{{ route('front.orders') }}" class="nav-link">@lang('public.orders')</a></li>
                <li class="nav-item"><a href="{{ Url('/chatify') }}" target="_blank" class="nav-link">@lang('public.chat_box')</a></li>
                <li class="nav-item"><a href="{{ route('front.rfq') }}" class="nav-link">@lang('public.my_rfq')</a></li>
                <li class="nav-item"><a href="{{ route('wishlist') }}" class="nav-link">@lang('public.wishlist')</a></li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('logout') }}"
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
</div>
