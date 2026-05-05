<!DOCTYPE html>
<html lang="{{ $local }}" dir="{{ $local=='ar'?'rtl':'ltr' }}">
<head>
    @include('front.layout.head')
</head>
<body>
<div class="preloader">
    <img class="preloader__image" width="60" src="{{ asset('assets/images/mini.png') }}" alt=""/>
</div>
<div class="page-wrapper">
    @include('front.layout.navbar')
    @yield('content')
    @include('front.layout.footer')
</div>
@include('front.layout.mobile-nav')
@include('front.layout.scripts')
@stack('scripts')
</body>
</html>
