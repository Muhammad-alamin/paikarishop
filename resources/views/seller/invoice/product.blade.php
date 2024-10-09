@extends('seller.layouts.master')

@section('content')

    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="components-preview wide-md mx-auto">
                        <div class="nk-block nk-block-lg">
                            <br>
                            <br>
                            <div class="nk-block-between g-3">
                                <div class="nk-block-head-content">
                                    <h3 class="nk-block-title page-title">@lang('public.product_list')</h3>
                                </div>
                                <div class="nk-block-head-content">
                                    <a href="{{ route('selller.create.custom.invoice')}}" class="btn btn-wider btn-primary"><span>@lang('public.create_custom_invoice')</span><em class="icon ni ni-arrow-right"></em></a>
                                </div>
                            </div>
                            <br>
                            <div class="card card-preview">
                                <div class="card-inner">
                                    <table class="datatable-init nk-tb-list nk-tb-ulist" data-auto-responsive="false">
                                        <thead>
                                        <tr class="nk-tb-item nk-tb-head">
                                            <th class="nk-tb-col"><span class="sub-text">@lang('public.product_name')</span></th>
                                            <th class="nk-tb-col tb-col-mb"><span class="sub-text">@lang('public.category_name')</span></th>
                                            <th class="nk-tb-col tb-col-md"><span class="sub-text">@lang('public.brand_name')</span></th>
                                            <th class="nk-tb-col tb-col-lg"><span class="sub-text">@lang('public.price')</span></th>
                                            <th class="nk-tb-col tb-col-lg"><span class="sub-text">@lang('public.stock')</span></th>
                                            <th class="nk-tb-col tb-col-lg"><span class="sub-text">@lang('public.image')</span></th>
                                            <th class="nk-tb-col nk-tb-col-tools text-right">
                                            </th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($products as $key=>$product )
                                        <tr class="nk-tb-item">
                                            <td class="nk-tb-col">
                                                <div class="user-card">
                                                    <div class="user-info">
                                                        <span class="tb-lead">{{$product->product_name}}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="nk-tb-col tb-col-mb" data-order="35040.34">
                                                <span>{{$product->category->category_name}}</span>
                                            </td>
                                            <td class="nk-tb-col tb-col-md">
                                                <span>{{$product->subCategory->sub_cat_name}}</span>
                                            </td>
                                            <td class="nk-tb-col tb-col-lg" data-order="Email Verified - Kyc Unverified">
                                                <span>{{$product->product_regular_price}}</span>
                                            </td>
                                            <td class="nk-tb-col tb-col-lg">
                                                <span>{{$product->stock}}</span>
                                            </td>
                                            <td class="nk-tb-col tb-col-lg">
                                                    <img src="{{asset('images/products/'. $product->product_thumbnail_image)}}" class="img-fluid" alt="" style="height: 20px; width: 20px;">
                                            </td>
                                                <td class="nk-tb-col nk-tb-col-tools">
                                                    <ul class="nk-tb-actions gx-1">
                                                        <li>
                                                            <div class="drodown">
                                                                <a href="#" class="dropdown-toggle btn btn-icon btn-trigger" data-toggle="dropdown"><em class="icon ni ni-more-h"></em></a>
                                                                <div class="dropdown-menu dropdown-menu-right">
                                                                    <ul class="link-list-opt no-bdr">
                                                                        {{-- <li><a href="{{route('admin.add.attributes',$product->id)}}"><em class="icon ni ni-eye"></em><span>@lang('public.add_attributes')</span></a></li> --}}
                                                                        <li><a href="{{route('request.order.details',encrypt($product->id))}}"><em class="icon ni ni-eye"></em><span>@lang('public.create_invoice')</span></a></li>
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
