@extends('seller.layouts.master')

@section('content')

    <!-- content @s -->
<div class="nk-content">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="components-preview wide-md mx-auto">
                    <div class="nk-block nk-block-lg">
                        <div class="col-lg-8">
                            <div class="card">
                                <div class="card-inner card-inner-lg">
                                    <div class="nk-block-head">
                                        <div class="nk-block-head-content">
                                            <h4 class="nk-block-title">@lang('public.general_setting')</h4>
                                            <div class="nk-block-des">
                                                <p>@lang('public.edit_info')</p>
                                            </div>
                                        </div>
                                    </div>
                                    <form action="{{ route('seller.account.information.update', encrypt(auth()->user()->id)) }}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        {{-- @method('put') --}}
                                        <div class="form-group">
                                            <label for="name" class="form-label">@lang('public.company_name')</label>
                                            <input type="text" name="name" class="form-control form-control-lg" id="name" value="{{ old('name', isset($user) ? $user->name : null) }}" placeholder="@lang('public.enter_company_name')">
                                            @error('name')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="company_name_arabic" class="form-label">@lang('public.company_name_arabic')</label>
                                            <input type="text" name="company_name_arabic" class="form-control form-control-lg" id="company_name_arabic" value="{{ old('company_name_arabic', isset($user) ? $user->company_name_arabic : null) }}" placeholder="@lang('public.enter_company_name_arabic')">
                                            @error('company_name_arabic')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="email" class="form-label">@lang('public.email')</label>
                                            <input type="email" name="email" class="form-control form-control-lg" id="email" value="{{ old('email', isset($user) ? $user->email : null) }}" placeholder="@lang('public.enter_email')">
                                            @error('email')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="mobile" class="form-label">@lang('public.mobile_no')</label>
                                            <input type="text" name="mobile" class="form-control form-control-lg" id="mobile" value="{{ old('mobile', isset($user) ? $user->mobile : null) }}" placeholder="@lang('public.enter_mobile_no')">
                                            @error('mobile')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="alternate_mobile" class="form-label">@lang('public.alternate_mobile_no')</label>
                                            <input type="text" name="alternate_mobile" class="form-control form-control-lg" id="alternate_mobile" value="{{ old('alternate_mobile', isset($user) ? $user->alternate_mobile : null) }}" placeholder="@lang('public.enter_alternate_mobile_no')">
                                            @error('alternate_mobile')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="address" class="form-label">@lang('public.address')</label>
                                            <input type="text" name="address" class="form-control form-control-lg" id="address" value="{{ old('address', isset($user) ? $user->address : null) }}" placeholder="@lang('public.enter_address')">
                                            @error('address')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="address_arabic" class="form-label">@lang('public.address_arabic')</label>
                                            <input type="text" name="address_arabic" class="form-control form-control-lg" id="address_arabic" value="{{ old('address_arabic', isset($user) ? $user->address_arabic : null) }}" placeholder="@lang('public.enter_address_arabic')">
                                            @error('address_arabic')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label" for="default-06">@lang('public.select_country')</label>
                                            <div class="form-control-wrap">
                                                <div class="form-control-select">
                                                    <select class="form-control" id="default-06" name="country">
                                                        <option selected="" disabled="">@lang('public.select_country')</option>
                                                        <option value="Bangladesh"{{ $user->country == "Bangladesh" ? 'selected' : '' }}>Bangladesh</option>
                                                        <option value="India"{{ $user->country == "India" ? 'selected' : '' }}>India</option>
                                                        <option value="Pakistan"{{ $user->country == "Pakistan" ? 'selected' : '' }}>Pakistan</option>
                                                    </select>
                                                    @error('country')<i class="text-danger">{{ $message }}</i>@enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="city" class="form-label">@lang('public.city')</label>
                                            <input type="text" name="city" class="form-control form-control-lg" id="city" value="{{ old('city', isset($user) ? $user->city : null) }}" placeholder="@lang('public.enter_city')">
                                            @error('city')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="state" class="form-label">@lang('public.state')</label>
                                            <input type="text" name="state" class="form-control form-control-lg" id="state" value="{{ old('state', isset($user) ? $user->state : null) }}" placeholder="@lang('public.enter_state')">
                                            @error('state')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="zip" class="form-label">@lang('public.zip')</label>
                                            <input type="text" name="zip" class="form-control form-control-lg" id="zip" value="{{ old('zip', isset($user) ? $user->zip : null) }}" placeholder="@lang('public.enter_zip')">
                                            @error('zip')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="member_since" class="form-label">@lang('public.member_since')</label>
                                            <input type="text" name="member_since" class="form-control form-control-lg" id="member_since" value="{{ old('member_since', isset($user) ? $user->member_since : null) }}" placeholder="@lang('public.enter_year')">
                                            @error('member_since')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="description" class="form-label">@lang('public.about_your_company')</label>
                                            <textarea type="text" name="description" class="form-control form-control-lg" id="description" placeholder="@lang('public.tell_something_about_your_company')">{{ old('description', isset($user) ? $user->description : null) }}</textarea>
                                            @error('description')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="description_arabic" class="form-label">@lang('public.about_your_company_arabic')</label>
                                            <textarea type="text" name="description_arabic" class="form-control form-control-lg" id="description_arabic" placeholder="@lang('public.tell_something_about_your_company_arabic')">{{ old('description_arabic', isset($user) ? $user->description_arabic : null) }}</textarea>
                                            @error('description_arabic')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label" for="logo">@lang('public.upload_logo')</label>
                                            <div class="form-control-wrap">
                                                <div class="custom-file">
                                                    <input type="file" name="logo" id="logo" multiple class="custom-file-input">
                                                    @error('logo')<i class="text-danger">{{ $message }}</i>@enderror
                                                </div>
                                            </div>
                                        </div>
                                        @if (isset($user))
                                            <img src="{{ asset('images/logo/'. $user->logo) }}" width="150px;">
                                        @endif
                                        <div class="form-group">
                                            <label class="form-label" for="cover_image">@lang('public.cover_image')</label>
                                            <div class="form-control-wrap">
                                                <div class="custom-file">
                                                    <input type="file" name="cover_image" id="cover_image" multiple class="custom-file-input">
                                                    @error('cover_image')<i class="text-danger">{{ $message }}</i>@enderror
                                                </div>
                                            </div>
                                        </div>
                                        @if (isset($user))
                                            <img src="{{ asset('images/cover_image/'. $user->cover_image) }}" width="150px;">
                                        @endif
                                        <div class="form-group">
                                            <label class="form-label" for="password">@lang('public.password')</label>
                                            <div class="form-control-wrap">
                                                <a href="#" class="form-icon form-icon-right passcode-switch" data-target="password">
                                                    <em class="passcode-icon icon-show icon ni ni-eye"></em>
                                                    <em class="passcode-icon icon-hide icon ni ni-eye-off"></em>
                                                </a>
                                                <input type="password" name="password" class="form-control form-control-lg" id="password" placeholder="@lang('public.enter_password')">
                                                @error('password')<i class="text-danger">{{ $message }}</i>@enderror
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label" for="password_confirmation">@lang('public.confirm_password')</label>
                                            <div class="form-control-wrap">
                                                <input type="password" name="password_confirmation" class="form-control form-control-lg" id="password_confirmation" placeholder="@lang('public.confirm_password')">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <button class="btn btn-md btn-primary btn-block">@lang('public.update')</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div><!-- .nk-block -->
                </div><!-- .components-preview -->
            </div>
        </div>
    </div>
</div>
<!-- content @e -->


@endsection

