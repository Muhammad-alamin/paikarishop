@extends('front.layouts.master')
@section('content')

@include('front.accountBreadCum')


<!--  dashboard section start -->
<section class="dashboard-section section-b-space user-dashboard-section">
    <div class="container">
        <div class="row">
            @include('front.accountNav')
            <div class="col-lg-9">
                <div class="faq-content">
                    <div class="">
                        <div class="row">
                            <div class="col-12">
                                <div class="card dashboard-table mt-0">
                                    <div class="card-body table-responsive-sm">
                                        <div class="top-sec">
                                            <h3>@lang('public.my_rfq_list')</h3>
                                        </div>
                                        <div class="table-responsive-xl">
                                            <table class="table cart-table order-table">
                                                <thead>
                                                    <tr class="table-head">
                                                        <th scope="col">@lang('public.product_name')</th>
                                                        <th scope="col">@lang('public.quantity')</th>
                                                        <th scope="col">@lang('public.file')</th>
                                                        <th scope="col">@lang('public.edit')</th>
                                                        <th scope="col">@lang('public.bid_list')</th>
                                                        <th scope="col">@lang('public.remove')</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($rfqs as $rfq)
                                                            <tr>
                                                                <td>
                                                                    <span class="mt-0">{{ $rfq->product_name_rfq }}</span>
                                                                </td>
                                                                <td>
                                                                    <span class="mt-0">{{ $rfq->product_quantity_rfq	}} {{ $rfq->product_form_rfq}}</span>
                                                                </td>
                                                                @if ($rfq->product_file_rfq)
                                                                    <td>
                                                                        <a href="{{ asset('images/rfq/' . $rfq->product_file_rfq) }}" target="_blank">@lang('public.view_file')</a>
                                                                    </td>
                                                                @else
                                                                    N/A
                                                                @endif
                                                                <td>
                                                                    <a href="{{route('rfq.edit',encrypt($rfq->id))}}" class="btn btn-quickview btn-outline btn-default btn-rounded btn-sm mb-2 mb-lg-0">@lang('public.edit')</a>
                                                                </td>
                                                                <td>
                                                                    <a href="{{ route('front.rfq.bid.list', encrypt($rfq->id)) }}" class="btn btn-quickview btn-outline btn-default btn-rounded btn-sm mb-2 mb-lg-0">@lang('public.bid_list')</a>
                                                                </td>
                                                                <td>
                                                                    <a class="btn btn-quickview btn-outline btn-default btn-rounded btn-sm mb-2 mb-lg-0" href="{{route('rfq.destroy',encrypt($rfq->id))}}" onclick="return confirm('@lang('public.confirm_delete')')">@lang('public.delete')</a>                                                                </td>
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
    </div>
</section>
<!--  dashboard section end -->


@endsection


