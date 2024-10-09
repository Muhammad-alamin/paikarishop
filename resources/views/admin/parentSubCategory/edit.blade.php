@extends('admin.layouts.master')

@section('content')

    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="components-preview wide-md mx-auto">
                        <div class="nk-block nk-block-lg">
                            <div class="col-lg-8">
                                <div class="card">
                                    <div class="card-inner">
                                        <form action="{{route('admin.parent-sub-category.update',encrypt($sub_category->id))}}" method="post" class="gy-3" enctype="multipart/form-data">
                                            @csrf
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <label class="form-label">Category Name</label>
                                                        <div class="form-control-wrap">
                                                            <select class="form-select form-control form-control-lg" name="category_id" id="category" data-search="on">
                                                                <option selected="" disabled="" >Select Category</option>
                                                                @foreach($categories as $key=>$category)
                                                                    <option  @if(old('category_id',isset($sub_category)?$sub_category->parent_category_id:null)  == $category->id) selected @endif value="{{$category->id}}">{{$category->category_name}}</option>
                                                                @endforeach
                                                            </select>
                                                            @error('category_id')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="name" class="form-label">Sub Category Name</label>
                                                            <input type="text" class="form-control" name="sub_cat_name" id="title" value="{{old('sub_cat_name', isset($sub_category)?$sub_category->sub_cat_name:null)}}" placeholder="Enter Sub category name">
                                                            @error('sub_cat_name')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="name" class="form-label">Sub Category Arabic Name</label>
                                                            <input type="text" class="form-control" name="sub_cat_name_arabic" id="title" value="{{old('sub_cat_name_arabic', isset($sub_category)?$sub_category->sub_cat_name_arabic:null)}}" placeholder="Enter Arabic Sub category name">
                                                            @error('sub_cat_name')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="title" class="form-label">SubCategory Banner Title</label>
                                                            <input type="text" class="form-control" name="sub_cat_banner_title" id="sub_cat_banner_title" value="{{ $sub_category->sub_cat_banner_title }}" placeholder="Enter Subcategory Banner Title">
                                                            @error('sub_cat_banner_title')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="title" class="form-label">SubCategory Banner Title Arabic</label>
                                                            <input type="text" class="form-control" name="sub_cat_banner_title_arabic" id="sub_cat_banner_title_arabic" value="{{ $sub_category->sub_cat_banner_title_arabic }}" placeholder="Enter Subcategory Banner Title Arabic">
                                                            @error('sub_cat_banner_title_arabic')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="title" class="form-label">SubCategory Banner Description</label>
                                                            <textarea type="text" class="form-control" name="sub_cat_banner_description" id="sub_cat_banner_description" value="" placeholder="Enter SubCategory Banner Description">{{ $sub_category->sub_cat_banner_description }}</textarea>
                                                            @error('sub_cat_banner_description')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="title" class="form-label">SubCategory Banner Description Arabic</label>
                                                            <textarea type="text" class="form-control" name="sub_cat_banner_description_arabic" id="sub_cat_banner_description_arabic" value="" placeholder="Enter SubCategory Banner Description Arabic">{{ $sub_category->sub_cat_banner_description_arabic }}</textarea>
                                                            @error('sub_cat_banner_description_arabic')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="title" class="form-label">SubCategory Banner Link</label>
                                                            <input type="text" class="form-control" name="sub_cat_banner_link" id="sub_cat_banner_link" value="{{ $sub_category->sub_cat_banner_link }}" placeholder="Enter SubCategory Banner Link">
                                                            @error('sub_cat_banner_link')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="form-label" for="default-06">SubCategory Banner Image Upload</label>
                                                        <div class="form-control-wrap">
                                                            <div class="custom-file">
                                                                <input type="file" name="sub_cat_banner_image" id="sub_cat_banner_image" multiple class="custom-file-input" >
                                                                <label class="custom-file-label" for="customFile">Choose file</label>
                                                                @error('sub_cat_banner_image')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @if (isset($sub_category))
                                                        <img src="{{asset($sub_category->sub_cat_banner_image)}}" width="150px;">
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="row g-3">
                                                <div class="col-lg-10">
                                                    <div class="form-group mt-2">
                                                        <button type="submit" class="btn btn-lg btn-primary">Update</button>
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
