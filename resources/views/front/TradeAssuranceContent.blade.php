@extends('front.layouts.master')
@section('content')

<!-- breadcrumb start-->
<div class="breadcrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <div class="page-title">
                    <h2>Trade Assurance</h2>
                </div>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="javascript:void(0)">Trade Assurance</a></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb end-->


<!--section start-->
<section class="blog-detail-page section-b-space ratio2_3">
    <div class="container">
        <div class="row">
            <div class="col-sm-12 blog-detail">
                @if (isset($content))
                    @if (app()->getLocale() == 'arab')
                    <h3>{{ $content->content_arabic_title }}</h3>
                    @else
                    <h3>{{ $content->title }}</h3>
                    @endif
                @endif
                @if (isset($content->content))
                    @if (app()->getLocale() == 'arab')
                    <p>{!! $content->arabic_content !!}</p>
                    @else
                    <p>{!! $content->content !!}</p>
                    @endif
                @endif
            </div>
        </div>
    </div>
</section>
<!--Section ends-->


@endsection
