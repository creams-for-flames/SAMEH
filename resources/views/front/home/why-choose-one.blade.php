@php($page=\App\Models\Page::withoutGlobalScope(\App\Scopes\ActiveScope::class)->find(7))
@if($page)
    <section class="why-choose-one mb-5">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-6">
                    <div class="why-choose-one__left wow fadeInLeft" data-wow-delay="100ms" data-wow-duration="2500ms">
                        <div class="why-choose-one__img">
                            <img src="{{ img($page->img) }}" alt="{{ $page->title }}">
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6">
                    <div class="why-choose-one__right pt-5">
                        <div class="section-title text-left mb-3">
                            @if($page->slogan)
                            <span class="section-title__tagline">{!! $page->slogan !!}</span>
                            @endif
                            <h2 class="section-title__title main-darken" style="line-height: 46px"
                                >{!! $page->title !!}</h2>
                        </div>
                        <p class="why-choose-one__text">{!! $page->description !!}
                        </p>
                        <a href="/our-strategy" class="thm-btn mt-3">{{ __('Read more') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
