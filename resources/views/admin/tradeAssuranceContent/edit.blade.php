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
                                        <form action="{{route('admin.trade_assurance_content.update',encrypt($trade_assurance_content->id))}}" method="post" class="gy-3" enctype="multipart/form-data">
                                            @csrf
                                            @method('put')
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label class="form-label">Trade Assurance Category Name</label>
                                                        <div class="form-control-wrap">
                                                            <select class="form-select form-control form-control-lg" name="trade_assurance_category_id" id="trade_assurance_category_id" data-search="on">
                                                                <option selected="" disabled="" >Select Category Name</option>
                                                                @foreach($trade_assurance as $key=>$child_footer)
                                                                <option  @if(old('trade_assurance_category_id',isset($trade_assurance_content)?$trade_assurance_content->trade_assurance_category_id:null)  == $child_footer->id) selected @endif value="{{$child_footer->id}}">{{$child_footer->tradeAssuranceCategory_title}}</option>
                                                                @endforeach
                                                            </select>
                                                            @error('trade_assurance_category_id')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="title" class="form-label">Content Title</label>
                                                            <input type="text" class="form-control" name="content_title" id="content_title" value="{{old('title', isset($trade_assurance_content)?$trade_assurance_content->content_title:null)}}" placeholder="Enter Content English title">
                                                            @error('content_title')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="title" class="form-label">Arabic Content Title</label>
                                                            <input type="text" class="form-control" name="content_arabic_title" id="content_arabic_title" value="{{old('content_arabic_title', isset($trade_assurance_content)?$trade_assurance_content->content_arabic_title:null)}}" placeholder="Enter Content Arabic title">
                                                            @error('content_arabic_title')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="content" class="form-label">Content</label>
                                                            <textarea class="form-control no-resize summernote-basic" name="content" id="content" placeholder="Enter Content">{{old('content', isset($trade_assurance_content)?$trade_assurance_content->content:null)}} </textarea>
                                                            @error('content')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="content" class="form-label">Arabic Content</label>
                                                            <textarea class="form-control no-resize summernote-basic" name="arabic_content" id="arabic_content" placeholder="Enter Arabic Content">{{old('arabic_content', isset($trade_assurance_content)?$trade_assurance_content->arabic_content:null)}} </textarea>
                                                            @error('arabic_content')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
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
