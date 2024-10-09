@extends('seller.layouts.master')

@section('content')

    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="components-preview wide-md mx-auto">
                        <div class="nk-block nk-block-lg">
                            <div class="nk-block-head">
                                <div class="nk-block-head-content">
                                    <h4 class="nk-block-title">@lang('public.product_list')</h4>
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
                                    <table class="datatable-init nk-tb-list nk-tb-ulist" data-auto-responsive="false">
                                        <thead>
                                        <tr class="nk-tb-item nk-tb-head">
                                            <th class="nk-tb-col"><span class="sub-text">@lang('public.product_name')</span></th>
                                            <th class="nk-tb-col tb-col-mb"><span class="sub-text">@lang('public.category_name')</span></th>
                                            <th class="nk-tb-col tb-col-md"><span class="sub-text">@lang('public.sub_category_name')</span></th>
                                            <th class="nk-tb-col tb-col-lg"><span class="sub-text">@lang('public.price')</span></th>
                                            <th class="nk-tb-col tb-col-lg"><span class="sub-text">@lang('public.stock')</span></th>
                                            <th class="nk-tb-col tb-col-lg"><span class="sub-text">@lang('public.image')</span></th>
                                            <th class="nk-tb-col nk-tb-col-tools text-right"></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($products as $key=>$product )
                                        <tr class="nk-tb-item">
                                            <td class="nk-tb-col">
                                                <div class="user-card">
                                                    <div class="user-info">
                                                        <span class="tb-lead">{{ $product->product_name }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="nk-tb-col tb-col-mb" data-order="35040.34">
                                                <span>{{ $product->category->category_name }}</span>
                                            </td>
                                            @if (isset($product->subCategory->sub_cat_name))
                                            <td class="nk-tb-col tb-col-md">
                                                <span>{{ $product->subCategory->sub_cat_name }}</span>
                                            </td>
                                            @else
                                            <td class="nk-tb-col tb-col-md">
                                                <span>@lang('public.none')</span>
                                            </td>
                                            @endif
                                            <td class="nk-tb-col tb-col-lg" data-order="Email Verified - Kyc Unverified">
                                                <span>{{ $product->product_regular_price }}</span>
                                            </td>
                                            <td class="nk-tb-col tb-col-lg">
                                                <span>{{ $product->stock }}</span>
                                            </td>
                                            <td class="nk-tb-col tb-col-lg">
                                                <img src="{{ asset('images/products/'. $product->product_thumbnail_image) }}" class="img-fluid" alt="" style="height: 20px; width: 20px;">
                                            </td>
                                            <td class="nk-tb-col nk-tb-col-tools">
                                                <ul class="nk-tb-actions gx-1">
                                                    <li>
                                                        <div class="drodown">
                                                            <a href="#" class="dropdown-toggle btn btn-icon btn-trigger" data-toggle="dropdown"><em class="icon ni ni-more-h"></em></a>
                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                <ul class="link-list-opt no-bdr">
                                                                    <li><a href="{{ route('seller.product.details', encrypt($product->id)) }}"><em class="icon ni ni-eye"></em><span>@lang('public.view_product')</span></a></li>
                                                                    <li><a href="{{ route('seller.products.edit', encrypt($product->id)) }}"><em class="icon ni ni-edit"></em><span>@lang('public.edit_product')</span></a></li>
                                                                    <li><a href="{{ route('seller.products.delete', encrypt($product->id)) }}"  onclick="return confirm('@lang('public.confirm_delete')')"><em class="icon ni ni-eye"></em><span>@lang('public.delete_product')</span></a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </td>
                                        </tr><!-- .nk-tb-item  -->
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div><!-- .card-preview -->
                        </div> <!-- nk-block -->

                    </div><!-- .components-preview -->
                </div>
            </div>
        </div>
    </div>
    <!-- content @e -->

@endsection

<script>
    import App from "../../../../public/js/app";
    export default {
        components: {App}
    }
</script>
