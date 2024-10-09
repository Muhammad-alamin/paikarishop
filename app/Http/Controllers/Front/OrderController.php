<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Mail\VendorOrderRequestNotification;
use Illuminate\Http\Request;
use App\Models\OrderRequest;
use App\Models\ProductPriceRange;
use App\Models\Attributes;
use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
class OrderController extends Controller
{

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
            $orderRequest->customer_id = auth()->user()->id;
            $orderRequest->shipping_country = $request->country;
            $orderRequest->shipping_negotiate_amount = $request->request_shipping_amount;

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
                    // Return the order request ID in the response
                    return response()->json(['success' => 'Order request submitted successfully', 'orderRequestId' => $orderRequest->id]);                }

        }
        else{
            return redirect()->route('login');
        }

    }

    //add-to-cart

    public function addToCart(Request $request){
        // Save the request data in the orderrequest table

        $session_id = Session::get('session_id');

        if (empty($session_id)){
            $session_id = Str::random(40);
            Session::put('session_id',$session_id);
        }

        $countProducts = DB::table('carts')->where(['product_id'=>$request->product_id,'session_id'=>$session_id])->count();

        if($countProducts>0){
            return response()->json(['error' => 'Product already exists in cart']);
            // return redirect()->back();
        }
        else{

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

                $orderRequest = new Cart();
                $orderRequest->product_name = $request->product_name;
                $orderRequest->product_id = $request->product_id;
                $orderRequest->category_id = $request->category_id;
                $orderRequest->sub_category_id = $request->sub_category_id;
                $orderRequest->vendor_id = $request->vendor_id;
                $orderRequest->pro_sku = $request->sku;
                $orderRequest->pro_code = $request->product_code;
                $orderRequest->customer_id = auth()->user()->id;
                $orderRequest->shipping_country = $request->country;
                $orderRequest->shipping_negotiate_amount = $request->request_shipping_amount;
                $orderRequest->session_id = $session_id;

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
                        // Return the order request ID in the response
                        return response()->json(['success' => '', 'orderRequestId' => $orderRequest->id]);
                    }

            }
            else{
                return redirect()->route('login');
            }

        }

    }



}
