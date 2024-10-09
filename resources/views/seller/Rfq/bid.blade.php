@extends('seller.layouts.master')

@section('content')
<br>
    <!-- content @s -->
<div class="nk-content ">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="components-preview wide-md mx-auto">
                    <div class="nk-block nk-block-lg">
                        <div class="col-lg-8">
                            <div class="card">
                                @if(session('success'))
                                    <div class="alert alert-danger">
                                        {{ session('success') }}
                                    </div>
                                @endif
                                <div class="card-inner">
                                    <form action="{{ route('seller.bid.store') }}" method="post" class="gy-3" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-3 align-center">
                                            <div class="col-lg-10">
                                                <div class="form-group">
                                                    <label class="form-label">@lang('public.bid_this_quotation_with_your_product')</label>
                                                    <div class="form-control-wrap ">
                                                        <div class="form-control-select">
                                                            <select class="form-control" id="default-06" name="product_id" id="product_id">
                                                                <option selected disabled>@lang('public.select_product')</option>
                                                                @foreach($products as $key=>$product)
                                                                    <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                                                                @endforeach
                                                            </select>
                                                            @error('product_id')<i class="text-danger">{{ $message }}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <input type="hidden" name="rfq_id" value="{{ $rfqs->id }}">
                                        <input type="hidden" name="customer_id" value="{{ $rfqs->customer_id }}">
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
