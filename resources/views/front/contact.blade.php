@extends('front.layout.app')
@section('content')
    @include('front.layout.page-header',['title'=>__('Contact us')])
    <!--Contact Info Start-->
    <section class="contact-info">
        <div class="container">
            <div class="row">
                <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="100ms">
                    <!--Contact Info Single-->
                    <div class="contact-info__single">
                        <div class="contact-info__icon">
                            <i class="fal fa-map-marker-alt text-white fa-3x"></i>
                        </div>
                        <h3 class="contact-info__title" >{{ __('Address') }}</h3>
                        <p class="contact-info__text">{!! settings("contact.{$local}.address") !!}</p>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="200ms">
                    <!--Contact Info Single-->
                    <div class="contact-info__single">
                        <div class="contact-info__icon">
                            <i class="fal fa-envelope text-white fa-3x"></i>
                        </div>
                        <h3 class="contact-info__title">{{ __('Email address') }}</h3>
                        <p class="contact-info__text">{!! settings("contact.email") !!}</p>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 wow fadeInUp" data-wow-delay="300ms">
                    <!--Contact Info Single-->
                    <div class="contact-info__single contact-info__single-last">
                        <div class="contact-info__icon">
                            <i class="fal fa-phone text-white fa-3x"></i>
                        </div>
                        <h3 class="contact-info__title">{{ __('Phone number') }}</h3>
                        <p class="m-0 numberDirection"><a href="tel:{!! settings("contact.phone") !!}" class="contact-info__phone">{!! settings("contact.phone") !!}</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--Contact Info End-->
    <!--contact Page Start-->
    <section class="contact-page contact-page-two">
        <div class="container">
            <div class="section-title text-center">
                <span class="section-title__tagline" >{!! settings("home.contact.{$local}.slogan") !!}</span>
                <h2 class="section-title__title" >{!! settings("home.contact.{$local}.title") !!}</h2>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="contact-page__form">
                        <div class="alert alert-success d-none" role="alert" id="contactAlert"></div>
                        <form action="{{ route('contact') }}" class="comment-one__form ajax needs-validation"
                              novalidate="novalidate" data-after-submit="show_notification">
                            @csrf
                            <div class="row">
                                <div class="col-xl-6">
                                    <div class="comment-form__input-box">
                                        <label >{{ __('Full name') }}</label>
                                        <input type="text" name="name" data-input class="form-control" required>
                                        <div class="invalid-feedback">{{ __('Please check your input') }}</div>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="comment-form__input-box">
                                        <label >{{ __('Email address') }}</label>
                                        <input type="email" name="email" data-input class="form-control" required>
                                        <div class="invalid-feedback">{{ __('Please check your input') }}</div>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="comment-form__input-box">
                                        <label >{{ __('Phone number') }}</label>
                                        <input type="text" name="phone" class="form-control" required>
                                        <div class="invalid-feedback">{{ __('Please check your input') }}</div>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="comment-form__input-box">
                                        <label >{{ __('Address') }}</label>
                                        <input type="email" name="address" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="comment-form__input-box">
                                        <label >{{ __('Subject') }}</label>
                                        <textarea name="details" class="form-control" required></textarea>
                                        <div class="invalid-feedback">{{ __('Please check your input') }}</div>
                                    </div>
                                    <button type="submit" class="thm-btn comment-form__btn mt-4"
                                            >{{ __('Send message') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('scripts')
    <script>
        function show_notification($form, $response) {
            if ($response.status) {
                $form.removeClass('was-validated')
                $('#contactAlert').html('{{__('Thank you for trusting us, we will contact you soon')}}')
                $('#contactAlert').removeClass('d-none');
                $([document.documentElement, document.body]).animate({
                    scrollTop: $("#contactAlert").offset().top - 300
                }, 500);
            }
        }
    </script>
@endpush
