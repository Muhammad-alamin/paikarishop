@extends('seller.layouts.master')

@section('content')

    <!-- content @s -->
<div class="nk-content ">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="components-preview wide-md mx-auto">
                    <div class="nk-block nk-block-lg">
                        <div class="nk-block-head">
                            <div class="nk-block-head-content">
                                <h4 class="nk-block-title">@lang('public.order_request_list')</h4>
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
                                            <th class="nk-tb-col tb-col-mb"><span class="sub-text">@lang('public.category_name')</span></th>
                                            <th class="nk-tb-col tb-col-md"><span class="sub-text">@lang('public.sub_category_name')</span></th>
                                            <th class="nk-tb-col tb-col-lg"><span class="sub-text">@lang('public.total_price')</span></th>
                                            <th class="nk-tb-col tb-col-lg"><span class="sub-text">@lang('public.customer_name')</span></th>
                                            <th class="nk-tb-col tb-col-lg"><span class="sub-text">@lang('public.request_date')</span></th>
                                            <th class="nk-tb-col tb-col-lg"><span class="sub-text">@lang('public.image')</span></th>
                                            <th class="nk-tb-col nk-tb-col-tools text-right">
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($orderRequest as $key=>$eachRequest )
                                            @if (is_array(json_decode($eachRequest->product_name)))
                                                <tr class="nk-tb-item">
                                                    <td class="nk-tb-col">
                                                        <div class="user-card">
                                                            <div class="user-info">
                                                                <span class="tb-lead">@lang('public.custom_order_request')</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="nk-tb-col tb-col-mb" data-order="35040.34">
                                                        <span>@lang('public.na')</span>
                                                    </td>
                                                    <td class="nk-tb-col tb-col-md">
                                                        <span>@lang('public.na')</span>
                                                    </td>
                                                    <td class="nk-tb-col tb-col-lg" data-order="Email Verified - Kyc Unverified">
                                                        <span>{{ number_format( $eachRequest->total_product_price,2) }}</span>
                                                    </td>
                                                    <td class="nk-tb-col tb-col-lg">
                                                        <span>{{$eachRequest->user->name}}</span>
                                                    </td>
                                                    <td class="nk-tb-col tb-col-lg">
                                                        <span>{{ \Carbon\Carbon::parse($eachRequest->created_at)->diffForHumans() }}</span>
                                                    </td>
                                                    <td class="nk-tb-col tb-col-lg">
                                                        <img src="{{asset('images/no_image.webp')}}" class="img-fluid" alt="" style="height: 20px; width: 20px;">
                                                    </td>
                                                    <td class="nk-tb-col nk-tb-col-tools">
                                                        <ul class="nk-tb-actions gx-1">
                                                            <li>
                                                                <div class="drodown">
                                                                    <a href="#" class="dropdown-toggle btn btn-icon btn-trigger" data-toggle="dropdown"><em class="icon ni ni-more-h"></em></a>
                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                        <ul class="link-list-opt no-bdr">
                                                                            {{-- <li><a href="{{route('admin.add.attributes',$product->id)}}"><em class="icon ni ni-eye"></em><span>Add Attributes</span></a></li> --}}
                                                                            {{-- <li><a href="{{route('request.order.details',encrypt($eachRequest->products->id))}}"><em class="icon ni ni-eye"></em><span>Create an custom Invoice</span></a></li> --}}
                                                                            <li><a href="{{ URL('/chatify/'.$eachRequest->customer_id)}}"><em class="icon ni ni-edit"></em><span>@lang('public.contact_customer')</span></a></li>
                                                                            <li><a href="{{route('shipping.update', encrypt($eachRequest->id))}}"><em class="icon ni ni-eye"></em><span>@lang('public.create_auto_invoice')</span></a></li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </td>
                                                </tr><!-- .nk-tb-item  -->
                                            @else
                                                <tr class="nk-tb-item">
                                                    <td class="nk-tb-col">
                                                        <div class="user-card">
                                                            <div class="user-info">
                                                                <span class="tb-lead">{{$eachRequest->products->product_name}}</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="nk-tb-col tb-col-mb" data-order="35040.34">
                                                        <span>{{$eachRequest->category->category_name}}</span>
                                                    </td>
                                                    <td class="nk-tb-col tb-col-md">
                                                        <span>{{$eachRequest->subCategory->sub_cat_name}}</span>
                                                    </td>
                                                    <td class="nk-tb-col tb-col-lg" data-order="Email Verified - Kyc Unverified">
                                                        <span>{{ number_format( $eachRequest->total_product_price,2) }}</span>
                                                    </td>
                                                    <td class="nk-tb-col tb-col-lg">
                                                        <span>{{$eachRequest->user->name}}</span>
                                                    </td>
                                                    <td class="nk-tb-col tb-col-lg">
                                                        <span>{{ \Carbon\Carbon::parse($eachRequest->created_at)->diffForHumans() }}</span>
                                                    </td>
                                                    <td class="nk-tb-col tb-col-lg">
                                                        <img src="{{asset('images/products/'. $eachRequest->products->product_thumbnail_image)}}" class="img-fluid" alt="" style="height: 20px; width: 20px;">
                                                    </td>
                                                    <td class="nk-tb-col nk-tb-col-tools">
                                                        <ul class="nk-tb-actions gx-1">
                                                            <li>
                                                                <div class="drodown">
                                                                    <a href="#" class="dropdown-toggle btn btn-icon btn-trigger" data-toggle="dropdown"><em class="icon ni ni-more-h"></em></a>
                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                        <ul class="link-list-opt no-bdr">
                                                                            {{-- <li><a href="{{route('admin.add.attributes',$product->id)}}"><em class="icon ni ni-eye"></em><span>Add Attributes</span></a></li> --}}
                                                                            {{-- <li><a href="{{route('request.order.details',encrypt($eachRequest->products->id))}}"><em class="icon ni ni-eye"></em><span>Create an custom Invoice</span></a></li> --}}
                                                                            <li><a href="{{ URL('/chatify/'.$eachRequest->customer_id)}}"><em class="icon ni ni-edit"></em><span>@lang('public.contact_customer')</span></a></li>
                                                                            <li><a href="{{route('shipping.update', encrypt($eachRequest->id))}}"><em class="icon ni ni-eye"></em><span>@lang('public.create_auto_invoice')</span></a></li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </td>
                                                </tr><!-- .nk-tb-item  -->
                                            @endif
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
