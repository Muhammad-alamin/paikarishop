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
                                        <form action="{{route('admin.child_footer.update',encrypt($child_footer->id))}}" method="post" class="gy-3" enctype="multipart/form-data">
                                            @csrf
                                            @method('put')
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <label class="form-label">Parent Footer Name</label>
                                                        <div class="form-control-wrap">
                                                            <select class="form-select form-control form-control-lg" name="parent_footer_id" id="parent_footer_id" data-search="on">
                                                                <option selected="" disabled="" >Select Parent Name</option>
                                                                @foreach($parent_footers as $key=>$parent_footer)
                                                                    <option  @if(old('parent_footer_id',isset($child_footer)?$child_footer->parent_footer_id:null)  == $parent_footer->id) selected @endif value="{{$parent_footer->id}}">{{$parent_footer->parent_footer_name}}</option>
                                                                @endforeach
                                                            </select>
                                                            @error('parent_footer_id')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="name" class="form-label">Child Footer Name</label>
                                                            <input type="text" class="form-control" name="name" id="title" value="{{old('child_footer_name', isset($child_footer)?$child_footer->child_footer_name:null)}}" placeholder="Enter Child Footer name">
                                                            @error('child_footer_name')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="name" class="form-label">Child Footer Name arabic</label>
                                                            <input type="text" class="form-control" name="name_arabic" id="title" value="{{old('child_footer_name_arabic', isset($child_footer)?$child_footer->child_footer_name_arabic:null)}}" placeholder="Enter Child Footer name arabic">
                                                            @error('child_footer_name_arabic')<i class="text-danger">{{$message}}</i>@enderror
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
