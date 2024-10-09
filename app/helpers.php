<?php

use App\Models\Cart;

function cartCount(){
    $session_id = \Illuminate\Support\Facades\Session::get('session_id');
    $cartItem = Cart::where('session_id',$session_id)->count();

    return $cartItem;
}

function getCartCount() {
    return response()->json(['count' => cartCount()]);
}

?>
