@extends('seller.layouts.master')
@section('content')
<br>
<!-- content @s -->
<div class="nk-content ">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content">
                            <h4 class="nk-block-title page-title">@lang('public.pay_out_info')</h4>
                        </div><!-- .nk-block-head-content -->
                    </div><!-- .nk-block-between -->
                </div><!-- .nk-block-head -->
                @if(Session::has('success'))
                    <div class="alert alert-success alert-block">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <strong>{{ session('success') }}</strong>
                    </div>
                @endif
                @if(Session::has('error'))
                    <div class="alert alert-danger alert-block">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <strong>{{ session('error') }}</strong>
                    </div>
                @endif
                <div class="nk-block">
                    <div class="row">
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card text-white bg-primary">
                                <div class="card-header">@lang('public.total_earnings')</div>
                                <div class="card-inner">
                                    <h5 class="card-title">$ {{ $total_earning }}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card text-white bg-gray">
                                <div class="card-header">@lang('public.available_balance')</div>
                                <div class="card-inner">
                                    @if (isset($total_withdraw))
                                        <h5 class="card-title">$ {{ $total_earning -  $total_withdraw}}</h5>
                                    @else
                                        <h5 class="card-title">$ {{ $total_earning }}</h5>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card text-white bg-danger">
                                <div class="card-header">@lang('public.total_withdrawal')</div>
                                <div class="card-inner">
                                    <h5 class="card-title">$ {{ $total_withdraw }}</h5>
                                </div>
                            </div>
                        </div>
                        @if (isset($account_info))

                        <div class="col-xl-12 col-md-6 mb-4">
                            <div class="card text-white">
                                <div class="card-header bg-dark">@lang('public.account_info')</div>
                                @if (isset($account_info->card_number))
                                    <div class="card-inner">
                                        <div class="nk-block">
                                            <div class="profile-ud-list">
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.card_number')</span>
                                                        <span class="profile-ud-value">{{ $account_info->card_number }}</span>
                                                    </div>
                                                </div>
                                            </div><!-- .profile-ud-list -->
                                        </div><!-- .nk-block -->
                                    </div>
                                @else
                                    <div class="card-inner">
                                        <div class="nk-block">
                                            <div class="profile-ud-list">
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.bank_name')</span>
                                                        <span class="profile-ud-value">{{ $account_info->bank_name }}</span>
                                                    </div>
                                                </div>
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.branch_name')</span>
                                                        <span class="profile-ud-value">{{ $account_info->branch_name }}</span>
                                                    </div>
                                                </div>
                                                <div class="profile-ud-item " >
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.account_number')</span>
                                                        <span class="profile-ud-value">{{ $account_info->account_number }}</span>
                                                    </div>
                                                </div>
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.account_holder_name')</span>
                                                        <span class="profile-ud-value">{{ $account_info->account_holder_name }}</span>
                                                    </div>
                                                </div>

                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.routing_number')</span>
                                                        <span class="profile-ud-value">{{ $account_info->routing_number }}</span>
                                                    </div>
                                                </div>
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">@lang('public.description')</span>
                                                        <span class="profile-ud-value">{{ $account_info->description }}</span>
                                                    </div>
                                                </div>
                                            </div><!-- .profile-ud-list -->
                                        </div><!-- .nk-block -->
                                    </div>
                                @endif
                            </div>
                        </div>
                        @endif

                        @if (isset($account_info))
                        <div class="col-xl-12 col-md-6 mb-4">
                            <div class="card">
                                <div class="card-inner">
                                    <form action="{{route('bank_info.store')}}" method="post" class="gy-3" enctype="multipart/form-data">
                                        @csrf
                                        <div class="card-body">
                                            <div class="form-group">
                                                <div class="ps-form__content">
                                                    <div class="form-group">
                                                        <label class="form-label" for="default-06">@lang('public.payment_method')</label>
                                                            <div class="form-control-wrap ">
                                                                <div class="form-control-select">
                                                                    <select class="form-control" id="default-06" name="payout_payment_method" id="addCampaign">
                                                                        <option value="bank_transfer" selected="selected">@lang('public.bank_transfer')</option>
                                                                        <option value="paypal">@lang('public.card')</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                    </div>
                                                </div>

                                            <div id="payout-payment-bank_transfer" class="payout-payment-wrapper">
                                                <br>
                                                <div class="form-group">
                                                    <label for="bank_info_name">@lang('public.bank_name'):</label>
                                                    <input id="bank_info_name" type="text" class="form-control" name="bank_name" placeholder="@lang('public.bank_name_placeholder')" disabled value="{{old('bank_name', isset($account_info)?$account_info->bank_name:null)}}">
                                                </div>
                                                <div class="form-group">
                                                    <label for="bank_info_code">@lang('public.branch_name'):</label>
                                                    <input id="bank_info_code" type="text" class="form-control" name="branch_name" placeholder="@lang('public.branch_name_placeholder')" disabled value="{{old('branch_name', isset($account_info)?$account_info->branch_name:null)}}">
                                                </div>
                                                <div class="form-group">
                                                    <label for="bank_info_number">@lang('public.account_number'):</label>
                                                    <input id="bank_info_number" type="text" class="form-control" placeholder="@lang('public.account_number_placeholder')" name="account_number" disabled value="{{old('account_number', isset($account_info)?$account_info->account_number:null)}}">
                                                </div>
                                                <div class="form-group">
                                                    <label for="bank_info_full_name">@lang('public.account_holder_name'):</label>
                                                    <input id="bank_info_full_name" type="text" class="form-control" placeholder="@lang('public.account_holder_name_placeholder')" name="account_holder_name" disabled value="{{old('account_holder_name', isset($account_info)?$account_info->account_holder_name:null)}}">
                                                </div>
                                                <div class="form-group">
                                                    <label for="bank_info_upi_id">@lang('public.routing_number'):</label>
                                                    <input id="bank_info_upi_id" type="text" class="form-control" placeholder="@lang('public.routing_number_placeholder')" name="routing_number" disabled value="{{old('routing_number', isset($account_info)?$account_info->routing_number:null)}}">
                                                </div>
                                                <div class="form-group">
                                                    <label for="bank_info_description">@lang('public.description'):</label>
                                                    <textarea id="bank_info_description" type="text" class="form-control" placeholder="@lang('public.description_placeholder')" name="description" disabled rows="4">{{old('description', isset($account_info)?$account_info->description:null)}}</textarea>
                                                </div>
                                            </div>

                                            <div id="payout-payment-paypal" class="payout-payment-wrapper  d-none ">
                                                <br>
                                                <div class="form-group">
                                                    <label for="bank_info_paypal_id">@lang('public.card_number') :</label>
                                                    <input id="bank_info_paypal_id" type="text" class="form-control" placeholder="@lang('public.card_number_placeholder')" name="card_number" disabled value="{{old('card_number', isset($account_info)?$account_info->card_number:null)}}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group text-center">
                                            <div class="form-group submit">
                                                <div class="ps-form__submit text-center">
                                                    <a href="{{ route('bank_info.edit',encrypt($account_info->id)) }}" class="btn btn-lg btn-primary">@lang('public.edit_info')</a>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div><!-- card -->
                        </div>
                        @else
                        <div class="col-xl-12 col-md-6 mb-4">
                            <div class="card">
                                <div class="card-inner">
                                    <form action="{{route('bank_info.store')}}" method="post" class="gy-3" enctype="multipart/form-data">
                                        @csrf
                                        <div class="card-body">
                                            <div class="form-group">
                                                <div class="ps-form__content">
                                                    <div class="form-group">
                                                        <label class="form-label" for="default-06">@lang('public.payment_method'): (@lang('public.select_payment_method'))</label>
                                                            <div class="form-control-wrap ">
                                                                <div class="form-control-select">
                                                                    <select class="form-control" id="default-06" name="payout_payment_method" id="addCampaign">
                                                                        <option value="bank_transfer" selected="selected">@lang('public.bank_transfer')</option>
                                                                        <option value="paypal">@lang('public.card')</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                    </div>
                                                </div>

                                            <div id="payout-payment-bank_transfer" class="payout-payment-wrapper">
                                                <br>
                                                <div class="form-group">
                                                    <label for="bank_info_name">@lang('public.bank_name'):</label>
                                                    <input id="bank_info_name" type="text" class="form-control" name="bank_name" placeholder="@lang('public.bank_name_placeholder')" value="">
                                                </div>
                                                <div class="form-group">
                                                    <label for="bank_info_code">@lang('public.branch_name'):</label>
                                                    <input id="bank_info_code" type="text" class="form-control" name="branch_name" placeholder="@lang('public.branch_name_placeholder')" value="">
                                                </div>
                                                <div class="form-group">
                                                    <label for="bank_info_number">@lang('public.account_number'):</label>
                                                    <input id="bank_info_number" type="text" class="form-control" placeholder="@lang('public.account_number_placeholder')" name="account_number" value="">
                                                </div>
                                                <div class="form-group">
                                                    <label for="bank_info_full_name">@lang('public.account_holder_name'):</label>
                                                    <input id="bank_info_full_name" type="text" class="form-control" placeholder="@lang('public.account_holder_name_placeholder')" name="account_holder_name" value="">
                                                </div>
                                                <div class="form-group">
                                                    <label for="bank_info_upi_id">@lang('public.routing_number'):</label>
                                                    <input id="bank_info_upi_id" type="text" class="form-control" placeholder="@lang('public.routing_number_placeholder')" name="routing_number" value="">
                                                </div>
                                                <div class="form-group">
                                                    <label for="bank_info_description">@lang('public.description'):</label>
                                                    <textarea id="bank_info_description" type="text" class="form-control" placeholder="@lang('public.description_placeholder')" name="description" rows="4"></textarea>
                                                </div>
                                            </div>

                                            <div id="payout-payment-paypal" class="payout-payment-wrapper  d-none ">
                                                <br>
                                                <div class="form-group">
                                                    <label for="bank_info_paypal_id">@lang('public.card_number') :</label>
                                                    <input id="bank_info_paypal_id" type="text" class="form-control" placeholder="@lang('public.card_number_placeholder')" name="card_number" value="">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group text-center">
                                            <div class="form-group submit">
                                                <div class="ps-form__submit text-center">
                                                    <button type="submit" class="btn btn-lg btn-primary">@lang('public.save')</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div><!-- card -->
                        </div>
                        @endif
                    </div><!-- .row -->
                </div><!-- .nk-block -->
            </div>
        </div>
    </div>
</div>
<!-- content @e -->


@endsection
