@extends('front.layout.app')
@include('front.layout.og',['record'=>$project])
@section('content')
    @include('front.layout.page-header',['title'=>$project->title,'bg'=>$project->bg])
    <section class="service-details">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="service-details__right">
                        @if($project->img)
                            <div class="service-details__img">
                                <img src="{{ img($project->img) }}" alt="">
                            </div>
                        @endif
                        <div class="row mt-5">
                            <div class="col-xl-9 col-lg-8">
                                <div class="service-details__content ">
                                    {!! $project->details->body !!}
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-4 bg-gray-100">
                                <div class="service-details__sidebar-service">
                                    @if($project->client)
                                        <p class="text-dark small fw-bold mb-1">العميل</p>
                                        <p class="small">{!! $project->client !!}</p>
                                    @endif
                                    @if($project->category)
                                        <p class="text-dark small fw-bold mb-1">نطاق الأعمال</p>
                                        <p class="small">{!! $project->category->title !!}</p>
                                    @endif
                                    {{--                                    @if($project->date)--}}
                                    {{--                                        <p class="text-dark small fw-bold mb-1">التاريخ</p>--}}
                                    {{--                                        <p class="small">{!! $project->date !!}</p>--}}
                                    {{--                                    @endif--}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
