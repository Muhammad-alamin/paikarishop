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
                                        <form action="{{route('admin.category.update',encrypt($category->id))}}" method="post" class="gy-3" enctype="multipart/form-data">
                                            @csrf
                                            @method('put')
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="name" class="form-label">Name</label>
                                                            <input type="text" class="form-control" name="category_name" id="title" value="{{old('category_name', isset($category)?$category->category_name:null)}}" placeholder="Enter category name">
                                                            @error('category_name')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="name" class="form-label">Category arabic Name</label>
                                                            <input type="text" class="form-control" name="category_name_arabic" id="title" value="{{old('category_name_arabic', isset($category)?$category->category_name_arabic:null)}}" placeholder="Enter category arabic name">
                                                            @error('category_name')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-check">
                                                            <input type="checkbox" @if(old('top_category',isset($category)?$category->top_category:null)  == 1 ) checked @endif name="top_category" class="form-check-input" value="1" id="top_category">
                                                            <label  for="top_brand">top_category</label>
                                                            @error('top_category')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-check">
                                                            <input type="checkbox" @if(old('display_homepage',isset($category)?$category->display_homepage:null)  == 1 ) checked @endif name="display_homepage" class="form-check-input" value="1" id="display_homepage">
                                                            <label  for="display_homepage">Display homepage</label>
                                                            @error('display_homepage')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="form-label" for="default-06">Category Image Upload</label>
                                                <div class="form-control-wrap">
                                                    <div class="custom-file">
                                                        <input type="file" name="image" id="image" multiple class="custom-file-input" value="{{old('image', isset($category)?$category->category_image:null)}}">
                                                        <label class="custom-file-label" for="customFile">Choose file</label>
                                                        @error('image')<i class="text-danger">{{$message}}</i>@enderror
                                                    </div>
                                                </div>
                                            </div>

                                            @if (isset($category))
                                                <img src="{{asset($category->category_image)}}" width="150px;">
                                            @endif

                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="title" class="form-label">Category Banner Title</label>
                                                            <input type="text" class="form-control" name="category_banner_title" id="category_banner_title" value="{{ $category->category_banner_title }}" placeholder="Enter category Banner Title">
                                                            @error('category_banner_title')<i class="text-danger">{{ $message }}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="title" class="form-label">Category Banner Title Arabic</label>
                                                            <input type="text" class="form-control" name="category_banner_title_arabic" id="category_banner_title_arabic" value="{{ $category->category_banner_title_arabic }}" placeholder="Enter category Banner Title Arabic">
                                                            @error('category_banner_title_arabic')<i class="text-danger">{{ $message }}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="title" class="form-label">Category Banner Description</label>
                                                            <textarea class="form-control" name="category_banner_description" id="category_banner_description" placeholder="Enter Category Banner Description">{{ $category->category_banner_description }}</textarea>
                                                            @error('category_banner_description')<i class="text-danger">{{ $message }}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="title" class="form-label">Category Banner Description Arabic</label>
                                                            <textarea class="form-control" name="category_banner_description_arabic" id="category_banner_description_arabic" placeholder="Enter Category Banner Description Arabic">{{ $category->category_banner_description_arabic }}</textarea>
                                                            @error('category_banner_description_arabic')<i class="text-danger">{{ $message }}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="title" class="form-label">Category Banner Link</label>
                                                            <input type="text" class="form-control" name="category_banner_link" id="category_banner_link" value="{{ $category->category_banner_link }}" placeholder="Enter Category Banner Link">
                                                            @error('category_banner_link')<i class="text-danger">{{ $message }}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <label class="form-label" for="default-06">Category Banner Image Upload</label>
                                                        <div class="form-control-wrap">
                                                            <div class="custom-file">
                                                                <input type="file" name="category_banner_image" id="category_banner_image" multiple class="custom-file-input">
                                                                <label class="custom-file-label" for="customFile">Choose file</label>
                                                                @error('category_banner_image')<i class="text-danger">{{ $message }}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @if (isset($category))
                                                <img src="{{asset($category->category_banner_image)}}" width="150px;">
                                            @endif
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
