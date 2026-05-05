<style>
    .odometer-inside{
        direction: ltr;
    }
</style>
<section class="counter-one">
    <div class="services-one-shape wow slideInRight" data-wow-delay="100ms" data-wow-duration="2500ms">
        <img class="float-bob-x" src="{{ asset('assets/images/shapes/services-one-shape.png') }}" alt="services shape">
    </div>
    <div class="counter-one-shape-1"></div>
    <div class="counter-one-shape-2"></div>
    <div class="counter-one-shape-3"></div>
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <ul
                    class="list-unstyled counter-one__list thm-swiper__slider swiper-container"
                    data-swiper-options='{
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
                                        "spaceBetween": 0,
                                        "slidesPerView": 4
                                    }
                                }
                            }'
                >
                    <div class="swiper-wrapper">
                        @foreach(\App\Models\Statistic::all() as $r)
                            <li class="swiper-slide counter-one__single wow fadeInUp" data-wow-delay="100ms">
                                <div class="counter-one__icon">
                                    <img src="{{ img($r->icon) }}" alt="{{ $r->title }}" class="img-fluid">
                                </div>
                                <h3 class="odometer" data-count="{{ $r->counter }}">00</h3>
                                <p class="counter-one__text">{!! $r->title !!}</p>
                            </li>
                        @endforeach
                    </div>
                </ul>
            </div>
        </div>
    </div>
</section>
