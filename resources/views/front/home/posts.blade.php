@php($posts=\App\Models\Post::where('featured',1)->where('category_id','<>',7)->take(3)->get())
@php($meetings=\App\Models\Post::where('featured',1)->where('category_id',7)->take(3)->get())
<section class="qutiiz-ready">
    <div class="qutiiz-ready-bg-box">
        <div class="qutiiz-ready-bg jarallax" data-jarallax data-speed="0.2" data-imgPosition="50% 0%"
             style="background-image: url('{{ asset('assets/images/featureBg.png') }}')"></div>
    </div>
    <div class="container">
        <div class="qutiiz-ready__inner">
            <div class="qutiiz-ready__icon">
                <img src="{{ asset('assets/images/feature.png') }}" alt="feature icon">
            </div>
            <h2 class="qutiiz-ready__title">{{ settings("home.posts.{$local}.title") }}</h2>
        </div>
    </div>
</section>
<section class="financial-advice">
    <div class="financial-advice-bg"
         style="background-image: url('{{ asset('assets/images/shapes/financial-advice-shape.png') }}')"></div>
    <div class="container">
        <div class="financial-advice__tab-box tabs-box">
            <ul class="tab-buttons clearfix list-unstyled d-flex justify-content-center">
            <li data-tab="#latestNews" class="tab-btn active-btn">
                    <span >{{ __('Latest news') }}</span>
                </li>
                <li data-tab="#tvMeetings" class="tab-btn">
                    <span >{{ __('TV Press meetings') }}</span>
                </li>
            </ul>
            <div class="tabs-content">
                <div class="tab active-tab" id="latestNews">
                    <div class="tabs-content__inner">
                        <div class="row">
                            @foreach($posts as $r)
                                <div class="col-md-4">
                                    <div class="team-one__single m-0">
                                        <div class="team-one__img">
                                            <a href="{{ $r->route }}">
                                                <img src="{{ img($r->img,'415x306') }}" alt="{{ $r->ar_title }}">
                                            </a>
                                        </div>
                                        <div class="team-one__content px-3">
{{--                                            <p >--}}
{{--                                                <i class="fal fa-calendar-alt thm-link"></i>--}}
{{--                                                <span class="ml-2 d-inline-block"> {{ format_date('d M Y',$r->published_at) }} </span>--}}
{{--                                            </p>--}}
                                            <h5 class="team-one__name main-darken truncate" style="line-height: 30px">
                                                <a href="{{ $r->route }}">
                                                    {!! $r->title !!}
                                                </a>
                                            </h5>
                                            <a href="{{ $r->route }}" class="d-block thm-link mt-2">
                                                <i class="fal fa-plus"></i>
                                                <span class="small">{{ __('Read more') }}</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="tab " id="tvMeetings">
                    <div class="tabs-content__inner">
                        <div class="row">
                            @foreach($meetings as $r)
                                <div class="col-md-4">
                                    <div class="team-one__single m-0">
                                        <div class="team-one__img">
                                            <a href="{{ $r->route }}">
                                                <img src="{{ img($r->img,'415x306') }}" alt="">
                                            </a>
                                        </div>
                                        <div class="team-one__content px-3">
{{--                                            <p >--}}
{{--                                                <i class="fal fa-calendar-alt thm-link"></i>--}}
{{--                                                <span class="ml-2 d-inline-block"> {{ format_date('d M Y',$r->published_at) }} </span>--}}
{{--                                            </p>--}}
                                            <h5 class="team-one__name main-darken truncate" style="line-height: 30px">
                                                <a href="{{ $r->route }}">
                                                    {!! $r->title !!}
                                                </a>
                                            </h5>
                                            <a href="{{ $r->route }}" class="d-block thm-link mt-2">
                                                <i class="fal fa-plus"></i>
                                                <span class="small">{{ __('Read more') }}</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
