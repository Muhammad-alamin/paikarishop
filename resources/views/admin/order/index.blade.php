@extends('admin.layouts.master')

@section('content')

    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="components-preview wide-md mx-auto">
                        <div class="nk-block nk-block-lg">
                            <div class="nk-block-head">
                                <div class="nk-block-between">
                                    <div class="nk-block-head-content">
                                        <h3 class="nk-block-title page-title">Orders</h3>
                                    </div><!-- .nk-block-head-content -->
                                    <a href="#" id="exportBtn" class="btn btn-primary d-none d-md-inline-flex">
                                        <em class="icon ni ni-download"></em>
                                        <span>Export</span>
                                    </a>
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
                                            <th class="nk-tb-col"><span class="sub-text">Product name</span></th>
                                            <th class="nk-tb-col tb-col-mb"><span class="sub-text">Category name</span></th>
                                            <th class="nk-tb-col tb-col-md"><span class="sub-text">Sub Category name</span></th>
                                            <th class="nk-tb-col tb-col-lg"><span class="sub-text">Total Price</span></th>
                                            <th class="nk-tb-col tb-col-lg"><span class="sub-text">Customer Name</span></th>
                                            <th class="nk-tb-col tb-col-lg"><span class="sub-text">Image</span></th>
                                            <th class="nk-tb-col nk-tb-col-tools text-right">
                                            </th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($orders as $key=>$order )
                                            @if (is_array(json_decode($order->product_name)))
                                            <tr class="nk-tb-item">
                                                <td class="nk-tb-col">
                                                    <div class="user-card">
                                                        <div class="user-info">
                                                            <span class="tb-lead">Custom Order</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="nk-tb-col tb-col-mb" data-order="35040.34">
                                                    <span>N/A</span>
                                                </td>
                                                <td class="nk-tb-col tb-col-md">
                                                    <span>N/A</span>
                                                </td>
                                                <td class="nk-tb-col tb-col-lg" data-order="Email Verified - Kyc Unverified">
                                                    <span>$ {{ number_format( $order->total_product_price,2) }}</span>
                                                </td>
                                                <td class="nk-tb-col tb-col-lg">
                                                    <span>{{$order->customer->name}}</span>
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
                                                                            {{-- <li><a href="{{route('request.order.details',encrypt($eachRequest->id))}}"><em class="icon ni ni-eye"></em><span>View Details</span></a></li> --}}
                                                                            <li><a href="{{ URL('/chatify/'.$order->vendor->id)}}"><em class="icon ni ni-edit"></em><span>Contact Seller</span></a></li>
                                                                            <li><a href="{{ URL('/chatify/'.$order->customer->id)}}"><em class="icon ni ni-edit"></em><span>Contact Customer</span></a></li>
                                                                            <li><a href="{{route('admin.order.showDetails', encrypt($order->id))}}"><em class="icon ni ni-eye"></em><span>View Details</span></a></li>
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
                                                            <span class="tb-lead">{{$order->product_name}}</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="nk-tb-col tb-col-mb" data-order="35040.34">
                                                    <span>N/A</span>
                                                </td>
                                                <td class="nk-tb-col tb-col-md">
                                                    <span>N/A</span>
                                                </td>
                                                <td class="nk-tb-col tb-col-lg" data-order="Email Verified - Kyc Unverified">
                                                    <span>$ {{ number_format( $order->total_product_price,2) }}</span>
                                                </td>
                                                <td class="nk-tb-col tb-col-lg">
                                                    <span>{{$order->customer->name}}</span>
                                                </td>
                                                <td class="nk-tb-col tb-col-lg">
                                                        <img src="{{asset('images/no_image.webp')}}" class="img-fluid" alt="" style="height: 20px; width: 20px;">
                                                        {{-- <img src="{{asset('images/products/'. $order->products->product_thumbnail_image)}}" class="img-fluid" alt="" style="height: 20px; width: 20px;"> --}}
                                                </td>
                                                    <td class="nk-tb-col nk-tb-col-tools">
                                                        <ul class="nk-tb-actions gx-1">
                                                            <li>
                                                                <div class="drodown">
                                                                    <a href="#" class="dropdown-toggle btn btn-icon btn-trigger" data-toggle="dropdown"><em class="icon ni ni-more-h"></em></a>
                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                        <ul class="link-list-opt no-bdr">
                                                                            {{-- <li><a href="{{route('admin.add.attributes',$product->id)}}"><em class="icon ni ni-eye"></em><span>Add Attributes</span></a></li> --}}
                                                                            {{-- <li><a href="{{route('request.order.details',encrypt($eachRequest->id))}}"><em class="icon ni ni-eye"></em><span>View Details</span></a></li> --}}
                                                                            <li><a href="{{ URL('/chatify/'.$order->vendor_id)}}"><em class="icon ni ni-edit"></em><span>Contact Seller</span></a></li>
                                                                            <li><a href="{{ URL('/chatify/'.$order->customer_id)}}"><em class="icon ni ni-edit"></em><span>Contact Customer</span></a></li>
                                                                            <li><a href="{{route('admin.order.showDetails', encrypt($order->id))}}"><em class="icon ni ni-eye"></em><span>View Details</span></a></li>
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
