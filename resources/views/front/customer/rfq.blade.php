@extends('front.layouts.master')
@section('content')

@include('front.accountBreadCum')

<!--  dashboard section start -->
<section class="dashboard-section section-b-space user-dashboard-section">
    <div class="container">
        <div class="row">
            @include('front.accountNav')
            <div class="col-lg-9">
                <div class="faq-content tab-content" id="top-tabContent">
                    <div class="tab-pane fade show active" id="info">
                        <div class="counter-section">
                            <div class="box-account box-info">
                                <div class="box-head">
                                    <h4>@lang('public.create_rfq')</h4>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="box">
                                            <div class="box-content">
                                                <form action="{{ route('rfq.store') }}" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="form-group">
                                                        <label for="product_name">@lang('public.product_name')</label>
                                                        <input type="text" class="form-control" id="product_name" name="product_name_rfq" placeholder="@lang('public.product_name_placeholder')">
                                                        @error('product_name_rfq')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="product_form">@lang('public.product_form')</label>
                                                        <select class="form-control" id="product_form" name="product_form_rfq">
                                                            @foreach ([
                                                                'Piece', 'Pair', 'Set', 'Bundle', 'Box', 'Kit', 'Case', 'Dozen', 'Pack',
                                                                'Carton', 'Batch', 'Barrel', 'Gallon', 'Ream', 'Roll', 'Case pack', 'Pallet', 'Hundredweight'
                                                            ] as $option)
                                                            <option value="{{ $option }}">{{ $option }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('product_form_rfq')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="product_quantity">@lang('public.product_quantity')</label>
                                                        <input type="text" class="form-control" id="product_quantity" name="product_quantity_rfq" placeholder="@lang('public.sourcing_quantity')">
                                                        @error('product_quantity_rfq')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="product_description">@lang('public.detailed_requirements')</label>
                                                        <textarea class="form-control" id="product_description" rows="5" name="product_description_rfq" placeholder="@lang('public.detailed_requirements_placeholder')"></textarea>
                                                        @error('product_description_rfq')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="product_file">@lang('public.attachment_optional')</label>
                                                        <input type="file" class="form-control" id="product_file" name="product_file_rfq">
                                                        @error('product_file_rfq')<span class="text-danger">{{ $message }}</span>@enderror
                                                    </div>
                                                    <button type="submit" class="btn btn-primary">@lang('public.submit_rfq')</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--  dashboard section end -->



@endsection


