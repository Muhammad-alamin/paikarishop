@extends('admin.layouts.master')

@section('content')

    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="components-preview wide-md mx-auto">
                        <div class="nk-block nk-block-lg">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-inner">
                                        <form action="{{route('admin.footer_content.update',encrypt($footer_content->id))}}" method="post" class="gy-3" enctype="multipart/form-data">
                                            @csrf
                                            @method('put')
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label class="form-label">Child Footer Name</label>
                                                        <div class="form-control-wrap">
                                                            <select class="form-select form-control form-control-lg" name="child_footer_id" id="child_footer_id" data-search="on">
                                                                <option selected="" disabled="" >Select Child Footer Name</option>
                                                                @foreach($child_footers as $key=>$child_footer)
                                                                <option  @if(old('child_footer_id',isset($footer_content)?$footer_content->child_footer_id:null)  == $child_footer->id) selected @endif value="{{$child_footer->id}}">{{$child_footer->child_footer_name}}</option>
                                                                @endforeach
                                                            </select>
                                                            @error('child_footer_id')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="title" class="form-label">Title</label>
                                                            <input type="text" class="form-control" name="title" id="title" value="{{old('title', isset($footer_content)?$footer_content->title:null)}}" placeholder="Enter Content title">
                                                            @error('title')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row g-3 align-center">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="title" class="form-label">Title arabic</label>
                                                            <input type="text" class="form-control" name="title_arabic" id="title" value="{{old('title_arabic', isset($footer_content)?$footer_content->title_arabic:null)}}" placeholder="Enter Content title arabic">
                                                            @error('title')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="content" class="form-label">Content</label>
                                                            <textarea class="form-control no-resize summernote-basic" name="content" id="content" placeholder="Enter Content">{{old('content', isset($footer_content)?$footer_content->content:null)}} </textarea>
                                                            @error('content')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="content" class="form-label">Content arabic</label>
                                                            <textarea class="form-control no-resize summernote-basic" name="content_arabic" id="content" placeholder="Enter Content arabic">{{old('content_arabic', isset($footer_content)?$footer_content->content_arabic:null)}} </textarea>
                                                            @error('content')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label class="form-label" for="default-06">Image Upload</label>
                                                        <div class="form-control-wrap">
                                                            <div class="custom-file">
                                                                <input type="file" name="image" id="image" multiple class="custom-file-input" value="{{old('image', isset($footer_content)?$footer_content->image:null)}}">
                                                                <label class="custom-file-label" for="customFile">Choose file</label>
                                                                @error('image')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            @if (isset($category))
                                                <img src="{{asset($category->category_image)}}" width="150px;">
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
