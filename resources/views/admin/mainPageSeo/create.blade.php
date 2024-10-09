@extends('admin.layouts.master')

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
                                <div class="card-inner">
                                    <form action="{{ $seoSettings->exists ? route('admin.mainPage_seo.update', $seoSettings->id) : route('admin.mainPage_seo.store') }}" method="post" class="gy-3"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @if($seoSettings->exists)
                                        @method('PUT')
                                        @endif
                                        <div class="row g-3 align-center">
                                            <div class="col-lg-10">
                                                <div class="form-group">
                                                    <div class="form-control-wrap">
                                                        <label for="mainpage_seo_title" class="form-label">Main Page SEO Title</label>
                                                        <input type="text" class="form-control" name="mainpage_seo_title" id="mainpage_seo_title"
                                                            value="{{ old('mainpage_seo_title', $seoSettings->mainpage_seo_title) }}" placeholder="Enter Main Page SEO Title">
                                                        @error('mainpage_seo_title')
                                                        <i class="text-danger">{{ $message }}</i>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row g-3 align-center">
                                            <div class="col-lg-10">
                                                <div class="form-group">
                                                    <div class="form-control-wrap">
                                                        <label for="mainpage_seo_keywords" class="form-label">Main Page SEO Keywords</label>
                                                        <input type="text" class="form-control" name="mainpage_seo_keywords" id="mainpage_seo_keywords"
                                                            value="{{ old('mainpage_seo_keywords', $seoSettings->mainpage_seo_keywords) }}"
                                                            placeholder="Enter Main Page SEO Keywords">
                                                        @error('mainpage_seo_keywords')
                                                        <i class="text-danger">{{ $message }}</i>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row g-3 align-center">
                                            <div class="col-lg-10">
                                                <div class="form-group">
                                                    <div class="form-control-wrap">
                                                        <label for="mainpage_seo_description" class="form-label">Main Page SEO Description</label>
                                                        <textarea type="text" class="form-control" name="mainpage_seo_description" id="mainpage_seo_description"
                                                            value="{{ old('mainpage_seo_description', $seoSettings->mainpage_seo_description) }}"
                                                            placeholder="Enter Main Page SEO Description">{{ old('mainpage_seo_description', $seoSettings->mainpage_seo_description) }}</textarea>
                                                        @error('mainpage_seo_description')
                                                        <i class="text-danger">{{ $message }}</i>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-lg-10">
                                                <div class="form-group mt-2">
                                                    <button type="submit" class="btn btn-lg btn-primary">Submit</button>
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
