@extends('front.layouts.master')

@section('content')

<div class="nk-content">
    <div class="container">
        <div class="nk-content-body">
            <div class="nk-block">
                <div class="card card-bordered p-4" style="margin-top: 125px; margin-bottom: 30px">
                    <div class="card-inner">
                        <div class="invoice">
                            {{-- <div class="invoice-action mb-4 text-right">
                                <a class="btn btn-icon btn-lg btn-white btn-dim btn-outline-primary" style="margin-right: 5px;" href="{{ route('invoice-print',encrypt($invoices->id)) }}" target="_blank">
                                    <em class="icon ni ni-printer-fill"></em> Print
                                </a>
                            </div> --}}

                            <div class="invoice-wrap">
                                {{-- <div class="invoice-brand mb-4 text-center">
                                    <img src="{{ asset('front/assets/images/logo.png') }}" srcset="{{ asset('front/assets/images/logo.png') }} 1x" alt="">
                                </div>

                                <div class="invoice-head d-flex justify-content-between mb-4">
                                    <div class="invoice-contact">
                                        <span class="overline-title">Invoice To</span>
                                        <div class="invoice-contact-info mt-2">
                                            <h4 class="title">{{ $invoices->user->name }}</h4>
                                            <ul class="list-unstyled">
                                                <li><em class="icon ni ni-map-pin-fill"></em><span>{{ $invoices->user->address }}<br>{{ $invoices->user->city.' '.$invoices->user->zip.' '.$invoices->user->country }}</span></li>
                                                <li><em class="icon ni ni-call-fill"></em><span>{{ $invoices->user->mobile }}</span></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="invoice-desc text-right">
                                        <h3 class="title">Invoice</h3>
                                        <ul class="list-unstyled">
                                            <li class="invoice-id"><span>Invoice ID</span>:<span>{{ time() }}</span></li>
                                            <li class="invoice-date"><span>Date</span>:<span>{{ date('d-m-Y') }}</span></li>
                                        </ul>
                                    </div>
                                </div> --}}

                                <div class="invoice-bills">
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Product Name</th>
                                                    <th>Color</th>
                                                    <th>Size</th>
                                                    <th>Qty</th>
                                                    <th>Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if (strpos($invoices->total_product_quantity, 'undefined') !== false)
                                                <tr>
                                                    <td><img src="{{ asset('images/products/'. $invoices->products->product_thumbnail_image) }}" style="width: 50px;"> {{ $invoices->products->product_name }}</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td>
                                                        @php
                                                            $quantityArray = json_decode($invoices->total_product_quantity, true);
                                                        @endphp
                                                        @if (is_array($quantityArray))
                                                            @foreach ($quantityArray as $value)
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
                                                        @if (is_array($quantityArray))
                                                            @foreach ($quantityArray as $value)
                                                                $ {{ $value }}
                                                            @endforeach
                                                        @else
                                                            $ {{ $invoices->each_product_price }}
                                                        @endif
                                                    </td>
                                                </tr>
                                                @elseif(is_array(json_decode($invoices->product_name)))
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

                                                       // Check if the product image exists
                                                        $productImage = $product ? $product->product_thumbnail_image : 'N/A';

                                                        // Check if the product exists
                                                        $productName = $product ? $product->product_name : 'N/A';

                                                        // Check if it's a custom identifier and fetch its data
                                                        if (is_string($productId) && array_key_exists($productId, $customIdentifiers)) {
                                                            $productName = $productId;
                                                        }
                                                    @endphp

                                                    <tr>
                                                        <td>
                                                            @if (isset($productImage))
                                                                <img src="{{ asset('images/products/'. $productImage) }}" style="width: 50px;">
                                                            @endif
                                                              {{ $productName }}</td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>{{ $quantity }}</td>
                                                        <td>$ {{ $price }}</td>
                                                    </tr>
                                                @endforeach
                                                @else
                                                    <?php
                                                    $eachProductPrices = json_decode($invoices->each_product_price, true);
                                                    ?>
                                                    @foreach ($eachProductPrices as $attributeId => $price)
                                                        <?php
                                                        $attribute = DB::table('attributes')->where('id', $attributeId)->first();
                                                        $quantity = json_decode($invoices->total_product_quantity, true)[$attributeId] ?? null;
                                                        ?>
                                                        @if ($attribute && $quantity && $quantity > 0)
                                                            <tr>
                                                                <td><img src="{{ asset('images/products/'. $invoices->products->product_thumbnail_image) }}" style="width: 50px;">  {{ $invoices->products->product_name }}</td>
                                                                <td>
                                                                    @if (isset($attribute->attributes_image))
                                                                    <img src="{{ asset('images/attributes/images/'. $attribute->attributes_image) }}" style="width: 50px;">
                                                                    @endif
                                                                     {{ $attribute->attributes_colour }}
                                                                </td>
                                                                <td>{{ $attribute->attributes_size }}</td>
                                                                <td>{{ $quantity }}</td>
                                                                <td>$ {{ $price }}</td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                @endif
                                            </tbody>
                                            <br>
                                            <tfoot style="margin-top: 20px;">
                                                <tr>
                                                    <td colspan="3"></td>
                                                    <td colspan="1"><u>Subtotal</u></td>
                                                    <td><u>$ {{ number_format($invoices->total_product_price) }}</u></td>
                                                </tr>
                                                <!-- Your table footer content here -->
                                                <tr>
                                                    <td colspan="3"></td>
                                                    <td colspan="1"><u>Delivery fee</u></td>
                                                    <td><u>$ {{ number_format($invoices->shipping_negotiate_amount) }}</u></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="3"></td>
                                                    <td colspan="1"><u>Grand Total</u></td>
                                                    <td style="font-weight: bold; color: red; font-size: 15px"><u>$ {{ number_format($invoices->total_product_price + $invoices->shipping_negotiate_amount) }}</u></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                        <div class="nk-notes ff-italic fs-12px text-soft mt-3"> <strong>Terms and Conditions :</strong> {{ $invoices->message }}</div>
                                    </div>
                                </div>
                                <!-- .invoice-wrap -->
                            </div>
                            <!-- .invoice -->
                        </div>
                        <!-- .card-inner -->
                    </div>
                    <!-- .card -->
                </div>
                <!-- .nk-block -->
            </div>
        </div>
        <div class="text-center mt-4" style="margin-bottom: 30px">
            <a href="{{ route('pay.now', $invoices->id) }}" class="btn btn-primary btn-lg">Pay Now</a>
        </div>
    </div>
</div>



@endsection
