@php($page=\App\Models\Page::find(31))
@if($page)
    <section class="get-to-know">
        <div class="container">
            <div class="row">
                <div class="col-xl-6">
                    <div class="get-to-know__left wow slideInLeft" data-wow-delay="100ms" data-wow-duration="2500ms">
                        <div class="get-to-know__img">
                            <img src="{{ img($page->img) }}" alt="{{ $page->title }}">
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="get-to-know__right">
                        <div class="section-title text-left">
                            <span class="section-title__tagline" >{!! $page->slogan !!}</span>
                            <h2 class="section-title__title main-darken">{!! $page->title !!}</h2>
                        </div>
                        <p class="get-to-know__text-2 small">
                            {!! $page->description !!}
                        </p>
                        <div class="get-to-know__person">
                            <a href="{{ url('about') }}" class="thm-btn">{{ __('Read more') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
