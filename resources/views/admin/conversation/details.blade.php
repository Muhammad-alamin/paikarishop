@extends('admin.layouts.master')
@section('content')


    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="nk-block-head nk-block-head-sm">
                        <div class="nk-block-between g-3">
                            <div class="nk-block-head-content">
                                <h3 class="nk-block-title page-title">Message / <strong class="text-primary small">Details</strong></h3>
                            </div>
                            <div class="nk-block-head-content">
                                <a href="{{route('admin.conversation')}}" class="btn btn-outline-light bg-white d-none d-sm-inline-flex"><em class="icon ni ni-arrow-left"></em><span>Back</span></a>
                                <a href="{{route('admin.conversation')}}" class="btn btn-icon btn-outline-light bg-white d-inline-flex d-sm-none"><em class="icon ni ni-arrow-left"></em></a>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="nk-chat">
                        <div class="nk-chat-body">
                            <div class="nk-chat-panel" data-simplebar="init"><div class="simplebar-wrapper" style="margin: -20px -28px;"><div class="simplebar-height-auto-observer-wrapper"><div class="simplebar-height-auto-observer"></div></div><div class="simplebar-mask"><div class="simplebar-offset" style="right: 0px; bottom: 0px;"><div class="simplebar-content-wrapper" tabindex="0" role="region" aria-label="scrollable content" style="height: 100%; overflow: hidden scroll;"><div class="simplebar-content" style="padding: 20px 28px;">
                                <div class="chat is-you">
                                    <div class="chat-content">
                                        <div class="chat-bubbles">
                                            <div class="chat-bubble">
                                                <div class="chat-msg"> I found an issues when try to purchase the product. </div>
                                            </div>
                                        </div>
                                        <ul class="chat-meta">
                                            <li>From id</li>
                                            <li>29 Apr, 2020 4:28 PM</li>
                                        </ul>
                                    </div>
                                </div><!-- .chat -->
                                <div class="chat is-me">
                                    <div class="chat-content">
                                        <div class="chat-bubbles">
                                            <div class="chat-bubble">
                                                <div class="chat-msg"> Thanks for inform. We just solved the issues. Please check now. </div>
                                            </div>
                                        </div>
                                        <ul class="chat-meta">
                                            <li>To id</li>
                                            <li>29 Apr, 2020 4:12 PM</li>
                                        </ul>
                                    </div>
                                </div><!-- .chat -->
                            </div></div></div></div><div class="simplebar-placeholder" style="width: auto; height: 776px;"></div></div><div class="simplebar-track simplebar-horizontal" style="visibility: hidden;"><div class="simplebar-scrollbar" style="width: 0px; display: none;"></div></div><div class="simplebar-track simplebar-vertical" style="visibility: visible;"><div class="simplebar-scrollbar" style="height: 103px; transform: translate3d(0px, 110px, 0px); display: block;"></div></div></div><!-- .nk-chat-panel -->

                        </div><!-- .nk-chat-body -->
                    </div> --}}
                    <div class="nk-chat">
                        <div class="nk-chat-body">
                            <div class="nk-chat-panel" data-simplebar="init">
                                @php
                                    $currentDate = null;
                                @endphp

                                @foreach($chMessages as $message)
                                    @php
                                        $messageDate = \Carbon\Carbon::parse($message->created_at)->format('Y-m-d');
                                        $isYou = $message->from_id == auth()->user()->id;
                                    @endphp

                                    @if($messageDate != $currentDate)
                                        <div class="chat-date">
                                            {{ \Carbon\Carbon::parse($message->created_at)->format('F j, Y') }}
                                        </div>
                                        @php
                                            $currentDate = $messageDate;
                                        @endphp
                                    @endif

                                    <div class="chat {{ $isYou ? 'is-you' : 'is-me' }}">
                                        <div class="chat-content">
                                            <div class="chat-bubbles">
                                                <div class="chat-bubble">
                                                    <div class="chat-msg">{{ $message->body }}</div>
                                                </div>
                                            </div>
                                            <ul class="chat-meta">
                                                <li>{{ $isYou ? 'You' : $message->sender->name }}</li>
                                                <li>{{ $message->created_at->format('h:i A') }}</li>
                                            </ul>
                                        </div>
                                    </div><!-- .chat -->

                                @endforeach

                            </div><!-- .nk-chat-panel -->
                        </div><!-- .nk-chat-body -->
                    </div>


                </div>
            </div>
        </div>
    </div>
    <!-- content @e -->

@endsection
