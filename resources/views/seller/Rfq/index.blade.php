@extends('seller.layouts.master')

@section('content')

<div class="nk-content ">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="components-preview wide-md mx-auto">
                    <div class="nk-block nk-block-lg">
                        <div class="nk-block-head">
                            <div class="nk-block-head-content">
                                <h4 class="nk-block-title">@lang('public.rfq_list')</h4>
                            </div>
                        </div>
                        @if(Session::has('success'))
                            <div class="alert alert-success alert-block">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                <strong>{{ session('success') }}</strong>
                            </div>
                        @elseif(Session::has('warning'))
                            <div class="alert alert-danger alert-block">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                <strong>{{ session('warning') }}</strong>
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
                        <div class="card card-preview">
                            <div class="card-inner">
                                <table class="datatable-init nk-tb-list nk-tb-ulist" data-auto-responsive="false">
                                    <thead>
                                    <tr class="nk-tb-item nk-tb-head">
                                        <th class="nk-tb-col"><span class="sub-text">@lang('public.product_name')</span></th>
                                        <th class="nk-tb-col tb-col-mb"><span class="sub-text">@lang('public.product_quantity')</span></th>
                                        <th class="nk-tb-col tb-col-md"><span class="sub-text">@lang('public.description')</span></th>
                                        <th class="nk-tb-col tb-col-md"><span class="sub-text">@lang('public.created_at')</span></th>
                                        <th class="nk-tb-col tb-col-lg"><span class="sub-text">@lang('public.product_file')</span></th>
                                        <th class="nk-tb-col nk-tb-col-tools text-right">
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($rfqs as $key=>$rfq )
                                        <tr class="nk-tb-item">
                                            <td class="nk-tb-col">
                                                <div class="user-card">
                                                    <div class="user-info">
                                                        <span class="tb-lead">{{ $rfq->product_name_rfq }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="nk-tb-col tb-col-mb" data-order="35040.34">
                                                <span>{{ $rfq->product_quantity_rfq }} {{ $rfq->product_form_rfq }}</span>
                                            </td>
                                            <td class="nk-tb-col tb-col-md">
                                                <span>{{ Str::limit($rfq->product_description_rfq,20) }}</span>
                                            </td>
                                            <td class="nk-tb-col tb-col-lg">
                                                <span>{{ \Carbon\Carbon::parse($rfq->created_at)->diffForHumans() }}</span>
                                            </td>
                                            @if (isset($rfq->product_file_rfq))
                                                <td class="nk-tb-col tb-col-lg">
                                                    <a href="{{ asset('images/rfq/' . $rfq->product_file_rfq) }}" target="_blank">@lang('public.view_file')</a>
                                                </td>
                                            @else
                                                <td class="nk-tb-col tb-col-lg">
                                                    @lang('public.not_available')
                                                </td>
                                            @endif
                                            <td class="nk-tb-col nk-tb-col-tools">
                                                <ul class="nk-tb-actions gx-1">
                                                    <li>
                                                        <div class="drodown">
                                                            <a href="#" class="dropdown-toggle btn btn-icon btn-trigger" data-toggle="dropdown"><em class="icon ni ni-more-h"></em></a>
                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                <ul class="link-list-opt no-bdr">
                                                                    <li><a href="{{ URL('/chatify/'.$rfq->customer_id)}}"><em class="icon ni ni-edit"></em><span>@lang('public.contact_customer')</span></a></li>
                                                                    <li><a href="{{route('seller.rfq.details', encrypt($rfq->id))}}"><em class="icon ni ni-edit"></em><span>@lang('public.details')</span></a></li>
                                                                    <li>
                                                                        @php
                                                                            $userBid = $rfq->bids->where('rfq_vendor_id', auth()->user()->id)->first();
                                                                        @endphp

                                                                        @if ($userBid)
                                                                            <a href="#" class="disabled">
                                                                                <em class="icon ni ni-eye"></em>
                                                                                <span>@lang('public.bid_quotation')</span>
                                                                            </a>
                                                                        @else
                                                                            <a href="{{ route('seller.rfq.bid', encrypt($rfq->id)) }}">
                                                                                <em class="icon ni ni-eye"></em>
                                                                                <span>@lang('public.bid_quotation')</span>
                                                                            </a>
                                                                        @endif
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </td>
                                        </tr><!-- .nk-tb-item  -->
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div><!-- .card-preview -->
                    </div> <!-- nk-block -->
                </div><!-- .components-preview -->
            </div>
        </div>
    </div>
</div>
<!-- content @e -->


@endsection
<script>
    import App from "../../../../public/js/app";
    export default {
        components: {App}
    }
</script>
