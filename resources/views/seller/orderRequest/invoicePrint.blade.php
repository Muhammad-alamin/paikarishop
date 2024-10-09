<!DOCTYPE html>
<html lang="zxx" class="js">

<head>
    <base href="../">
    <meta charset="utf-8">
    <meta name="author" content="Softnio">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="A powerful and conceptual apps base dashboard template that especially build for developers and programmers.">
    <!-- Fav Icon  -->
    <link rel="shortcut icon" href="./images/favicon.png">
    <!-- Page Title  -->
    <title>Invoice Print | Kraftee</title>
    <!-- StyleSheets  -->
    <link rel="stylesheet" href="{{asset('seller/assets/css/dashlite.css')}}">
    <link id="skin-default" rel="stylesheet" href="{{asset('seller/assets/css/theme.css')}}">
    <link rel="stylesheet" href="/resources/demos/style.css">
</head>

<body class="bg-white" onload="printPromot()">
    <div class="nk-block">
        <div class="invoice invoice-print">
            <div class="invoice-wrap">
                <div class="invoice-brand text-center">
                    <img src="./images/logo-dark.png" srcset="./images/logo-dark2x.png 2x" alt="">
                </div>
                <div class="invoice-head">
                    <div class="invoice-contact">
                        <span class="overline-title">Invoice To</span>
                        <div class="invoice-contact-info">
                            <h4 class="title">{{$invoices->user->name}}</h4>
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
                </div><!-- .invoice-head -->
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
                                    <td>$ {{ number_format($invoices->total_product_price) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="4"></td>
                                    <td colspan="1">Delivery fee</td>
                                    <td>$ {{ number_format($invoices->shipping_negotiate_amount) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="4"></td>
                                    <td colspan="1">Grand Total</td>
                                    <td>$ {{ number_format($invoices->total_product_price + $invoices->shipping_negotiate_amount) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="4"></td>
                                    <td colspan="1">Advance Payment</td>
                                    <td>$ {{ number_format($invoices->advance_payment) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="4"></td>
                                    <td colspan="1">Due Payment</td>
                                    <td>$ {{ number_format($invoices->due_payment) }}</td>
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
                                    <td>$ {{ number_format($invoices->total_product_price) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="4"></td>
                                    <td colspan="1">Delivery fee</td>
                                    <td>$ {{ number_format($invoices->shipping_negotiate_amount) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="4"></td>
                                    <td colspan="1">Grand Total</td>
                                    <td>$ {{ number_format($invoices->total_product_price + $invoices->shipping_negotiate_amount) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="4"></td>
                                    <td colspan="1">Advance Payment</td>
                                    <td>$ {{ number_format($invoices->advance_payment) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="4"></td>
                                    <td colspan="1">Due Payment</td>
                                    <td>$ {{ number_format($invoices->due_payment) }}</td>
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
                                    <td>$ {{ number_format($invoices->total_product_price) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="4"></td>
                                    <td colspan="1">Delivery fee</td>
                                    <td>$ {{ number_format($invoices->shipping_negotiate_amount) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="4"></td>
                                    <td colspan="1">Grand Total</td>
                                    <td>$ {{ number_format($invoices->total_product_price + $invoices->shipping_negotiate_amount) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="4"></td>
                                    <td colspan="1">Advance Payment</td>
                                    <td>$ {{ number_format($invoices->advance_payment) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="4"></td>
                                    <td colspan="1">Due Payment</td>
                                    <td>$ {{ number_format($invoices->due_payment) }}</td>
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
    <script>
        function printPromot() {
            window.print();
        }
    </script>
</body>

</html>
