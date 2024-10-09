@extends('front.layouts.master')
@section('content')
  <!-- breadcrumb start -->
  <div class="breadcrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <div class="page-title">
                    <h2>@lang('public.contact')</h2>
                </div>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">@lang('public.home')</a></li>
                        <li class="breadcrumb-item active">@lang('public.contact')</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb End -->

<br>
@if (session('status'))
<div class="container">
    <div class="row">
        <div class="alert alert-success" role="alert">
            {{ session('status') }}
        </div>
    </div>
</div>
@endif

<!-- section start -->
<section class="contact-page section-b-space">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <form class="theme-form" method="POST" action="{{ route('contact.store') }}">
                    @csrf
                    <div class="form-row row">
                        <div class="col-md-6">
                            <label for="name">@lang('public.name')</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="@lang('public.enter_your_name')" required="">
                        </div>
                        <div class="col-md-6">
                            <label for="email">@lang('public.email')</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="@lang('public.enter_your_email')" required="">
                        </div>
                        <div class="col-md-12">
                            <label for="message">@lang('public.write_your_message')</label>
                            <textarea class="form-control" placeholder="@lang('public.write_your_message')" name="message" id="exampleFormControlTextarea1" rows="6"></textarea>
                        </div>
                        <div class="col-md-12">
                            <button class="btn btn-solid" type="submit">@lang('public.send_your_message')</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<!-- Section ends -->
@endsection
