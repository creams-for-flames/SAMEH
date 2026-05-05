@php($dir=$local=='ar'?'rtl':'ltr')
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
@include('front.layout.og')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;500;600;700;800;900&display=swap"
      rel="stylesheet">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css"/>
<link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap/css/bootstrap.min.css') }}"/>
<link rel="stylesheet" href="{{ asset('assets/vendors/animate/animate.min.css') }}"/>
<link rel="stylesheet" href="{{ asset('assets/vendors/animate/custom-animate.css') }}"/>
<link rel="stylesheet" href="{{ asset('assets/vendors/fontawesome/css/all.min.css') }}"/>
<link rel="stylesheet" href="{{ asset('assets/vendors/jarallax/jarallax.css') }}"/>
<link rel="stylesheet" href="{{ asset('assets/vendors/jquery-magnific-popup/jquery.magnific-popup.css') }}"/>
<link rel="stylesheet" href="{{ asset('assets/vendors/nouislider/nouislider.min.css') }}"/>
<link rel="stylesheet" href="{{ asset('assets/vendors/nouislider/nouislider.pips.css') }}"/>
<link rel="stylesheet" href="{{ asset('assets/vendors/odometer/odometer.min.css') }}"/>
<link rel="stylesheet" href="{{ asset('assets/vendors/swiper/swiper.min.css') }}"/>
<link rel="stylesheet" href="{{ asset('assets/vendors/qutiiz-icons/style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendors/tiny-slider/tiny-slider.min.css') }}"/>
<link rel="stylesheet" href="{{ asset('assets/vendors/reey-font/stylesheet.css') }}"/>
<link rel="stylesheet" href="{{ asset('assets/vendors/owl-carousel/owl.carousel.min.css') }}"/>
<link rel="stylesheet" href="{{ asset('assets/vendors/owl-carousel/owl.theme.default.min.css') }}"/>
<link rel="stylesheet" href="{{ asset('assets/vendors/bxslider/jquery.bxslider.css') }}"/>
<link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-select/css/bootstrap-select.min.css') }}"/>
<link rel="stylesheet" href="{{ asset('assets/vendors/vegas/vegas.min.css') }}"/>
<link rel="stylesheet" href="{{ asset('assets/vendors/jquery-ui/jquery-ui.css') }}"/>
<link rel="stylesheet" href="{{ asset('assets/vendors/timepicker/timePicker.css') }}"/>
<link rel="stylesheet" href="{{ asset("assets/css/{$dir}/qutiiz.css") }}"/>
<link rel="stylesheet" href="{{ asset("assets/css/{$dir}/qutiiz-responsive.css") }}"/>
<link rel="shortcut icon" href="{{ asset('favicon.ico') }}"/>
<script>const htmlEl = document.querySelector("html");</script>
