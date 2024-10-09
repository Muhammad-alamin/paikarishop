<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function cart(Request $request)
    {
        $session_id = Session::get('session_id');
        $userCart = DB::table('carts')->where(['session_id' => $session_id])->get();

        foreach ($userCart as $key => $product) {
            $productDetails = DB::table('products')->where(['id' => $product->product_id])->first();
            $userCart[$key]->id = $product->id;
            $userCart[$key]->image = $productDetails->product_thumbnail_image;
            $userCart[$key]->product_name = $productDetails->product_name;
            $userCart[$key]->total_product_price = $product->total_product_price;
        }

        return view('front.cartDetails', ['carts' => $userCart]);
    }

    public function delete($id)
    {
        $session_id = Session::get('session_id');
        DB::table('carts')->where(['id' => $id, 'session_id' => $session_id])->delete();

        Toastr::error('Item removed from cart successfully', 'Error', ["positionClass" => "toast-top-right"]);
        return redirect()->back();
    }


}
