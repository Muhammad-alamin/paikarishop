@extends('front.layouts.master')
@section('content')

<style>
    /* Add this CSS to your main stylesheet or inside a <style> block in your Blade template */

.table-responsive {
    overflow-x: auto;
}

@media (max-width: 767.98px) {
    .table.cart-table thead {
        display: none;
    }
    .table.cart-table tbody tr {
        display: flex;
        flex-direction: row;
        flex-wrap: nowrap;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;

    }
    .table.cart-table tbody tr td {
        display: block;
        flex: 1;
        text-align: center;
        border: none !important;
        border-style: none !important;
    }
    .table.cart-table tbody tr td img {
        max-width: 50px;
        height: auto;
    }
    .table.cart-table tbody tr td:before {
        display: none;
    }
    .table.cart-table tbody tr td h2 {
        font-size: 1rem;
        margin: 0;
    }
}

</style>
<!-- breadcrumb start -->
<div class="breadcrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <div class="page-title">
                    <h2>@lang('public.cart')</h2>
                </div>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">@lang('public.home')</a></li>
                        <li class="breadcrumb-item active">@lang('public.cart')</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb End -->

<!-- Flash Messages -->
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<!--section start-->
<section class="cart-section section-b-space">
    <div class="container">
        @if(count($carts) > 0)
            <div class="row">
                <div class="col-sm-12">
                    <div class="table-responsive">
                        <table class="table cart-table">
                            <thead>
                                <tr class="table-head">
                                    <th scope="col">@lang('public.image')</th>
                                    <th scope="col">@lang('public.product_name')</th>
                                    <th scope="col">@lang('public.price')</th>
                                    <th scope="col">@lang('public.action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($carts as $cart)
                                    <tr>
                                        <td data-title="@lang('public.image')">
                                            <a href="{{ route('front.product.details', encrypt($cart->id)) }}">
                                                <img src="{{ asset('images/products/' . $cart->image) }}" alt="{{ $cart->product_name }}">
                                            </a>
                                        </td>
                                        <td data-title="@lang('public.product_name')">
                                            <a href="{{ route('front.product.details', encrypt($cart->id)) }}">{{ $cart->product_name }}</a>
                                        </td>
                                        <td data-title="@lang('public.price')">
                                            <h2 class="cart-price">${{ number_format($cart->total_product_price, 2) }}</h2>
                                        </td>
                                        <td data-title="@lang('public.action')">
                                            <form action="{{ route('cart.delete', $cart->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link"><i class="ti-close"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <table class="table cart-table">
                        <tfoot>
                            <tr>
                                <td>@lang('public.total_price') :</td>
                                <td>
                                    <h2 id="total-price">${{ number_format($carts->sum('total_product_price'), 2) }}</h2>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="row cart-buttons">
                <div class="col-6">
                    <a href="{{ route('front.shop') }}" class="btn btn-solid">@lang('public.continue_shopping')</a>
                </div>
                <div class="col-6">
                    <a href="{{ route('cartPayment') }}" class="btn btn-solid">@lang('public.check_out')</a>
                </div>
            </div>
        @else
            <div class="page-content mb-10 pb-2">
                <div class="container">
                    <div class="text-center" style="text-align: center; justify-items: center">
                        <h4 class="text-danger text-center font-size-lg">@lang('public.cart_empty')</h4>
                        <br>
                        <a class="button text-center btn btn-rounded btn-dark" href="{{ route('front.shop') }}">
                            @lang('public.continue_shopping')
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
<!--section end-->
@endsection
