<div class="col-xl-5 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="400ms">
    <div class="footer-widget__column footer-widget__newsletter">
        <h3 class="footer-widget__title">{{ __('Newsletter') }}</h3>
        <form class="footer-widget__newsletter-form needs-validation ajax" novalidate method="post" action="{{ route('subscribe') }}">
            <div class="footer-widget__newsletter-input-box " >
{{--                <label>{{ __('Email address') }}</label>--}}
                <input type="email" name="email" required class="form-control cu-footer-input mt-3" placeholder="{{ __('Email address') }}">
                <button type="submit" class="footer-widget__newsletter-btn" disabled>
                    <i class="fal fa-paper-plane"></i>
                </button>
            </div>
        </form>
        <div class="footer-widget__newsletter-bottom pt-1">
            <input id="terms_and_conditions_check" type="checkbox">
            <div class="footer-widget__newsletter-bottom-text">
                <label class="fs-6" for="check">
                    {{__('I Accept')}}
                    <a style="color: #20c4f4!important;" href="javascript:;" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                        {{ __('Terms and condition') }}
                    </a>
                </label>
            </div>
        </div>
    </div>
</div>
