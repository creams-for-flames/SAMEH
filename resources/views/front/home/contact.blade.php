<section class="cta-one mt-4">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="cta-one__inner wow fadeInUp" data-wow-delay="100ms" data-wow-duration="2500ms">
                    <div class="cta-one-shape-1"></div>
                    <div class="cta-one-shape-2"></div>
                    <div class="cta-one-shape-3"></div>
                    <div class="cta-one__left">
                        <p class="text-light mb-0">{!! settings("home.contact.{$local}.slogan") !!}</p>
                        <h2 class="cta-one__title">{!! settings("home.contact.{$local}.title") !!}</h2>
                    </div>
                    <div class="cta-one__right">
                        <a href="{{ route('contact') }}" class="cta-one__btn thm-btn" >{{ __('Contact us') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
