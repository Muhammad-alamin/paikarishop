@extends('seller.layouts.master')

@section('content')

    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="components-preview wide-md mx-auto">
                        <div class="nk-block nk-block-lg">
                            <div class="nk-block-head">
                                <div class="nk-block-head-content">
                                    <h4 class="nk-block-title">@lang('public.verification_list')</h4>
                                    <div class="nk-block-des">
                                    </div>
                                </div>
                            </div>
                            @if(session('warning'))
                                <div class="alert alert-danger">
                                    <p>@lang('public.admin_approved_brand')</p>
                                    <p>@lang('public.contact_info'): 0187889797797</p>
                                    <p>@lang('public.email_info'): demo@gmail.com</p>
                                    <a href="{{route('brand.index')}}" class="text-success">@lang('public.retry')</a>
                                </div>
                            @endif
                            @if(Session::has('success'))
                                <div class="alert alert-success alert-block">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    <strong>{{ session('success') }}</strong>
                                </div>
                            @endif
                            @if(Session::has('error'))
                                <div class="alert alert-danger alert-block">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    <strong>{{ session('error') }}</strong>
                                </div>
                            @endif
                            <div class="card card-preview">
                                <div class="card-inner">
                                    <table class="datatable-init nk-tb-list nk-tb-ulist" data-auto-responsive="false">
                                        <thead>
                                        <tr class="nk-tb-item nk-tb-head">
                                            <th class="nk-tb-col"><span class="sub-text">@lang('public.name')</span></th>
                                            <th class="nk-tb-col tb-col-mb"><span class="sub-text">@lang('public.gst_number')</span></th>
                                            <th class="nk-tb-col tb-col-md"><span class="sub-text">@lang('public.iec_code')</span></th>
                                            <th class="nk-tb-col tb-col-md"><span class="sub-text">@lang('public.gst_certificate_file')</span></th>
                                            <th class="nk-tb-col tb-col-md"><span class="sub-text">@lang('public.verification_badge')</span></th>
                                            <th class="nk-tb-col tb-col-md"><span class="sub-text">@lang('public.status')</span></th>
                                            <th class="nk-tb-col nk-tb-col-tools text-right">
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr class="nk-tb-item">
                                            <td class="nk-tb-col">
                                                <div class="user-card">
                                                    <div class="user-info">
                                                        <span class="tb-lead">{{ $user->user->name }}<span class="dot dot-success d-md-none ml-1"></span></span>
                                                    </div>
                                                </div>
                                            </td>
                                            {{-- <td class="nk-tb-col">
                                                <div class="user-card">
                                                    <div class="user-info">
                                                        <span class="tb-lead">{{ $user->nid }}<span class="dot dot-success d-md-none ml-1"></span></span>
                                                    </div>
                                                </div>
                                            </td> --}}
                                            <td class="nk-tb-col tb-col-mb" data-order="35040.34">
                                                <span class="tb-amount">{{ $user->tin_number }}<span class="currency"></span></span>
                                            </td>
                                            <td class="nk-tb-col tb-col-md">
                                                <span>{{ $user->trade_license }}</span>
                                            </td>
                                            @if ($user->business_info_file)
                                            <td class="nk-tb-col tb-col-md">
                                                <a href="{{ asset('images/file/' . $user->business_info_file) }}" target="_blank">@lang('public.view_file')</a>
                                            </td>
                                            @else
                                            N/A
                                            @endif
                                            <td class="nk-tb-col tb-col-md">
                                                @if ($user->user->verified_vendor == 1)
                                                <img src="{{ asset('images/verified.png') }}" style="width: 80px;">
                                                @elseif ($user->user->platinum_vendor == 1)
                                                <img src="{{ asset('images/platinum.png') }}" style="width: 80px;">
                                                @else
                                                <span class="big-deal mb-5" style="width: 80px; padding: 4px; padding-left: 26px;">@lang('public.seller')</span>
                                                @endif
                                            </td>
                                            <td class="nk-tb-col tb-col-md">
                                                @if ($user->verification_status == 'Unapproved')
                                                <span class="badge rounded-pill text-white bg-warning">@lang('public.pending')</span>
                                                @else
                                                <span class="badge rounded-pill text-white bg-secondary">@lang('public.approved')</span>
                                                @endif
                                            </td>
                                            <td class="nk-tb-col nk-tb-col-tools">
                                                <ul class="nk-tb-actions gx-1">
                                                    <li>
                                                        <div class="drodown">
                                                            <a href="#" class="dropdown-toggle btn btn-icon btn-trigger" data-toggle="dropdown"><em class="icon ni ni-more-h"></em></a>
                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                <ul class="link-list-opt no-bdr">
                                                                    <li><a href="{{ route('seller.Account-info.verification.edit', ['id' => encrypt($user->id)]) }}"><em class="icon ni ni-edit"></em><span>@lang('public.edit')</span></a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </td>
                                        </tr><!-- .nk-tb-item  -->
                                        </tbody>
                                    </table>
                                </div>
                            </div><!-- .card-preview -->
                        </div> <!-- nk-block -->
                    </div><!-- .components-preview -->
                </div>
            </div>
        </div>
    </div>
    <!-- content @e -->


@endsection
