<section class="brand-one">
    <div class="container">
        <div class="section-title text-center">
            <span class="section-title__tagline">{{ __('Clients we are proud to serve') }}</span>
            <h2 class="section-title__title main-darken">{{ __('Our Clients') }}</h2>
        </div>
        <div class="thm-swiper__slider swiper-container" data-swiper-options='{
                            "spaceBetween": 100,
                            "slidesPerView": 5,
                            "autoplay": { "delay": 5000 },
                            "breakpoints": {
                                "0": {
                                    "spaceBetween": 50,
                                    "slidesPerView": 1
                                },
                                "375": {
                                    "spaceBetween": 50,
                                    "slidesPerView": 1
                                },
                                "575": {
                                    "spaceBetween": 50,
                                    "slidesPerView": 1
                                },
                                "767": {
                                    "spaceBetween": 50,
                                    "slidesPerView": 2
                                },
                                "991": {
                                    "spaceBetween": 50,
                                    "slidesPerView": 5
                                },
                                "1199": {
                                    "spaceBetween": 85,
                                    "slidesPerView": 4
                                }
                            }
                        }'>
            <div class="swiper-wrapper">
                @foreach(\App\Models\Client::all() as $r)
                    <div class="swiper-slide">
                        <a href="{{ $r->url?:'javascript:;' }}">
                            <img src="{{ img($r->img) }}" alt="{{ $r->name }}">
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
