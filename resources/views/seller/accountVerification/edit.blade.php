@extends('seller.layouts.master')
@section('content')

    <!-- Your existing content here, add or modify as needed -->

    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="components-preview wide-md mx-auto">
                        <div class="nk-block nk-block-lg">
                            <div class="col-lg-8">
                                <div class="card">
                                    <div class="card-inner">
                                        <form action="{{ route('seller.Account-info.verification.update', ['id' => encrypt($user->id)]) }}" method="post" class="gy-3" enctype="multipart/form-data">
                                            @csrf
                                            {{-- <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="nid" class="form-label">@lang('public.national_identification_number')</label>
                                                            <input type="text" class="form-control" name="nid" id="nid" value="{{ $user->nid }}" placeholder="@lang('public.enter_national_identification_number')">
                                                            @error('nid')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> --}}

                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="tin_number" class="form-label">@lang('public.gst_number')</label>
                                                            <input type="text" class="form-control" name="tin_number" id="tin_number" value="{{ $user->tin_number }}" placeholder="@lang('public.enter_tin_number')">
                                                            @error('tin_number')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="address" class="form-label">@lang('public.iec_code')</label>
                                                            <input type="text" class="form-control" name="trade_license" id="trade_license" value="{{ $user->trade_license }}" placeholder="@lang('public.enter_trade_license')">
                                                            @error('trade_license')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <label class="form-label" for="default-06">@lang('public.file_upload_gst_certificate')</label>
                                                        <div class="form-control-wrap">
                                                            <div class="custom-file">
                                                                <input type="file" name="file" id="file" multiple class="custom-file-input" >
                                                                @error('file')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @if (isset($user))
                                            <a href="{{ asset('images/file/' . $user->business_info_file) }}" target="_blank">@lang('public.view_file')</a>
                                            @endif
                                            <div class="row g-3">
                                                <div class="col-lg-10">
                                                    <div class="form-group mt-2">
                                                        <button type="submit" class="btn btn-lg btn-primary">@lang('public.update')</button>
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

