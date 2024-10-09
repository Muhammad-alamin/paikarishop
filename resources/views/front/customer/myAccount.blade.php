@extends('front.layouts.master')
@section('content')

@include('front.accountBreadCum')


<!--  dashboard section start -->
<section class="dashboard-section section-b-space user-dashboard-section">
    <div class="container">
        <div class="row">
            @include('front.accountNav')
            <div class="col-lg-9">
                <div class="faq-content tab-content" id="top-tabContent">
                    <div class="tab-pane fade show active" id="info">
                        <div class="counter-section">
                            <div class="welcome-msg">
                                <h4>@lang('public.hello', ['name' => auth()->user()->name]) !</h4>
                                <p>@lang('public.account_dashboard_description')</p>
                            </div>
                            <?php
                                $countOrder = DB::table('orders')->where('customer_id',auth()->user()->id)->where('status','Paid')->count();
                                $countOrderRequest = DB::table('order_requests')->where('customer_id',auth()->user()->id)->where('status','Send')->count();
                                $wishList = DB::table('wishlists')->where('user_id',auth()->user()->id)->count();
                            ?>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="counter-box">
                                        <img src="{{ asset('front/assets/images/icon/dashboard/sale.png') }}" class="img-fluid">
                                        <div>
                                            <h3>{{ $countOrder }}</h3>
                                            <h5>@lang('public.total_order')</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="counter-box">
                                        <img src="{{ asset('front/assets/images/icon/dashboard/homework.png') }}" class="img-fluid">
                                        <div>
                                            <h3>{{ $countOrderRequest }}</h3>
                                            <h5>@lang('public.pending_orders')</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="counter-box">
                                        <img src="{{ asset('front/assets/images/icon/dashboard/order.png') }}" class="img-fluid">
                                        <div>
                                            <h3>{{ $wishList }}</h3>
                                            <h5>@lang('public.wishlist')</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box-account box-info">
                                <div class="box-head">
                                    <h4>@lang('public.account_information')</h4>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="box">
                                            <div class="box-content">
                                                <form action="{{ route('front.account.update', encrypt($userId->id)) }}" method="POST">
                                                    @csrf
                                                    <div class="form-group">
                                                        <label for="username">@lang('public.username')</label>
                                                        <input type="text" class="form-control" id="username" name="username" value="{{ $userId->name }}" placeholder="@lang('public.username')">
                                                        @error('username')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="email">@lang('public.email')</label>
                                                        <input type="email" class="form-control" id="email" name="email" value="{{ $userId->email }}" placeholder="@lang('public.email')">
                                                        @error('email')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="mobile">@lang('public.mobile')</label>
                                                        <input type="text" class="form-control" id="mobile" name="mobile" value="{{ $userId->mobile }}" placeholder="@lang('public.mobile')">
                                                        @error('mobile')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="cur_password">@lang('public.current_password')</label>
                                                        <input type="password" class="form-control" id="cur_password" name="cur_password" placeholder="@lang('public.current_password')">
                                                        @error('cur_password')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="new_password">@lang('public.new_password')</label>
                                                        <input type="password" class="form-control" id="new_password" name="new_password" placeholder="@lang('public.new_password')">
                                                        @error('new_password')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="conf_password">@lang('public.confirm_password')</label>
                                                        <input type="password" class="form-control" id="conf_password" name="conf_password" placeholder="@lang('public.confirm_password')">
                                                        @error('conf_password')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <button type="submit" class="btn btn-primary">@lang('public.update_account')</button>
                                                </form>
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
<!--  dashboard section end -->


@endsection


