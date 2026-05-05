<section class="main-slider">
    <div
        class="swiper-container thm-swiper__slider"
        data-swiper-options='
                    {
                        "slidesPerView": 1, "loop": true,
                        "effect": "fade",
                        "pagination": {
                            "el": "#main-slider-pagination",
                            "type": "bullets",
                            "clickable": true
                        },
                        "navigation": {
                            "nextEl": "#main-slider__swiper-button-next",
                            "prevEl": "#main-slider__swiper-button-prev"
                        },
                        "autoplay": {
                            "delay": 5000
                        }
                    }
                '
    >
        <div class="swiper-wrapper">
            @foreach(\App\Models\Slider::all() as $r)
                <div class="swiper-slide">
                    <div class="image-layer" style="background-image: url({{ img($r->img) }})"></div>
                    <div class="main-slider-border"></div>
                    <div class="main-slider-border main-slider-border-two"></div>
                    <div class="main-slider-border main-slider-border-three"></div>
                    <div class="main-slider-border main-slider-border-four"></div>
                    <div class="main-slider-border main-slider-border-five"></div>
                    <div class="main-slider-border main-slider-border-six"></div>
                    <div class="main-slider-shape-1"></div>
                    <div class="main-slider-shape-2"></div>
                    <div class="main-slider-shape-3"></div>
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="main-slider__content">
                                    <p>{{ __('Scientific & medical equipment house') }}</p>
                                    <h2>{!! $r->title !!}</h2>
                                    <a href="{{ $r->url }}" class="thm-btn" >{{ __('Read more') }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="swiper-pagination" id="main-slider-pagination"></div>
        <div class="main-slider__nav">
            <div class="swiper-button-prev" id="main-slider__swiper-button-next">
                <i class="icon-right-arrow reflect-ltr"></i>
                <span >{{ __( "Previous") }}</span>
            </div>
            <div class="swiper-button-next" id="main-slider__swiper-button-prev">
                <span >{{ __('Next') }}</span>
                <i class="icon-right-arrow reflect-rtl"></i>
            </div>
        </div>
    </div>
</section>
