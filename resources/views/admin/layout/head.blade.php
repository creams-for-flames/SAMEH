<head>
    <base href="/">
    <meta charset="utf-8"/>
    <title>{{ settings('app.ar.name') }} | {!! __('Dashboard') !!} - @yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!--begin::Global Theme Styles(used by all pages)-->
    <link href="{{ asset('metronic7/plugins/global/plugins.bundle.rtl.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('metronic7/plugins/custom/prismjs/prismjs.bundle.rtl.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('metronic7/css/style.bundle.rtl.css') }}" rel="stylesheet" type="text/css" />
    <!--end::Global Theme Styles-->
    <!--begin::Layout Themes(used by all pages)-->
    <link href="{{ asset('metronic7/css/themes/layout/header/base/light.rtl.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('metronic7/css/themes/layout/header/menu/light.rtl.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('metronic7/css/themes/layout/brand/dark.rtl.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('metronic7/css/themes/layout/aside/dark.rtl.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('metronic7/css/custom.css') }}" rel="stylesheet" type="text/css"/>
    <!--end::Layout Themes-->
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" />
    <style>@font-face{
            font-family: DINNextLTArabic-Regular;
            src: url(/metronic7/css/fonts/DINNextLTArabic/DINNextLTArabic-Regular.woff2), url(/metronic7/css/fonts/DINNextLTArabic/DINNextLTArabic-Regular.woff) format("woff"), url(/metronic7/css/fonts/DINNextLTArabic/DINNextLTArabic-Regular.ttf) format("truetype");
            font-weight: 400;
            font-style: normal
        }
        @font-face{
            font-family: DINNextLTArabic-Medium;
            src: url(/metronic7/css/fonts/DINNextLTArabic/DINNextLTW23-Medium.woff) format("woff"), url(/metronic7/css/fonts/DINNextLTArabic/DINNextLTW23-Medium.ttf) format("truetype");
            font-weight: 400;
            font-style: normal
        }
    </style>
    @stack('head')
</head>
