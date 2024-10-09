@extends('admin.layouts.master')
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
                                        <form action="{{ route('admin.Account-info.verification.update', ['id' => encrypt($user->id)]) }}" method="post" class="gy-3" enctype="multipart/form-data">
                                            @csrf
                                            {{-- <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="nid" class="form-label">National Identification Number</label>
                                                            <input disabled type="text" class="form-control" name="nid" id="nid" value="{{ $user->nid }}" placeholder="Enter national identification number">
                                                            @error('nid')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> --}}

                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="tin_number" class="form-label">GST Number</label>
                                                            <input disabled type="text" class="form-control" name="tin_number" id="tin_number" value="{{ $user->tin_number }}" placeholder="Enter tin no">
                                                            @error('tin_number')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="address" class="form-label">IEC Code</label>
                                                            <input disabled type="text" class="form-control" name="trade_license" id="trade_license" value="{{ $user->trade_license }}" placeholder="Enter trade license">
                                                            @error('trade_license')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <label class="form-label" for="default-06">File Upload of GST Certificate</label>
                                                        <div class="form-control-wrap">
                                                            <div class="custom-file">
                                                                <label class="custom-file-label" for="customFile">Choose file</label>
                                                                <input disabled type="file" name="file" id="file" multiple class="custom-file-input" >
                                                                @error('file')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @if (isset($user))
                                            <a href="{{ asset('images/file/' . $user->business_info_file) }}" target="_blank">View File</a>
                                            @endif

                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <label for="product_status" class="form-label">Verification Status</label>
                                                            <div class="form-check">
                                                                <input type="radio" name="verification_status" class="form-check-input" @if(old('verification_status',isset($user)?$user->verification_status:null)  == 'Approved') checked @endif value="Approved" id="Active">
                                                                <label  for="active">Approved</label>
                                                            </div>

                                                            <div class="form-check">
                                                                <input type="radio" name="verification_status" class="form-check-input" @if(old('verification_status',isset($user)?$user->verification_status:null)  == 'Unapproved') checked @endif value="Unapproved" id="Inactive">
                                                                <label for="inactive">Unapproved</label>
                                                            </div>
                                                            @error('verification_status')<i class="text-danger">{{ $message }}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <label class="form-label" for="default-06">Select Verifiy Badge</label>
                                                        <div class="form-control-wrap ">
                                                            <div class="form-control-select">
                                                                <select class="form-control" id="default-06" name="badge">
                                                                    <option selected="" disabled="" >Select Badge</option>
                                                                    <option  value="verified" {{$user->user->verified_vendor == "1" ? 'selected' : ''}}>Verified Seller</option>
                                                                    <option  value="platinum" {{$user->user->platinum_vendor == "1" ? 'selected' : ''}}>Platinum Seller</option>
                                                                </select>
                                                                @error('badge')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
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

