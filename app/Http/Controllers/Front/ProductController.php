<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Attributes;
use App\Models\Product;
use App\Models\ProductPriceRange;
use App\Models\Rating;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function details($id){

        $d_id = decrypt($id);

        $product = Product::with(['attributes', 'priceRanges', 'category', 'subCategory', 'user'])->find($d_id);
        // dd($product);
        $data['related_products'] = Product::where('category_id','=', $product->category->id)->where('id', '!=', $product->id)
        ->orderBy('id','DESC')->limit(5)->get();

        //rating display
        $data['ratings'] = Rating::with('users')
            ->where('product_id',$d_id)->orderBy('id','DESC')
            ->limit(6)->get();

        //All-rating display with modal
        $data['AllRatings'] = Rating::with('users')
            ->where('product_id',$d_id)->orderBy('id','DESC')
            ->get();
        //get avarage rating of product

        $ratingSum = Rating::where('product_id',$d_id)->sum('rating');
        $ratingCount = Rating::where('product_id',$d_id)->count();

        if ($ratingCount>0){
            $avarageRating = round($ratingSum/$ratingCount,2);
            $avarageStarRating = round($ratingSum/$ratingCount);
        }else{
            $avarageRating = 0;
            $avarageStarRating = 0;
        }

        return view('front.product.details',$data, compact('avarageStarRating','avarageRating','ratingCount','product'));
    }



    public function updateQuantity(Request $request)
    {
        $productId = $request->input('product_id');
        $quantities = $request->input('quantities');

        // Retrieve the product and its attributes
        $product = Product::with('attributes')->find($productId);

        // Retrieve the product and its attributes
        $product = Product::with('attributes', 'priceRanges')->find($productId);

        // Check if the product has attributes
        if ($product->attributes->count() > 0) {
            // If the product has attributes, check the attribute stock
            foreach ($product->attributes as $attribute) {
                if (isset($quantities[$attribute->id]) && $quantities[$attribute->id] > $attribute->attributes_stock) {
                    return response()->json(['error' => 'Requested quantity exceeds available stock for the selected attribute.'], 422);
                }
            }
        } else {
            // If the product has no attributes, check the product stock
            if ($product->stock < array_sum($quantities)) {
                return response()->json(['error' => 'Requested quantity exceeds available stock for the product.'], 422);
            }
        }

        // Initialize the total price
        $totalPrice = 0;

        // If $quantities is a string, convert it to an array before using array_sum
        $sumQuantities = array_sum($quantities);

        // Check if the requested quantity is greater than or equal to the order_min_quantity
        if ($sumQuantities >= $product->order_min_quantity) {
            foreach ($product->priceRanges as $priceRange) {
                if ($priceRange->selector_range === '>=' && $sumQuantities >= $priceRange->max_quantity_range) {
                    $totalPrice = $priceRange->price_range * $sumQuantities;
                    break; // If the condition is met, no need to continue the loop
                } elseif ($priceRange->selector_range === '-' &&
                    $priceRange->min_quantity_range <= $sumQuantities &&
                    ($priceRange->max_quantity_range === null || $priceRange->max_quantity_range >= $sumQuantities)
                ) {
                    $totalPrice = $priceRange->price_range * $sumQuantities;
                    break; // If the condition is met, no need to continue the loop
                }
            }
        }

        // If the total price is still 0, calculate based on attributes price
        if ($totalPrice === 0) {
            foreach ($product->attributes as $attribute) {
                if (isset($quantities[$attribute->id])) {
                    $totalPrice += $attribute->attributes_price * $quantities[$attribute->id];
                }
            }
        }

        // If the total price is still 0, calculate based on regular price
        if ($totalPrice === 0) {
            $regularPrice = $product->product_regular_price;
            $totalPrice = $regularPrice * $sumQuantities;
        }


        // Return the total price as part of the response
        return response()->json(['totalPrice' => $totalPrice]);
    }

}
