<!DOCTYPE html>
<html lang="ar" direction="rtl" style="direction: rtl">
<head>
    <base href="/">
    <title>{{ settings('app.name') }} | @yield('title')</title>
    <meta charset="utf-8"/>
    <meta name="description" content="{{ settings('app.description') }}"/>
    <meta name="keywords" content="{{ settings('app.description') }}"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <meta property="og:locale" content="ar_SA"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ settings('app.name') }}"/>
    <meta property="og:url" content="{{ url()->current() }}"/>
    <meta property="og:site_name" content="{{ settings('app.name') }}"/>
    <link rel="canonical" href="{{ url()->current() }}"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700"/>
    <link href="{{ asset('metronic7/css/pages/login/login-3.css') }}" rel="stylesheet" type="text/css"/>
    <link href="{{ asset('metronic7/plugins/global/plugins.bundle.rtl.css') }}" rel="stylesheet" type="text/css"/>
    <link href="{{ asset('metronic7/plugins/custom/prismjs/prismjs.bundle.rtl.css') }}" rel="stylesheet"
          type="text/css"/>
    <link href="{{ asset('metronic7/css/style.bundle.rtl.css') }}" rel="stylesheet" type="text/css"/>
    <link href="{{ asset('metronic7/css/custom.css') }}" rel="stylesheet" type="text/css"/>
    <link rel="shortcut icon" href="{{ asset('favicon.png') }}"/>
    <style>@font-face{
            font-family: DINNextLTArabic-Regular;
            src: url({{ asset('metronic7/css/fonts/DINNextLTArabic/DINNextLTArabic-Regular.woff2') }}), url({{ asset('metronic7/css/fonts/DINNextLTArabic/DINNextLTArabic-Regular.woff') }}) format("woff"), url({{ asset('metronic7/css/fonts/DINNextLTArabic/DINNextLTArabic-Regular.ttf') }}) format("truetype");
            font-weight: 400;
            font-style: normal
        }
        @font-face{
            font-family: DINNextLTArabic-Medium;
            src: url({{ asset('metronic7/css/fonts/DINNextLTArabic/DINNextLTW23-Medium.woff') }}) format("woff"), url({{ asset('metronic7/css/fonts/DINNextLTArabic/DINNextLTW23-Medium.ttf') }}) format("truetype");
            font-weight: 400;
            font-style: normal
        }
    </style>
</head>
<body id="kt_body"
      class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading">
<div class="d-flex flex-column flex-root">
    <div class="login login-3 wizard d-flex flex-column flex-lg-row flex-column-fluid">
        <div class="login-aside d-flex flex-column flex-row-auto" style="background-color: #3699ff;">
            <div class="d-flex flex-column-auto flex-column pt-lg-40 pt-15">
                <a href="#" class="login-logo text-center pt-lg-25 pb-10">
                    <img src="{{ asset('assets/images/logo.png') }}" class="max-h-70px" alt=""/>
                </a>
            </div>
            <div class="aside-img d-flex flex-row-fluid bgi-no-repeat bgi-position-x-center"
                 style="background-position-y: calc(100% + 5rem); background-image: url({{ asset('metronic7/media/svg/illustrations/login-visual-5.svg') }})"></div>
        </div>
    @yield('content')
    </div>
</div>
<script>var HOST_URL = "{{ url('') }}",APP_URL="{{ route('admin') }}";</script>
<script>var KTAppSettings = {
        "breakpoints": {"sm": 576, "md": 768, "lg": 992, "xl": 1200, "xxl": 1400},
        "colors": {
            "theme": {
                "base": {
                    "white": "#ffffff",
                    "primary": "#3699ff",
                    "secondary": "#e5eaee",
                    "success": "#1bc5bd",
                    "info": "#8950fc",
                    "warning": "#ffa800",
                    "danger": "#f64e60",
                    "light": "#e4e6ef",
                    "dark": "#181c32"
                },
                "light": {
                    "white": "#ffffff",
                    "primary": "#e1f0ff",
                    "secondary": "#ebedf3",
                    "success": "#c9f7f5",
                    "info": "#eee5ff",
                    "warning": "#fff4de",
                    "danger": "#ffe2e5",
                    "light": "#f3f6f9",
                    "dark": "#d6d6e0"
                },
                "inverse": {
                    "white": "#ffffff",
                    "primary": "#ffffff",
                    "secondary": "#3f4254",
                    "success": "#ffffff",
                    "info": "#ffffff",
                    "warning": "#ffffff",
                    "danger": "#ffffff",
                    "light": "#464e5f",
                    "dark": "#ffffff"
                }
            },
            "gray": {
                "gray-100": "#f3f6f9",
                "gray-200": "#ebedf3",
                "gray-300": "#e4e6ef",
                "gray-400": "#d1d3e0",
                "gray-500": "#b5b5c3",
                "gray-600": "#7e8299",
                "gray-700": "#5e6278",
                "gray-800": "#3f4254",
                "gray-900": "#181c32"
            }
        },
        "font-family": "Poppins"
    };</script>
<script src="{{ asset('metronic7/plugins/global/plugins.bundle.js') }}"></script>
<script src="{{ asset('metronic7/plugins/custom/prismjs/prismjs.bundle.js') }}"></script>
<script src="{{ asset('metronic7/js/scripts.bundle.js') }}"></script>
<script src="{{ asset('metronic7/js/custom.js') }}"></script>
@stack('script')
</body>
</html>
