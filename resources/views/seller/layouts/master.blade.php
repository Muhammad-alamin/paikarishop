
@include('seller.layouts._head')

<body class="nk-body bg-lighter npc-general has-sidebar ">
<div class="nk-app-root">
    <!-- main @s -->
    <div class="nk-main ">
        @include('seller.layouts._leftNav')
        <!-- wrap @s -->
        @include('seller.layouts._topNav')


        @yield('content')

@include('seller.layouts._footer')
        </div>
        <!-- wrap @e -->
    </div>
    <!-- main @e -->
</div>
<!-- app-root @e -->
@include('seller.layouts._jsScript')
</body>

</html>

