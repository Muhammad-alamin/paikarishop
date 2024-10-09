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
                                        <form action="{{route('admin.trade_assurance_content.store')}}" method="post" class="gy-3" enctype="multipart/form-data">
                                            @csrf
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <label class="form-label">Trade Assurance Category Name</label>
                                                        <div class="form-control-wrap">
                                                            <select class="form-select form-control form-control-lg" name="trade_assurance_id" id="trade_assurance_id" data-search="on">
                                                                <option selected="" disabled="" >Select  Category Name</option>
                                                                @foreach($trade_assurance as $key=>$child_footer)
                                                                    <option  value="{{$child_footer->id}}">{{$child_footer->tradeAssuranceCategory_title}}</option>
                                                                @endforeach
                                                            </select>
                                                            @error('trade_assurance_id')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="title" class="form-label">Content Title</label>
                                                            <input type="text" class="form-control" name="content_title" id="content_title" value="" placeholder="Enter Content title">
                                                            @error('content_title')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="title" class="form-label">Content Arabic Title</label>
                                                            <input type="text" class="form-control" name="content_arabic_title" id="content_arabic_title" value="" placeholder="Enter Arabic Content title">
                                                            @error('content_arabic_title')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="content" class="form-label">Content</label>
                                                            <textarea class="form-control no-resize summernote-basic" name="content" id="" placeholder="Enter Content"> </textarea>
                                                            @error('content')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="content" class="form-label">Arabic Content</label>
                                                            <textarea class="form-control no-resize summernote-basic" name="arabic_content" id="" placeholder="Enter Arabic Content"> </textarea>
                                                            @error('arabic_content')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3">
                                                <div class="col-lg-10">
                                                    <div class="form-group mt-2">
                                                        <button type="submit" class="btn btn-lg btn-primary">submit</button>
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

