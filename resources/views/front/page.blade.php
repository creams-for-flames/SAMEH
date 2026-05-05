@extends('front.layout.app')
@include('front.layout.og',['record'=>$page])
@section('content')
    @include('front.layout.page-header',['title'=>$page->title,'bg'=>$page->bg])
    <section class="service-details">
        <div class="container">
            <div class="row">
                @if($page->show_side_menu && optional(optional($page->category)->pages)->count())
                    <div class="col-xl-4 col-lg-5">
                        <div class="service-details__sidebar">
                            <div class="service-details__sidebar-service">
                                <ul class="service-details__sidebar-service-list list-unstyled p-0">
                                    @foreach($page->category->pages->where('show_in_side_menu',1) as $r)
                                        <li class="{{ $r->id==$page->id?'current':'' }}">
                                            <a href="{{ $r->route }}">
                                                {!! $r->title !!}
                                                <span class="icon-right-arrow"></span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif
                <div
                    class="{{ $page->show_side_menu && optional(optional($page->category)->pages)->count()?'col-xl-8 col-lg-7':'col-12' }}">
                    <div class="service-details__right">
                        @if($page->img)
                            <div class="service-details__img">
                                <img src="{{ img($page->img) }}" alt="">
                            </div>
                        @endif
                        <div class="service-details__content">
                            {!! $page->details->body !!}
                        </div>
                    </div>
                    <div class="faq-page__single faq-page__single-last">
                        <div class="accrodion-grp faq-one-accrodion faq-one-accrodion1"
                             data-grp-name="faq-one-accrodion1">
                            @foreach($page->sub_pages as $r)
                                <div
                                    class="accrodion {{ $loop->index==0?'active':'' }} {{ $loop->last?'last-chiled':'' }}">
                                    <div class="accrodion-title">
                                        <h4 class="main-darken">{!! $r->title !!}</h4>
                                    </div>
                                    <div class="accrodion-content" style="">
                                        <div class="inner">
                                            {!! $r->details->body !!}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
{{--            @if($page->projects_category&&optional($page->projects_category->projects)->count())--}}
{{--                <div class="container">--}}
{{--                    <section class="team-one">--}}
{{--                        <div class="team-one-container">--}}
{{--                            <div class="section-title text-center">--}}
{{--                                <span class="section-title__tagline">{{ __('Latest projects and contracts') }}</span>--}}
{{--                                <h2 class="section-title__title">{{ __('Important projects') }}</h2>--}}
{{--                            </div>--}}
{{--                            <div class="row">--}}
{{--                                <div class="col-xl-12">--}}
{{--                                    <div class="team-one__carousel owl-theme owl-carousel">--}}
{{--                                        @foreach($page->projects_category->projects as $r)--}}
{{--                                            <div class="team-one__single">--}}
{{--                                                <div class="team-one__img">--}}
{{--                                                    <a href="{{ $r->route }}">--}}
{{--                                                        <img src="{{ img($r->img,'415x306') }}" alt="">--}}
{{--                                                    </a>--}}
{{--                                                </div>--}}
{{--                                                <div class="team-one__content px-3">--}}
{{--                                                    <h5 class="team-one__name main-darken truncate">{!! $r->title !!}</h5>--}}
{{--                                                    <a href="{{ $r->route }}" class="d-block thm-link mt-2">--}}
{{--                                                        <i class="fal fa-plus"></i>--}}
{{--                                                        <span class="small">{{ __('Read more') }}</span>--}}
{{--                                                    </a>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        @endforeach--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </section>--}}
{{--                </div>--}}
{{--            @endif--}}
        </div>
    </section>
@endsection
