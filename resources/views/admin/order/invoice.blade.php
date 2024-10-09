@extends('admin.layouts.master')

@section('content')


<!-- content @s -->
<div class="nk-content ">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between g-3">
                        <div class="nk-block-head-content">
                            <h3 class="nk-block-title page-title">Order / <strong class="text-primary small">Details</strong></h3>
                        </div>
                        <div class="nk-block-head-content">
                            <a href="{{route('order.index')}}" class="btn btn-outline-light bg-white d-none d-sm-inline-flex"><em class="icon ni ni-arrow-left"></em><span>Back</span></a>
                            <a href="{{route('order.index')}}" class="btn btn-icon btn-outline-light bg-white d-inline-flex d-sm-none"><em class="icon ni ni-arrow-left"></em></a>
                        </div>
                    </div>
                </div><!-- .nk-block-head -->
                <div class="nk-block">
                    <div class="card card-bordered">
                        <div class="card-aside-wrap">
                            <div class="card-content">
                                <ul class="nav nav-tabs nav-tabs-mb-icon nav-tabs-card">
                                    <li class="nav-item">
                                        <a class="nav-link active"><em class="icon ni ni-product-circle"></em><span>Details</span></a>
                                    </li>
                                </ul><!-- .nav-tabs -->
                                <div class="card-inner">
                                    <div class="nk-block">
                                        <div class="nk-block-head">
                                            <h5 class="title">Order Details</h5>
                                            <p></p>
                                        </div><!-- .nk-block-head -->
                                        <div class="profile-ud-list">
                                            <div class="profile-ud-item">
                                                <div class="profile-ud wider">
                                                    <span class="profile-ud-label">Order Id</span>
                                                    <span class="profile-ud-value">{{$invoices->order_id}}</span>
                                                </div>
                                            </div>
                                            <div class="profile-ud-item">
                                                <div class="profile-ud wider">
                                                    <span class="profile-ud-label">Total amount</span>
                                                    <span class="profile-ud-value">$ {{ number_format($invoices->total_product_price + $invoices->shipping_negotiate_amount,2) }}</span>
                                                </div>
                                            </div>
                                            <div class="profile-ud-item">
                                                <div class="profile-ud wider">
                                                    <span class="profile-ud-label">Status</span>
                                                    <span class="profile-ud-value">{{$invoices->status}}</span>
                                                </div>
                                            </div>
                                            <div class="profile-ud-item">
                                                <div class="profile-ud wider">
                                                    <span class="profile-ud-label">Customer name</span>
                                                    <span class="profile-ud-value">{{$invoices->customer->name}}</span>
                                                </div>
                                            </div>
                                        </div><!-- .profile-ud-list -->
                                    </div><!-- .nk-block -->
                                </div><!-- .card-inner -->
                            </div><!-- .card-content -->
                        </div><!-- .card-aside-wrap -->
                    </div><!-- .card -->
                </div><!-- .nk-block -->
                <div class="nk-block">
                        <div class="invoice">
                            <div class="invoice-action">
                                {{-- <a class="btn btn-icon btn-lg btn-white btn-dim btn-outline-primary" style="margin-right: 5px;" href="{{route('invoice-print',encrypt($invoices->id))}}" target="_blank"><em class="icon ni ni-printer-fill"></em></a> --}}
                                {{-- <a class="btn btn-icon btn-lg btn-white btn-dim btn-outline-primary" href="javascript:void(0)" onclick="downloadInvoice()" target="_blank"><em class="icon ni ni-download"></em></a> --}}
                                {{--<a class="btn btn-icon btn-lg btn-white btn-dim btn-outline-primary" href="{{route('invoice-pdf',\Illuminate\Support\Facades\Crypt::encryptString($invoices->id))}}" target="_blank"><em class="icon ni ni-download"></em></a>--}}
                            </div><!-- .invoice-actions -->

                            <div class="invoice-wrap">
                                <div class="invoice-brand text-center">
                                    <img src="{{asset('front/assets/images/logo.png')}}" srcset="{{asset('front/assets/images/logo.png')}} 1x" alt="">
                                </div>
                                {{-- <div class="invoice-head">
                                    <div class="invoice-contact">
                                        <span class="overline-title">Invoice To</span>
                                        <div class="invoice-contact-info">
                                            <h4 class="title">{{$invoices->customer->name}}</h4>
                                            <ul class="list-plain">
                                                <li><em class="icon ni ni-map-pin-fill"></em><span>{{$invoices->user->address}}<br>{{$invoices->user->city.' '.$invoices->user->zip.' '.$invoices->user->country}}</span></li>
                                                <li><em class="icon ni ni-call-fill"></em><span>{{$invoices->user->mobile}}</span></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="invoice-desc">
                                        <h3 class="title">Invoice</h3>
                                        <ul class="list-plain">
                                            <li class="invoice-id"><span>Invoice ID</span>:<span>{{time()}}</span></li>
                                            <li class="invoice-date"><span>Date</span>:<span>{{date('d-m-Y')}}</span></li>
                                        </ul>
                                    </div>
                                </div><!-- .invoice-head --> --}}
                                @if (strpos($invoices->total_product_quantity, 'undefined') !== false)
                                <div class="invoice-bills">
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Product Name</th>
                                                    <th></th>
                                                    <th>Colour</th>
                                                    <th>Size</th>
                                                    <th>Qty</th>
                                                    <th>Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>{{ $invoices->products->product_name }}</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td>
                                                        @php
                                                        $quantityArray = json_decode($invoices->total_product_quantity, true);
                                                        @endphp
                                                        @if(is_array($quantityArray))
                                                            @foreach($quantityArray as $value)
                                                                {{ $value }}
                                                            @endforeach
                                                        @else
                                                            N/A
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @php
                                                        $quantityArray = json_decode($invoices->each_product_price, true);
                                                        @endphp
                                                        @if(is_array($quantityArray))
                                                            @foreach($quantityArray as $value)
                                                                $ {{ $value }}
                                                            @endforeach
                                                        @else
                                                        $ {{ $invoices->each_product_price }}
                                                        @endif
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="4"></td>
                                                    <td colspan="1">Subtotal</td>
                                                    <td>$ {{ number_format($invoices->total_product_price - $invoices->shipping_negotiate_amount) }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4"></td>
                                                    <td colspan="1">Delivery fee</td>
                                                    <td>$ {{ number_format($invoices->shipping_negotiate_amount) }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4"></td>
                                                    <td colspan="1">Grand Total</td>
                                                    <td>$ {{ number_format($invoices->total_product_price) }}</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                        <div class="nk-notes ff-italic fs-12px text-soft"> <strong>Terms and Conditions :</strong> {{ $invoices->message }} </div>
                                    </div>
                                </div>
                                @elseif(is_array(json_decode($invoices->product_name)))
                                <div class="invoice-bills">
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Product Name</th>
                                                    <th></th>
                                                    <th>Colour</th>
                                                    <th>Size</th>
                                                    <th>Qty</th>
                                                    <th>Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $quantityArray = json_decode($invoices->total_product_quantity, true);
                                                    $priceArray = json_decode($invoices->each_product_price, true);
                                                    $customIdentifiers = array_filter($quantityArray, 'is_string');
                                                @endphp

                                                @foreach($quantityArray as $productId => $quantity)
                                                    @php
                                                        // Assuming product IDs are integers, change this as needed
                                                        $price = $priceArray[$productId] ?? 'N/A';

                                                        // Get the product by ID
                                                        $product = \App\Models\Product::find($productId);

                                                        // Check if the product exists
                                                        $productName = $product ? $product->product_name : 'N/A';

                                                        // Check if it's a custom identifier and fetch its data
                                                        if (is_string($productId) && array_key_exists($productId, $customIdentifiers)) {
                                                            $productName = $productId;
                                                        }
                                                    @endphp

                                                    <tr>
                                                        <td>{{ $productName }}</td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>{{ $quantity }}</td>
                                                        <td>$ {{ $price }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="4"></td>
                                                    <td colspan="1">Subtotal</td>
                                                    <td>$ {{ number_format($invoices->total_product_price - $invoices->shipping_negotiate_amount) }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4"></td>
                                                    <td colspan="1">Delivery fee</td>
                                                    <td>$ {{ number_format($invoices->shipping_negotiate_amount) }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4"></td>
                                                    <td colspan="1">Grand Total</td>
                                                    <td>$ {{ number_format($invoices->total_product_price) }}</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                        <div class="nk-notes ff-italic fs-12px text-soft"> <strong>Terms and Conditions :</strong> {{ $invoices->message }} </div>
                                    </div>
                                </div>
                                @else
                                <div class="invoice-bills">
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Product Name</th>
                                                    <th></th>
                                                    <th>Colour</th>
                                                    <th>Size</th>
                                                    <th>Qty</th>
                                                    <th>Amount</th>
                                                </tr>
                                            </thead>
                                            <?php
                                            $eachProductPrices = json_decode($invoices->each_product_price, true);
                                            ?>
                                            <tbody>
                                                @foreach ($eachProductPrices as $attributeId => $price)
                                                    <?php
                                                    $attribute = DB::table('attributes')->where('id', $attributeId)->first();
                                                    $quantity = json_decode($invoices->total_product_quantity, true)[$attributeId] ?? null;
                                                    ?>
                                                    @if ($attribute && $quantity && $quantity > 0)
                                                        <tr>
                                                            <td>{{ $invoices->products->product_name }}</td>
                                                            <td></td>
                                                            <td>{{ $attribute->attributes_colour }}</td>
                                                            <td>{{ $attribute->attributes_size }}</td>
                                                            <td>{{ $quantity }}</td>
                                                            <td>$ {{ $price }}</td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="4"></td>
                                                    <td colspan="1">Subtotal</td>
                                                    <td>$ {{ number_format($invoices->total_product_price - $invoices->shipping_negotiate_amount) }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4"></td>
                                                    <td colspan="1">Delivery fee</td>
                                                    <td>$ {{ number_format($invoices->shipping_negotiate_amount) }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4"></td>
                                                    <td colspan="1">Grand Total</td>
                                                    <td>$ {{ number_format($invoices->total_product_price) }}</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                        <div class="nk-notes ff-italic fs-12px text-soft"> <strong>Terms and Conditions :</strong> {{ $invoices->message }} </div>
                                    </div>
                                </div>
                                @endif
                            </div><!-- .invoice-wrap -->

                        </div><!-- .invoice -->
                    </div><!-- .nk-block -->
            </div>
        </div>
    </div>
</div>
<!-- content @e -->

@endsection
