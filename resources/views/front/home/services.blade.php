@php($page=\App\Models\Page::find(1))
@if($page)
    <section class="services-one">
        <div class="services-one-shape wow slideInRight" data-wow-delay="100ms" data-wow-duration="2500ms">
            <img class="float-bob-x" src="{{ asset('assets/images/shapes/services-one-shape.png') }}" alt="{{ $page->title }}">
        </div>
        <div class="container">
            <div class="services-one__top">
                <div class="row">
                    <div class="col-xl-6 col-lg-6">
                        <div class="services-one__top-left">
                            <div class="section-title text-left">
                                <span class="section-title__tagline">{!! $page->slogan !!}</span>
                                <h2 class="section-title__title">{!! $page->title !!}</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6">
                        <div class="services-one__top-text-box">
                            <p class="services-one__top-text">{!! $page->description !!}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="services-one__bottom">
                <div class="row">
                    <div class="col-xl-12">
                        <ul class="list-unstyled services-one__list">
                            @if (isset($page) && $page->category()->exists() && $page->category->pages()->exists())
                            @foreach($page->category->pages()->where('id','<>',$page->id)->get() as $r)
                                <li class="services-one__single wow fadeInUp"
                                    data-wow-delay="{{ $loop->iteration }}00ms">
                                    <div class="services-one__icon">
                                        <img src="{{ $r->icon }}" alt="{{ $r->title }}">
                                    </div>
                                    <div class="services-one__count"></div>
                                    <h3 class="services-one__title">
                                        <a href="{{ $r->route }}">
                                            {!! $r->title !!}
                                        </a>
                                    </h3>
                                    <a class="services-one__arrow" href="{{ $r->route }}">
                                        <span class="icon-right-arrow reflect-rtl"></span>
                                    </a>
                                </li>
                            @endforeach

                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
