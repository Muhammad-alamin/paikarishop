<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Mail\OrderCanceled;
use App\Mail\OrderShipped;
use App\Mail\SendOrderRequestToCustomer;
use App\Mail\VendorOrderRequestNotification;
use App\Models\Attributes;
use App\Models\Order;
use App\Models\OrderRequest;
use App\Models\Product;
use App\Models\ProductPriceRange;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function index(){

       $orderRequest =  OrderRequest::with(['category', 'subCategory', 'user','products'])
        ->where('vendor_id', auth()->user()->id)->get();

        return view('seller.orderRequest.index', compact('orderRequest'));
    }

    public function details($id){
          $d_id = decrypt($id);
        //   $details = DB::table('order_requests')
        //     ->join('users','order_requests.customer_id', 'users.id')
        //     ->join('categories','order_requests.category_id', 'categories.id')
        //     ->join('parent_sub_categories','order_requests.sub_category_id', 'parent_sub_categories.id')
        //     ->join('products','order_requests.product_id', 'products.id')
        //     ->select('categories.category_name','parent_sub_categories.sub_cat_name','users.name','products.*','order_requests.*')
        //     ->where('order_requests.id',$d_id)
        //     ->first();
        $product = Product::with(['attributes', 'priceRanges', 'category', 'subCategory', 'user'])->find($d_id);
        $customers = User::where('role_as', null)->get();
            // dd($details);
        return view('seller.orderRequest.details', compact('product','customers'));
    }

    public function updateShipping(Request $request, $id){
        $d_id = decrypt($id);
        $orderRequest = OrderRequest::find($d_id);

        return view('seller.orderRequest.shipping',compact('orderRequest'));
    }

    public function createInvoice(Request $request, $id)
    {
        $d_id = decrypt($id);
        if(isset($request->shipping_charge)){
            $orderRequest = OrderRequest::find($d_id);
            $orderRequest->shipping_negotiate_amount = $request->shipping_charge;
            $orderRequest->save();
        }

        $invoices = OrderRequest::with(['category', 'subCategory', 'user', 'products'])
            ->where('vendor_id', auth()->user()->id)->where('id', $d_id)->first();
        $eachProductPrices = json_decode($invoices->each_product_price, true);

        return view('seller.orderRequest.invoice', compact('invoices', 'eachProductPrices'));
    }

    public function invoicePrint($id)
    {
        $d_id = decrypt($id);

        // Use first() to retrieve a single model instance
        $data['invoices'] = OrderRequest::with(['user','customer'])->where('id', $d_id)->first();

        return view('seller.orderRequest.invoicePrint', $data);
    }

    public function sendInvoice($id){
        $d_id = decrypt($id);
        $orderRequest = OrderRequest::with('user')->find($d_id);
        $orderRequest->status = 'Send';
        $orderRequest->save();
        Mail::to($orderRequest->customer->email)->send(new SendOrderRequestToCustomer($orderRequest));
        session()->flash('success', 'Invoice Send Successfully');
        return redirect()->route('request.order.list');
    }

    public function orderList()
    {
        $data ['orders'] =  Order::with(['category', 'subCategory', 'vendor','customer','products'])
        ->where('vendor_id', auth()->user()->id)->where('status','!=','Pending')->get();
        return view('seller.order.index',$data);
    }

    public function showDetails($id)
    {
        $d_id = decrypt($id);

        $invoices = Order::with(['category', 'subCategory', 'vendor','customer', 'products'])
        ->where('vendor_id', auth()->user()->id)->where('id', $d_id)->first();

        $eachProductPrices = json_decode($invoices->each_product_price, true);

        return view('seller.order.invoice', compact('invoices', 'eachProductPrices'));
    }

    public function change_status($order_id,$order_status){
        $order = Order::with('customer')->findOrFail($order_id);
        $order->status = $order_status;
        $order->save();
        if ($order_status == Order::STATUS_SHIPPED){
            Mail::to($order->customer->email)->send(new OrderShipped($order));

        }
        if($order_status == Order::STATUS_CANCELED){
            Mail::to($order->customer->email)->send(new OrderCanceled($order));
        }
        session()->flash('success', 'Order Status Changed Successfully');
        return redirect()->route('vendor.order.index');

    }


    public function requestOrder(Request $request){
        // Save the request data in the orderrequest table
        if(Auth::check()){
            $product = Product::with('attributes')->find($request->product_id);

            if ($product->attributes->isNotEmpty()) {
                $quantities = json_decode($request->quantities, true);
                $totalQuantity = array_sum($quantities);

                foreach ($product->attributes as $attribute) {
                    if (isset($quantities[$attribute->id]) && $quantities[$attribute->id] > $attribute->attributes_stock) {
                        return response()->json(['error' => 'Requested quantity exceeds available stock for the selected attribute.'], 422);

                    }
                }
            } else {
                $productStock = $product->stock;
                $quantities = json_decode($request->quantities, true);
                $totalQuantity = array_sum($quantities);
                if ($totalQuantity > $productStock) {
                    return response()->json(['error' => 'Requested quantity exceeds available product stock.'], 422);

                }
            }

            $orderRequest = new OrderRequest();
            $orderRequest->product_name = $request->product_name;
            $orderRequest->product_id = $request->product_id;
            $orderRequest->category_id = $request->category_id;
            $orderRequest->sub_category_id = $request->sub_category_id;
            $orderRequest->vendor_id = $request->vendor_id;
            $orderRequest->pro_sku = $request->sku;
            $orderRequest->pro_code = $request->product_code;
            $orderRequest->customer_id = $request->customer_id;
            $orderRequest->shipping_country = $request->country;
            $orderRequest->shipping_negotiate_amount = $request->shipping_amount;

            // Get the product price based on product regular price if product_price_ranges data does not exist
            $productPrice = ProductPriceRange::where('product_id', $request->product_id)->first();
            $product = Product::find($request->product_id);

            // dd($productPrice, $product);
            $attributesPrice = 0;

                // Calculate the total quantity for the product ID
                $quantities = json_decode($request->quantities, true);
                $totalQuantity = array_sum($quantities);
                $attributeIds = array_keys($quantities);

                // Check if the request quantity meets the order_min_quantity condition
                if ($totalQuantity < $product->order_min_quantity) {
                    return response()->json(['error' => 'Upgrade your quantity.'], 422);
                }
                else
                {
                    $productPriceRange = ProductPriceRange::where('product_id', $request->product_id)
                    ->where(function ($query) use ($totalQuantity) {
                        $query->where(function ($query) use ($totalQuantity) {
                            $query->where('selector_range', '-')
                                ->where('min_quantity_range', '<=', $totalQuantity)
                                ->where('max_quantity_range', '>=', $totalQuantity);
                        })->orWhere(function ($query) use ($totalQuantity) {
                            $query->where('selector_range', '>=')
                                ->where('max_quantity_range', '<=', $totalQuantity);
                        });
                    })
                    ->first();

                    // dd($productPriceRange);


                    // Check if product_price_ranges data exists
                    if ($productPriceRange) {

                        if ($productPriceRange->selector_range === '-' && $productPriceRange->min_quantity_range <= $totalQuantity && $totalQuantity <= $productPriceRange->max_quantity_range) {
                            $eachProductPrices = [];
                            foreach ($attributeIds as $attributeId) {
                                $eachProductPrices[$attributeId] = $productPriceRange->price_range;
                            }

                            $totalProductPrice = $productPriceRange->price_range * $totalQuantity;
                            $orderRequest->each_product_price = json_encode($eachProductPrices);
                            $orderRequest->total_product_price = $totalProductPrice;
                            $orderRequest->total_product_quantity = json_encode($quantities);
                            $orderRequest->attribute_id = json_encode($attributeIds);
                        }
                        elseif($productPriceRange->selector_range === '>=' && $productPriceRange->min_quantity_range === null && $totalQuantity >= $productPriceRange->max_quantity_range)
                        {
                            $eachProductPrices = [];
                            foreach ($attributeIds as $attributeId) {
                                $eachProductPrices[$attributeId] = $productPriceRange->price_range;
                            }

                            $totalProductPrice = $productPriceRange->price_range * $totalQuantity;
                            $orderRequest->each_product_price = json_encode($eachProductPrices);
                            $orderRequest->total_product_price = $totalProductPrice;
                            $orderRequest->total_product_quantity = json_encode($quantities);
                            $orderRequest->attribute_id = json_encode($attributeIds);
                        }
                        else {
                            $attributes = Attributes::whereIn('id', $attributeIds)->get();
                            $attributePrices = [];
                            $totalProductPrice = 0;

                            foreach ($attributes as $attribute) {
                                $attributeId = $attribute->id;
                                $attributePrice = $attribute->attributes_price;
                                $quantity = $quantities[$attributeId];
                                $attributePrices[$attributeId] = $attributePrice;
                                $totalProductPrice += $attributePrice * $quantity;
                            }

                            $orderRequest->attribute_id = json_encode($attributeIds);
                            $orderRequest->total_product_quantity = json_encode($quantities);
                            $orderRequest->each_product_price = json_encode($attributePrices);
                            $orderRequest->total_product_price = $totalProductPrice;
                        }
                    } else {

                        $quantities = json_decode($request->quantities, true);
                        $totalQuantity = array_sum($quantities);
                        $attributeIds = array_keys($quantities);

                        $attributes = Attributes::whereIn('id', $attributeIds)->get();

                        if ($attributes->isEmpty() && !$productPrice) {
                            $quantities = json_decode($request->quantities, true);
                            $totalQuantity = array_sum($quantities);
                            $orderRequest->total_product_quantity = json_encode($quantities);
                            $orderRequest->each_product_price = json_encode($product->product_regular_price);
                            $orderRequest->total_product_price = $product->product_regular_price * $totalQuantity;
                        }
                        elseif($attributes->isEmpty() && !empty($productPrice)) {

                            $quantities = json_decode($request->quantities, true);
                            $totalQuantity = array_sum($quantities);
                            $orderRequest->total_product_quantity = json_encode($quantities);
                            $orderRequest->each_product_price = json_encode($product->product_regular_price);
                            $orderRequest->total_product_price = $product->product_regular_price * $totalQuantity;
                        }
                        else {
                            $attributePrices = [];
                            $totalProductPrice = 0;
                            foreach ($attributes as $attribute) {
                                $attributeId = $attribute->id;
                                $attributePrice = $attribute->attributes_price;
                                $quantity = $quantities[$attributeId];
                                $attributePrices[$attributeId] = $attributePrice;
                                $totalProductPrice += $attributePrice * $quantity;
                            }
                            $orderRequest->attribute_id = json_encode($attributeIds);
                            $orderRequest->total_product_quantity = json_encode($quantities);
                            $orderRequest->each_product_price = json_encode($attributePrices);
                            $orderRequest->total_product_price = $totalProductPrice;
                        }
                    }

                    $orderRequest->save();

                    $user = User::where('id',$orderRequest->vendor_id)->first();
                    // Send an email notification to the vendor
                    Mail::to($user->email)->send(new VendorOrderRequestNotification($orderRequest));
                    // Return a JSON response with the encrypted ID
                    return response()->json(['encrypted_id' => encrypt($orderRequest->id)]);
                }

        }
        else{
            return redirect()->route('login');
        }

    }


// public function saveInvoiceData(Request $request)
// {
//     // Assuming $request contains the Symfony\Component\HttpFoundation\InputBag data you provided
//     $requestData = $request->all();

//     // Save customer_id, vendor_id, shipping_country, shipping_amount, and total_amount
//     $orderRequest = new OrderRequest();
//     $orderRequest->customer_id = $requestData['customer_id'];
//     $orderRequest->vendor_id = auth()->user()->id;
//     $orderRequest->shipping_country = $requestData['shipping_country'];
//     $orderRequest->shipping_negotiate_amount = $requestData['shipping_amount'];
//     $orderRequest->total_product_price = $requestData['total_amount'] - $requestData['shipping_amount'];

//     // Save product_name as JSON
//     $orderRequest->product_name = json_encode(array_column($requestData['products'], 'product_name'));

//     // Convert each_product_quantity to JSON
//     $eachProductQuantity = array_column($requestData['products'], 'quantity', 'product_id');
//     $orderRequest->total_product_quantity = json_encode($eachProductQuantity);

//     // Convert each_product_price to JSON
//     $eachProductPrice = array_column($requestData['products'], 'price', 'product_id');
//     $orderRequest->each_product_price = json_encode($eachProductPrice);

//     // Save the order request
//     $orderRequest->save();

//     // Optionally, you can retrieve the saved order request
//     $savedOrder = OrderRequest::find($orderRequest->id);

//     // You can return a response or perform other actions as needed
//     return response()->json(['encrypted_id' => encrypt($orderRequest->id)]);
// }

    public function saveInvoiceData(Request $request)
    {
        // Assuming $request contains the Symfony\Component\HttpFoundation\InputBag data you provided
        $requestData = $request->all();

        // Save customer_id, vendor_id, shipping_country, shipping_amount, and total_amount
        $orderRequest = new OrderRequest();
        $orderRequest->customer_id = $requestData['customer_id'];
        $orderRequest->spilit_parchentage = $requestData['spilit_parchentage'];
        $orderRequest->message = $requestData['message'];
        $orderRequest->vendor_id = auth()->user()->id;
        $orderRequest->shipping_country = $requestData['shipping_country'];
        $orderRequest->shipping_negotiate_amount = $requestData['shipping_amount'];
        $orderRequest->total_product_price = $requestData['total_amount'] - $requestData['shipping_amount'];
        
        if(isset($requestData['spilit_parchentage'])){
            $orderRequest->advance_payment = $orderRequest->total_product_price * $requestData['spilit_parchentage']/100;
            $orderRequest->due_payment = $orderRequest->total_product_price - $orderRequest->advance_payment;
        }

        // Initialize arrays for quantity and price
        $totalProductQuantity = [];
        $eachProductPrice = [];

        // Iterate over products to fill quantity and price arrays
        foreach ($requestData['products'] as $product) {
            $productId = $product['product_id'] ?? $product['product_name'];
            $totalProductQuantity[$productId] = $product['quantity'];
            $eachProductPrice[$productId] = $product['price'];
        }

        // Convert each_product_quantity to JSON
        $orderRequest->total_product_quantity = json_encode($totalProductQuantity);

        // Convert each_product_price to JSON
        $orderRequest->each_product_price = json_encode($eachProductPrice);

        // Save product_name as JSON
        $orderRequest->product_name = json_encode(array_column($requestData['products'], 'product_name'));

        // Save the order request
        $orderRequest->save();

        // Optionally, you can retrieve the saved order request
        $savedOrder = OrderRequest::find($orderRequest->id);

        // You can return a response or perform other actions as needed
        return response()->json(['encrypted_id' => encrypt($orderRequest->id)]);
    }

}
