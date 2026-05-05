<section class="page-header">
    <div class="page-header-bg" style="background-image: url({{ img(@$bg?$bg:'assets/images/header.png','2000x600') }})"></div>
    <div class="page-header-border"></div>
    <div class="page-header-border page-header-border-two"></div>
    <div class="page-header-border page-header-border-three"></div>
    <div class="page-header-border page-header-border-four"></div>
    <div class="page-header-border page-header-border-five"></div>
    <div class="page-header-border page-header-border-six"></div>

    <div class="page-header-shape-1"></div>
    <div class="page-header-shape-2"></div>
    <div class="page-header-shape-3"></div>
    <div class="container">
        <div class="page-header__inner">
            <ul class="thm-breadcrumb list-unstyled">
                <li><a href="{{ route('home') }}">{{ __('Home') }}</a></li>
                <li class="active">{!! \Illuminate\Support\Str::limit($title,50) !!}</li>
            </ul>
            <h1>{!! $title !!}</h1>
        </div>
    </div>
</section>
