@extends('front.layout.app')
@include('front.layout.og',['record'=>$post])
@section('content')
    <style>
        .sidebar__post-content h3 a{
            font-size: 15px;
        }
        .sidebar__post-image{
            background-color: unset;
        }
    </style>
    @include('front.layout.page-header',['title'=>__($post->title)])
    <section class="blog-details">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 col-lg-7">
                    <div class="blog-details__left">
                        <div class="blog-details__img">
                            <img src="{{ img($post->img,'777x428') }}" alt="" style="mix-blend-mode:unset">
                            {{--                            <div class="blog-details__date-box">--}}
                            {{--                                <p>{{ format_date('d',$post->published_at) }}--}}
                            {{--                                    <br> {{ format_date('M',$post->published_at) }}</p>--}}
                            {{--                            </div>--}}
                        </div>
                        <div class="blog-details__content">
                            @if($post->category)
                                <ul class="list-unstyled blog-details__meta p-0">
                                    <li>
                                        <a href="{{ route('post_category',[$post->category->id,$post->category->slug]) }}"><i
                                                class="far fa-folder-open"></i> {!! $post->category->title !!}</a></li>
                                </ul>
                            @endif
                            <h3 class="blog-details__title">{!! $post->title !!}</h3>
                            <div class="blog-details__text-1">
                                {!! $post->details->body !!}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-5">
                    <div class="sidebar">
                        <div class="sidebar__single sidebar__post">
                            <h3 class="sidebar__title">{{ __('Latest Posts') }}</h3>
                            <ul class="sidebar__post-list list-unstyled p-0">
                                @foreach(\App\Models\Post::where('id','<>',$post->id)->take(3)->get() as $r)
                                    <li>
                                        <div class="sidebar__post-image">
                                            <img src="{{ img($r->img,'70x74') }}" alt="">
                                        </div>
                                        <div class="sidebar__post-content">
                                            <h3>
                                                <a href="{{ $r->route }}" class="small">{!! $r->title !!}</a>
                                            </h3>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
