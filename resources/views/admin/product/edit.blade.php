@extends('admin.layouts.master')

@section('content')

    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="components-preview wide-md mx-auto">
                        <div class="nk-block nk-block-lg">
                            <form action="{{route('admin.products.update',encrypt($product->id))}}" method="POST" class="gy-3" enctype="multipart/form-data">
                                @csrf
                                <div class="col-lg-12">
                                    <div class="">
                                        <div class="card-inner">
                                            <div class="card-head">
                                                <h5 class="card-title">Edit Product</h5>
                                            </div>
                                                <div class="row g-4">
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label class="form-label">Category Name</label>
                                                            <div class="form-control-wrap ">
                                                                <div class="form-control-select">
                                                                    <select class="form-control" id="default-06" name="category_id" id="category_id">
                                                                        <option selected="" disabled="" >Select category</option>
                                                                        @foreach($categories as $key=>$category)
                                                                        <option  @if(old('category_id',isset($product)?$product->category_id:null)  == $category->id) selected @endif value="{{$category->id}}">{{$category->category_name}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                    @error('category_id')<i class="text-danger">{{$message}}</i>@enderror
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label class="form-label" for="default-06">Sub category Name</label>
                                                            <div class="form-control-wrap ">
                                                                <div class="form-control-select">
                                                                    <select class="form-control" name="parent_sub_cat" id="parent_sub_cat">
                                                                        <option  value="{{$product->subCategory->id}}">{{$product->subCategory->sub_cat_name}}</option>
                                                                    </select>
                                                                    @error('parent_sub_cat')<i class="text-danger">{{$message}}</i>@enderror
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <div class="form-control-wrap">
                                                                <label for="product_name" class="form-label">Product Name</label>
                                                                <input type="text" class="form-control" name="product_name" id="product_name" value="{{old('product_name', isset($product)?$product->product_name:null)}}" placeholder="Enter Product name">
                                                                @error('product_name')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <div class="form-control-wrap">
                                                                <label for="product_sku" class="form-label">Product SKU </label>
                                                                <input type="text" class="form-control" name="sku" id="sku" value="{{old('sku', isset($product)?$product->sku:null)}}" placeholder="Enter Product SKU">
                                                                @error('product_sku')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <div class="form-control-wrap">
                                                                <label for="product_code" class="form-label">Product Code</label>
                                                                <input type="text" class="form-control" name="product_code" id="product_code" value="{{old('product_code', isset($product)?$product->product_code:null)}}" placeholder="Enter product Code">
                                                                @error('product_code')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div class="form-group">
                                                            <div class="form-control-wrap">
                                                                <label for="product_description" class="form-label">Product Description</label>
                                                                <textarea class="form-control no-resize" name="product_description" id="product_description" placeholder="Enter product Description"> {{old('product_description', isset($product)?$product->product_description:null)}} </textarea>
                                                                @error('product_description')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label class="form-label">Buying Date</label>
                                                            <div class="form-control-wrap">
                                                                <div class="form-icon form-icon-left">
                                                                    <em class="icon ni ni-calendar"></em>
                                                                </div>
                                                                <input type="text" class="form-control date-picker" value="{{old('product_buying_date', isset($product)?$product->product_buying_date:null)}}" name="product_buying_date" data-date-format="dd-mm-yyyy">
                                                            </div>
                                                            <div class="form-note">Date format <code>dd-mm-yyyy</code></div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <div class="form-control-wrap">
                                                                <label for="product_regular_price" class="form-label">Product Regular Price ($)</label>
                                                                <input type="text" class="form-control" name="product_regular_price" id="product_regular_price" value="{{old('product_regular_price', isset($product)?$product->product_regular_price:null)}}" placeholder="Enter Product Regular price">
                                                                @error('product_regular_price')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <div class="form-control-wrap">
                                                                <label for="product_quantity" class="form-label">Product Stock </label>
                                                                <input type="text" class="form-control" name="stock" id="stock" value="{{old('stock', isset($product)?$product->stock:null)}}" placeholder="Enter Product stock">
                                                                @error('product_quantity')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <div style="display: flex; width: 100%;">
                                                                <div style="flex: 1;">
                                                                    <label for="productForm" class="form-label">Product Form</label>
                                                                    <select class="form-select form-control form-control-lg" name="product_form" id="productForm" data-search="on">
                                                                        <option value="Piece" {{ old('product_form', $product->product_form) == 'Piece' ? 'selected' : '' }}>Piece</option>
                                                                        <option value="Pair" {{ old('product_form', $product->product_form) == 'Pair' ? 'selected' : '' }}>Pair</option>
                                                                        <option value="Set" {{ old('product_form', $product->product_form) == 'Set' ? 'selected' : '' }}>Set</option>
                                                                        <option value="Bundle" {{ old('product_form', $product->product_form) == 'Bundle' ? 'selected' : '' }}>Bundle</option>
                                                                        <option value="Box" {{ old('product_form', $product->product_form) == 'Box' ? 'selected' : '' }}>Box</option>
                                                                        <option value="Kit" {{ old('product_form', $product->product_form) == 'Kit' ? 'selected' : '' }}>Kit</option>
                                                                        <option value="Case" {{ old('product_form', $product->product_form) == 'Case' ? 'selected' : '' }}>Case</option>
                                                                        <option value="Dozen" {{ old('product_form', $product->product_form) == 'Dozen' ? 'selected' : '' }}>Dozen</option>
                                                                        <option value="Pack" {{ old('product_form', $product->product_form) == 'Pack' ? 'selected' : '' }}>Pack</option>
                                                                        <option value="Carton" {{ old('product_form', $product->product_form) == 'Carton' ? 'selected' : '' }}>Carton</option>
                                                                        <option value="Batch" {{ old('product_form', $product->product_form) == 'Batch' ? 'selected' : '' }}>Batch</option>
                                                                        <option value="Barrel" {{ old('product_form', $product->product_form) == 'Barrel' ? 'selected' : '' }}>Barrel</option>
                                                                        <option value="Gallon" {{ old('product_form', $product->product_form) == 'Gallon' ? 'selected' : '' }}>Gallon</option>
                                                                        <option value="Ream" {{ old('product_form', $product->product_form) == 'Ream' ? 'selected' : '' }}>Ream</option>
                                                                        <option value="Roll" {{ old('product_form', $product->product_form) == 'Roll' ? 'selected' : '' }}>Roll</option>
                                                                        <option value="Case pack" {{ old('product_form', $product->product_form) == 'Case pack' ? 'selected' : '' }}>Case pack</option>
                                                                        <option value="Pallet" {{ old('product_form', $product->product_form) == 'Pallet' ? 'selected' : '' }}>Pallet</option>
                                                                        <option value="Hundredweight" {{ old('product_form', $product->product_form) == 'Hundredweight' ? 'selected' : '' }}>Hundredweight</option>
                                                                    </select>
                                                                </div>
                                                                <div style="flex: 1;">
                                                                    <label for="min_quantity" class="form-label">Product Minimum Order Quantity</label>
                                                                    <input type="text" class="form-control" name="order_min_quantity" id="order_min_quantity" value="{{old('order_min_quantity', isset($product)?$product->order_min_quantity:null)}}" placeholder="Set Minimum quantity of order">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-10">
                                                        <div class="form-group">
                                                            <div class="form-group">
                                                                <label for="product_status" class="form-label">Product Status</label>
                                                                <div class="form-check">
                                                                    <input type="radio" name="product_status" class="form-check-input" @if(old('product_status',isset($product)?$product->product_status:null)  == 'Active') checked @endif value="Active" id="Active">
                                                                    <label  for="active">Active</label>
                                                                </div>

                                                                <div class="form-check">
                                                                    <input type="radio" name="product_status" class="form-check-input" @if(old('product_status',isset($product)?$product->product_status:null)  == 'Inactive') checked @endif value="Inactive" id="Inactive">
                                                                    <label for="inactive">Inactive</label>
                                                                </div>
                                                                @error('product_status')<i class="text-danger">{{ $message }}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group">
                                                            <div class="form-check">
                                                                <input type="checkbox" name="featured_product" class="form-check-input" @if(old('featured_products',isset($product)?$product->featured_products:null)  == '1') checked @endif value="1" id="featured_product">
                                                                <label  for="featured_product">Fetured Product</label>
                                                                @error('featured_product')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group">
                                                            <div class="form-check">
                                                                <input type="checkbox" name="best_selling" class="form-check-input"  @if(old('best_selling_products',isset($product)?$product->best_selling_products:null)  == '1') checked @endif value="1" id="best_selling">
                                                                <label  for="best_selling">Best Selling</label>
                                                                @error('best_selling')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-group">
                                                            <div class="form-check">
                                                                <input type="checkbox" name="popular_product" class="form-check-input"  @if(old('popular_products',isset($product)?$product->popular_products:null)  == '1') checked @endif value="1" id="popular_product">
                                                                <label  for="popular_product">Popular Products</label>
                                                                @error('popular_product')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label class="form-label" for="default-06">Upload Thumbnail Image</label>
                                                            <div class="form-control-wrap">
                                                                <div class="custom-file">
                                                                    <input type="file" name="thumbnail_image" id="images" multiple class="custom-file-input" >
                                                                    <label class="custom-file-label" for="customFile">Choose file</label>
                                                                    @error('thumbnail_image')<i class="text-danger">{{$message}}</i>@enderror
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @if (isset($product))
                                                        <img src="{{asset('images/products/'. $product->product_thumbnail_image)}}" width="50px;">
                                                        @endif
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label class="form-label" for="default-06">Upload Multiple Product Image</label>
                                                            <div class="form-control-wrap">
                                                                <div class="custom-file">
                                                                    <input type="file" name="images[]" id="images" multiple class="custom-file-input" >
                                                                    <label class="custom-file-label" for="customFile">Choose file</label>
                                                                    @error('images')<i class="text-danger">{{$message}}</i>@enderror
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @php($images = json_decode($product->product_image))
                                                        @if(isset($images))
                                                        @foreach($images as $eachimage)
                                                        @if (isset($eachimage))
                                                            <img src="{{asset('images/products/'. $eachimage)}}" width="50px;">
                                                        @endif
                                                        @endforeach
                                                        @endif
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label class="form-label" for="default-06">Upload Product Vedio</label>
                                                            <div class="form-control-wrap">
                                                                <div class="custom-file">
                                                                    <input type="file" name="video" id="images" multiple class="custom-file-input" >
                                                                    <label class="custom-file-label" for="customFile">Choose file</label>
                                                                    @error('video')<i class="text-danger">{{$message}}</i>@enderror
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                        </div>
                                    </div><!-- card -->
                                </div>
                                <br>
                                <br>
                                <div class="col-lg-12">
                                    <div class="nk-block-head nk-block-head-sm">
                                        <div class="nk-block-between g-3">
                                            <div class="nk-block-head-content">
                                                <h3 class="nk-block-title page-title">Product Varient/ <strong class="text-primary small">(if you have)</strong></h3>
                                            </div>
                                        </div>
                                        <br>
                                    </div><!-- .nk-block-head -->
                                    <div class="profile-ud-list">
                                        <div class="profile-ud-item">
                                            <div class="field_wrapper">
                                                @if(isset($product->attributes) && count($product->attributes) > 0)
                                                    @foreach ($product->attributes as $attributes)
                                                            <div style="display: flex">
                                                                <input type="text" name="product_sku[]" value="{{ old('product_sku', $attributes->attributes_sku) }}" class="form-control" placeholder="SKU" style="width: 120px; margin-right: 5px;"/>
                                                                <input type="text" name="product_colour[]" value="{{ old('product_colour', $attributes->attributes_colour) }}" class="form-control" placeholder="Colour" style="width: 120px; margin-right: 5px;"/>
                                                                <input type="text" name="product_size[]" value="{{ old('product_size', $attributes->attributes_size) }}" class="form-control" placeholder="Size" style="width: 120px; margin-right: 5px;"/>
                                                                <input type="text" name="product_price[]" value="{{ old('product_price', $attributes->attributes_price) }}" class="form-control" placeholder="Price" style="width: 120px; margin-right: 5px;"/>
                                                                <input type="text" name="product_stock[]" value="{{ old('product_stock', $attributes->attributes_stock) }}" class="form-control" placeholder="Stock" style="width: 120px; margin-right: 5px;"/>
                                                                <a href="javascript:void(0);" class="add_button btn btn-success btn-sm" title="Add field">Add</a>
                                                            </div>
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <br>
                                <br>
                                <br>
                                <div class="col-lg-12">
                                <div class="nk-block-head nk-block-head-sm">
                                    <div class="nk-block-between g-3">
                                        <div class="nk-block-head-content">
                                            <h3 class="nk-block-title page-title">Whole Sale Price Range/ <strong class="text-primary small">(if you have)</strong></h3>
                                        </div>
                                    </div>
                                    <br>
                                </div><!-- .nk-block-head -->
                                <div class="profile-ud-list">
                                    <div class="profile-ud-item">
                                            <div class="field_range_wrapper">
                                                @if(isset($product->priceRanges) && count($product->priceRanges) > 0)
                                                    @foreach ($product->priceRanges as $priceRanges)
                                                    <div style="display: flex">
                                                        <input type="text" name="min_quantity_range[]" value="{{ old('min_quantity_range', $priceRanges->min_quantity_range) }}" class="form-control min-quantity" placeholder="Min Quantity" style="width: 120px; margin-right: 5px;" />
                                                        <select class=" form-control form-control-md range-selector" name="selector_range[]" id="selector_range" style="width: 150px; margin-right: 5px; padding:0px">
                                                            <option value="-" {{ old('selector_range', $priceRanges->selector_range) == '-' ? 'selected' : '' }} >To (-)</option>
                                                            <option value=">=" {{ old('selector_range', $priceRanges->selector_range) == '>=' ? 'selected' : '' }} >More than or equal (>=)</option>
                                                            <option value=">" {{ old('selector_range', $priceRanges->selector_range) == '>' ? 'selected' : '' }} >More than (>)</option>
                                                        </select>
                                                        <input type="text" name="max_quantity_range[]" value="{{ old('max_quantity_range', $priceRanges->max_quantity_range) }}" class="form-control" placeholder="Max Quantity" style="width: 120px; margin-right: 5px;" />
                                                        <input type="text" name="price_range[]" value="{{ old('price_range', $priceRanges->price_range) }}" class="form-control" placeholder="Price" style="width: 120px; margin-right: 5px;" />
                                                        <a href="javascript:void(0);" class="add_range_button btn btn-success btn-sm" title="Add field">Add</a>
                                                    </div>
                                                    @endforeach
                                                @endif
                                            </div>

                                            <div class="profile-ud wider">
                                                <div class="form-group mt-2">
                                                    <button type="submit" class="btn btn-lg btn-primary">Submit</button>
                                                </div>
                                            </div>
                                    </div>
                                </div>
                            </form>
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



<script type="text/javascript">
    $(document).ready(function(){
        var maxField = 10; //Input fields increment limitation
        var addButton = $('.add_button'); //Add button selector
        var wrapper = $('.field_wrapper'); //Input field wrapper
        var fieldHTML = '<div style="display: flex"><input type="text" name="product_sku[]"  value="" class="form-control" placeholder="SKU" style="width: 120px;margin-right: 5px; margin-top: 5px;"/><input type="text" name="product_colour[]"  value="" class="form-control" placeholder="Colour" style="width: 120px;margin-right: 5px; margin-top: 5px;"/><input type="text" name="product_size[]"  value="" class="form-control" placeholder="Size" style="width: 120px;margin-right: 5px; margin-top: 5px;"/><input type="text" name="product_price[]"  value="" class="form-control" placeholder="price" style="width: 120px; margin-right: 5px; margin-top: 5px;"/><input type="text" name="product_stock[]"  value="" class="form-control" placeholder="Stock" style="width: 120px;margin-right: 5px; margin-top: 5px;"/><a href="javascript:void(0);" class="remove_button btn btn-danger btn-sm" style="margin-top: 5px;">Remove</a></div>'; //New input field html
        var x = 1; //Initial field counter is 1

        //Once add button is clicked
        $(addButton).click(function(){
            //Check maximum number of input fields
            if(x < maxField){
                x++; //Increment field counter
                $(wrapper).append(fieldHTML); //Add field html
            }
        });

        //Once remove button is clicked
        $(wrapper).on('click', '.remove_button', function(e){
            e.preventDefault();
            $(this).parent('div').remove(); //Remove field html
            x--; //Decrement field counter
        });
    });
</script>


<script type="text/javascript">
    $(document).ready(function () {
        // Function to show or hide the min quantity field based on the range selector value
        $('.field_range_wrapper').on('change', '.range-selector', function () {
            var minValueField = $(this).siblings('.min-quantity');
            if ($(this).val() === '>=' || $(this).val() === '>') {
                $(minValueField).hide();
            } else {
                $(minValueField).show();
            }
        });

        // Setting up the rest of the script for adding and removing fields
        var maxField = 10; // Input fields increment limitation
        var addButton = $('.add_range_button'); // Add button selector
        var wrapper = $('.field_range_wrapper'); // Input field wrapper
        var fieldHTML = '<div style="display: flex"><input type="text" name="min_quantity_range[]"  value="" class="form-control min-quantity" placeholder="Min Quantity" style="width: 120px; margin-right: 5px; margin-top: 5px;"/><select class="form-select form-control form-control-lg range-selector" name="selector_range[]" id="selector_range" style="width: 150px; margin-right: 5px; margin-top: 5px; padding:0px"><option selected disabled>Range Selector</option><option value="-">To (-)</option><option value=">="> More than or equal (>=)</option><option value=">">More than (>)</option></select><input type="text" name="max_quantity_range[]"  value="" class="form-control" placeholder="Max Quantity" style="width: 120px; margin-right: 5px; margin-top: 5px;"/><input type="text" name="price_range[]"  value="" class="form-control" placeholder="Price" style="width: 120px; margin-right: 5px; margin-top: 5px;"/><a href="javascript:void(0);" class="remove_range_button btn btn-danger btn-sm" style="margin-top: 5px;">Remove</a></div>'; // New input field HTML; // Replace with your new input field HTML
        var x = 1; // Initial field counter is 1

        // Once add button is clicked
        $(document).on('click', '.add_range_button', function () {
            // Check maximum number of input fields
            if (x < maxField) {
                x++; // Increment field counter
                $(wrapper).append(fieldHTML); // Add field HTML
            }
        });

        // Once remove button is clicked
        $(wrapper).on('click', '.remove_range_button', function (e) {
            e.preventDefault();
            $(this).parent('div').remove(); // Remove field HTML
            x--; // Decrement field counter
        });

        // Initially hide or show the min quantity field based on the existing selector range value
        $('.field_range_wrapper .range-selector').each(function() {
            var minValueField = $(this).siblings('.min-quantity');
            if ($(this).val() === '>=' || $(this).val() === '>') {
                $(minValueField).hide();
            } else {
                $(minValueField).show();
            }
        });
    });
</script>

