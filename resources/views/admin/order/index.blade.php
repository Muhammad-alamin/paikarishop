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
                                    <div class="toggle-wrap nk-block-tools-toggle">
                                        <a href="#" class="btn btn-icon btn-trigger toggle-expand me-n1" data-target="pageMenu"><em class="icon ni ni-more-v"></em></a>
                                        <div class="toggle-expand-content" data-content="pageMenu">
                                            <ul class="nk-block-tools g-3">
                                                <li>
                                                    <div class="dropdown">
                                                        <a href="#" class="dropdown-toggle btn btn-success btn-success btn-outline-dark" data-bs-toggle="dropdown">
                                                            <em class="d-none d-sm-inline icon ni ni-van"></em>
                                                            <span><span class="d-none d-md-inline">Change Status</span></span>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-end">
                                                            <ul class="link-list-opt no-bdr">
                                                                <li><a href="#" class="change-status" data-status="Pending"><span>Pending</span></a></li>
                                                                <li><a href="#" class="change-status" data-status="Processing"><span>Processing</span></a></li>
                                                                <li><a href="#" class="change-status" data-status="Paid"><span>Paid</span></a></li>
                                                                <li><a href="#" class="change-status" data-status="Delivered"><span>Delivered</span></a></li>
                                                                <li><a href="#" class="change-status" data-status="Shipped"><span>Shipped</span></a></li>
                                                                <li><a href="#" class="change-status" data-status="Canceled"><span>Canceled</span></a></li>
                                                                <li><a href="#" class="change-status" data-status="in_courier"><span>In Courier</span></a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="dropdown">
                                                        <a href="#" class="dropdown-toggle btn btn-info btn-info btn-outline-dark" data-bs-toggle="dropdown">
                                                            <em class="d-none d-sm-inline icon ni ni-van"></em>
                                                            <span><span class="d-none d-md-inline">Assign Rider</span></span>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-end">
                                                            <ul class="link-list-opt no-bdr">
                                                                <li><a href="#" id="steadfast-courier-link"><span>Steadfast Courier</span></a></li>
                                                                <!-- Trigger the modal -->
                                                                <li><a href="#" data-toggle="modal" data-target="#pathaoCourierModal"><span>Pathao Courier</span></a></li>
                                                                <li><a href="#"><span>Redx Courier</span></a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="dropdown">
                                                        <a href="#" class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-bs-toggle="dropdown">
                                                            <em class="d-none d-sm-inline icon ni ni-van"></em>
                                                            <span><span class="d-none d-md-inline">Select Courier</span></span>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-end">
                                                            <ul class="link-list-opt no-bdr">
                                                                <li><a href="#" id="steadfast-courier-link"><span>Steadfast Courier</span></a></li>
                                                                <!-- Trigger the modal -->
                                                                <li><a href="#" data-toggle="modal" data-target="#pathaoCourierModal"><span>Pathao Courier</span></a></li>
                                                                <li><a href="#"><span>Redx Courier</span></a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="nk-block-tools-opt"><a href="#" class="btn btn-primary"><em class="icon ni ni-reports"></em><span>Reports</span></a></li>
                                            </ul>
                                        </div>
                                    </div>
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
                                    <form id="courier-form" action="{{ route('send.bulk.orders') }}" method="POST">
                                        @csrf
                                        <table class="datatable-init nk-tb-list nk-tb-ulist" data-auto-responsive="false">
                                            <thead>
                                            <tr class="nk-tb-item nk-tb-head">
                                                <!-- Add a checkbox in the header to select all -->
                                                <th class="nk-tb-col">
                                                    <input type="checkbox" id="select-all">
                                                </th>
                                                <th class="nk-tb-col"><span class="sub-text">Product name</span></th>
                                                {{-- <th class="nk-tb-col tb-col-mb"><span class="sub-text">Category name</span></th>
                                                <th class="nk-tb-col tb-col-md"><span class="sub-text">Sub Category name</span></th> --}}
                                                <th class="nk-tb-col tb-col-lg"><span class="sub-text">Total Price</span></th>
                                                <th class="nk-tb-col tb-col-lg"><span class="sub-text">Customer Name</span></th>
                                                <th class="nk-tb-col tb-col-lg"><span class="sub-text">Status</span></th>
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
                                                        <!-- Individual Order Checkbox -->
                                                        <input type="checkbox" class="order-checkbox" name="order_ids[]" value="{{ $order->id }}">
                                                    </td>
                                                    <td class="nk-tb-col">
                                                        <div class="user-card">
                                                            <div class="user-info">
                                                                <span class="tb-lead">Custom Order</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    {{-- <td class="nk-tb-col tb-col-mb" data-order="35040.34">
                                                        <span>N/A</span>
                                                    </td>
                                                    <td class="nk-tb-col tb-col-md">
                                                        <span>N/A</span>
                                                    </td> --}}
                                                    <td class="nk-tb-col tb-col-lg" data-order="Email Verified - Kyc Unverified">
                                                        <span>$ {{ number_format( $order->total_product_price,2) }}</span>
                                                    </td>
                                                    <td class="nk-tb-col tb-col-lg">
                                                        <span>{{$order->customer->name}}</span>
                                                    </td>
                                                    <td class="nk-tb-col tb-col-lg">
                                                        @if ($order->status == 'in_courier')
                                                        <span class="badge badge text-white bg-gray">In Courier</span>
                                                        @elseif ($order->status == 'Processing')
                                                        <span class="badge badge text-white bg-warning">Processing</span>
                                                        @elseif ($order->status == 'Paid')
                                                        <span class="badge badge text-white bg-info">Paid</span>
                                                        @elseif ($order->status == 'Delivered')
                                                        <span class="badge badge text-white bg-success">Delivered</span>
                                                        @elseif ($order->status == 'Shipped')
                                                        <span class="badge badge text-white bg-dark">Shipped</span>
                                                        @elseif ($order->status == 'Canceled')
                                                        <span class="badge badge text-white bg-danger">Canceled</span>
                                                        @else
                                                        <span class="badge badge text-white bg-primary">Pending</span>
                                                        @endif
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
                                                    <!-- Add a checkbox for each order -->
                                                    <td class="nk-tb-col">
                                                        <!-- Individual Order Checkbox -->
                                                        <input type="checkbox" class="order-checkbox" name="order_ids[]" value="{{ $order->id }}">
                                                    </td>
                                                    <td class="nk-tb-col">
                                                        <div class="user-card">
                                                            <div class="user-info">
                                                                <span class="tb-lead">{{$order->product_name}}</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    {{-- <td class="nk-tb-col tb-col-mb" data-order="35040.34">
                                                        <span>N/A</span>
                                                    </td>
                                                    <td class="nk-tb-col tb-col-md">
                                                        <span>N/A</span>
                                                    </td> --}}
                                                    <td class="nk-tb-col tb-col-lg" data-order="Email Verified - Kyc Unverified">
                                                        <span>$ {{ number_format( $order->total_product_price,2) }}</span>
                                                    </td>
                                                    <td class="nk-tb-col tb-col-lg">
                                                        <span>{{$order->customer->name}}</span>
                                                    </td>
                                                    <td class="nk-tb-col tb-col-lg">
                                                        @if ($order->status == 'in_courier')
                                                        <span class="badge badge text-white bg-gray">In Courier</span>
                                                        @elseif ($order->status == 'Processing')
                                                        <span class="badge badge text-white bg-warning">Processing</span>
                                                        @elseif ($order->status == 'Paid')
                                                        <span class="badge badge text-white bg-info">Paid</span>
                                                        @elseif ($order->status == 'Delivered')
                                                        <span class="badge badge text-white bg-success">Delivered</span>
                                                        @elseif ($order->status == 'Shipped')
                                                        <span class="badge badge text-white bg-dark">Shipped</span>
                                                        @elseif ($order->status == 'Canceled')
                                                        <span class="badge badge text-white bg-danger">Canceled</span>
                                                        @else
                                                        <span class="badge badge text-white bg-primary">Pending</span>
                                                        @endif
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
                                    </form>
                                </div>
                            </div><!-- .card-preview -->
                        </div> <!-- nk-block -->

                    </div><!-- .components-preview -->
                </div>
            </div>
        </div>
    </div>
    <!-- content @e -->


<!-- Modal -->
<div class="modal fade" id="pathaoCourierModal" tabindex="-1" role="dialog" aria-labelledby="pathaoCourierLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pathaoCourierLabel">Select Delivery Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="deliveryForm">
                    <label for="store">Store:</label>
                    <select id="store" name="store" class="form-control">
                        <option value="">--Select Store--</option>
                    </select>

                    <label for="city">City:</label>
                    <select id="city" name="city" class="form-control" disabled>
                        <option value="">--Select City--</option>
                    </select>

                    <label for="zone">Zone:</label>
                    <select id="zone" name="zone" class="form-control" disabled>
                        <option value="">--Select Zone--</option>
                    </select>

                    <label for="area">Area:</label>
                    <select id="area" name="area" class="form-control" disabled>
                        <option value="">--Select Area--</option>
                    </select>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="submitForm">Submit</button>
            </div>
        </div>
    </div>
</div>

@endsection
<script>
    import App from "../../../../public/js/app";
    export default {
        components: {App}
    }
</script>


