@extends('seller.layouts.master')

@section('content')

    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="components-preview wide-md mx-auto">
                        <br>
                        <div class="nk-block nk-block-lg">
                            <div class="col-lg-8">
                                <div class="card">
                                    @if(session('success'))
                                        <div class="alert alert-danger">
                                            {{ session()->get('success') }}
                                        </div>
                                    @endif
                                    <div class="card-inner">
                                        <form action="{{ route('request.order.invoice', encrypt($orderRequest->id)) }}" method="get" class="gy-3" enctype="multipart/form-data">
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="product_stock" class="form-label">@lang('public.client_shipping_country')</label>
                                                            <input type="text" disabled class="form-control" name="shipping_country" id="shipping_country" value="{{ $orderRequest->shipping_country }}" placeholder="@lang('public.enter_shipping_charge')">
                                                            @error('shipping_country')<i class="text-danger">{{ $message }}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="product_stock" class="form-label">@lang('public.set_shipping_charge')</label>
                                                            <input type="text" class="form-control" name="shipping_charge" id="shipping_charge" value="" placeholder="@lang('public.enter_shipping_charge')">
                                                            @error('shipping_charge')<i class="text-danger">{{ $message }}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3">
                                                <div class="col-lg-10">
                                                    <div class="form-group mt-2">
                                                        <button type="submit" class="btn btn-lg btn-primary">@lang('public.submit')</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div><!-- card -->
                            </div>
                        </div><!-- .nk-block -->
                    </div><!-- .components-preview -->
                </div>
            </div>
        </div>
    </div>
    <!-- content @e -->

@endsection

<script
    src="https://code.jquery.com/jquery-3.6.0.js"
    integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk="
    crossorigin="anonymous">

</script>

<script type="text/javascript">

    $(document).ready(function() {

        $("#add-more").click(function(){
            var html = $(".copy").html();
            $(".after-add-more").after(html);
        });

        $("body").on("click",".remove",function(){
            $(this).parents(".control-group").remove();
        });

    });

</script>
