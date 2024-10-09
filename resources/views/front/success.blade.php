@extends('front.layouts.master')
@section('content')

<section class="section-box shop-template mt-30">
    <div class="container box-account-template">
      <div class="box-tabs mb-100">
        <div class="border-bottom mt-20 mb-40"></div>
        <div class="tab-content mt-30">
          <div class="tab-pane fade active show" id="tab-order-tracking" role="tabpanel" aria-labelledby="tab-order-tracking">
            <p class="font-md color-gray-600">@lang('public.order_received')</p>
            <div class="border-bottom mb-20 mt-20"></div>
            <h3 class="mb-10">@lang('public.order_status'): <span class="color-success">{{Session::get('status')}}</span></h3>
            <h6 class="color-gray-500">@lang('public.order_placed'): {{Session::get('date')}}</h6>
            <div class="table-responsive">
              <div class="list-steps">
                <div class="item-step">
                  <div class="rounded-step">
                    <div class="icon-step step-1 active"></div>
                    <h6 class="mb-5">@lang('public.order_number')</h6>
                    <p class="font-md color-gray-500">{{Session::get('order_id')}}</p>
                  </div>
                </div>
                <div class="item-step">
                  <div class="rounded-step">
                    <div class="icon-step step-1 active"></div>
                    <h6 class="mb-5">@lang('public.total_amount')</h6>
                    <p class="font-md color-gray-500">$ {{number_format(Session::get('grand_total'))}}</p>
                  </div>
                </div>
                <div class="item-step">
                  <div class="rounded-step">
                    <div class="icon-step step-1 active"></div>
                    <h6 class="mb-5">@lang('public.payment_method')</h6>
                    <p class="font-md color-gray-500">{{Session::get('payment_method')}}</p>
                  </div>
                </div>
              </div>
            </div>
            <a href="{{route('home')}}" class="btn btn-success btn-rounded btn-icon-left btn-back mt-6"><i class="w-icon-long-arrow-left"></i>@lang('public.continue_shopping')</a>
          </div>
        </div>
      </div>
    </div>
  </section>

@endsection

<?php

Session::forget('order_id');
Session::forget('status');
Session::forget('date');
Session::forget('grand_total');
Session::forget('payment_method');

?>
