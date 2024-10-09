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
                                        <form action="{{ $header_content->exists ? route('admin.header_content.update', encrypt($header_content->id)) : route('admin.header_content.store') }}" method="post" class="gy-3" enctype="multipart/form-data">
                                            @csrf
                                            @if($header_content->exists)
                                                @method('PUT')
                                            @endif
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="title" class="form-label">Contact Address</label>
                                                            <input type="text" class="form-control" name="address" id="name" value="{{old('address', isset($header_content)?$header_content->address:null)}}" placeholder="Enter Your Company Address">
                                                            @error('address')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="title" class="form-label">Contact Address arabic</label>
                                                            <input type="text" class="form-control" name="address_arabic" id="name" value="{{old('address_arabic', isset($header_content)?$header_content->address_arabic:null)}}" placeholder="Enter Your Company Address arabic">
                                                            @error('address')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="content" class="form-label">Contact E-mail</label>
                                                            <input type="text" class="form-control" name="email" id="content" value="{{old('email', isset($header_content)?$header_content->email:null)}}" placeholder="Enter Your Company E-mail">
                                                            @error('email')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="content" class="form-label">Contact Phone</label>
                                                            <input type="text" class="form-control" name="phone" id="content" value="{{old('phone', isset($header_content)?$header_content->phone:null)}}" placeholder="Enter Your Company Phone Number">
                                                            @error('phone')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <label class="form-label" for="default-06">Website Logo Upload</label>
                                                        <div class="form-control-wrap">
                                                            <div class="custom-file">
                                                                <input type="file" name="logo" id="image" multiple class="custom-file-input" >
                                                                <label class="custom-file-label" for="customFile">Choose file</label>
                                                                @error('logo')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @if ($header_content->exists)
                                                <img src="{{asset($header_content->logo)}}" width="150px;">
                                            @endif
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

