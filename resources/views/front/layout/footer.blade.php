<footer class="site-footer">
    <div class="site-footer__top">
        <div class="container">
            <div class="site-footer__top-inner">
                <div class="site-footer__top-left">
                    <div class="site-footer__top-logo">
                        <a href="{{ route('home') }}"><img src="{{ asset('assets/images/logo.svg') }}"
                                                           style="height: 60px" alt=""></a>
                    </div>
                </div>
                <div class="site-footer__top-right">
                    @include('front.layout.footer_social')
                </div>
            </div>
        </div>
    </div>
    <div class="site-footer__middle">
        <div class="site-footer-shape"
             style="background-image: url({{ asset('assets/images/shapes/site-footer-shape.png') }})"></div>
        <div class="container">
            <div class="site-footer__middle-inner">
                <div class="row">
                    <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                        <div class="footer-widget__column footer-widget__about">
                            <h3 class="footer-widget__title">{!! settings("app.{$local}.name") !!}</h3>
                            <div class="footer-widget__about-text-box">
                                <a class="footer-widget__about-text"
                                   href="{{ url("$local/about") }}">{!! settings("app.{$local}.description") !!}</a>
                            </div>
                            <ul class="footer-widget__about-contact list-unstyled">
                                <li>
                                    <div class="icon">
                                        <i class="fal fa-map-marker-alt"></i>
                                    </div>
                                    <div class="text">
                                        <p>{!! settings("contact.{$local}.address") !!}</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <i class="fal fa-phone"></i>
                                    </div>
                                    <div class="text numberDirection">
                                        <a href="tel:{{ settings('contact.phone') }}"> {{ settings('contact.phone') }} </a>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <i class="fal fa-envelope"></i>
                                    </div>
                                    <div class="text">
                                        <a href="mailto:{{ settings('contact.email') }}">{{ settings('contact.email') }}</a>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    @include('front.layout.footer_quick_links')
                    @include('front.layout.footer_subscribe')
                </div>
            </div>
            <div class="site-footer__bottom">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="site-footer__bottom-inner justify-content-center">
                            <div class="site-footer__bottom-left">
                                <p class="site-footer__bottom-text text-white">
                                    {!! str_replace('[Year]',date('Y'),settings("app.{$local}.copyright")) !!}
                                </p>
                            </div>
                            {{--                            <div class="site-footer__bottom-right">--}}
                            {{--                                <p class="site-footer__bottom-text ">Website by: <a href="https://dreams.com.sa"--}}
                            {{--                                                                                    target="_blank" class="text-white">Dreams</a>--}}
                            {{--                                </p>--}}
                            {{--                            </div>--}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<div class="modal fade " id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
     aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-0">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">{{ __('Terms and condition') }}</h5>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @php($terms=\App\Models\Page::find(40))
                @if($terms)
                    <p>{!! $terms->description !!}</p>
                    <a href="{{ $terms->route }}" style="color: #0d6efd;" target="_blank">{{ __('Read more') }}</a>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>
            </div>
        </div>
    </div>
</div>
