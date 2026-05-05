@extends('front.layout.app')
@section('title',__('Media center'))
@section('content')
    <style>
        .blog-one__title{
            font-size: 18px;
            font-weight: bold;}
        .blog-one__img{
            background-color:unset;
        }
    </style>
    @include('front.layout.page-header',['title'=>__('Media center')])
    <section class="service-details">
        <div class="container">
            <div class="row">
                <div class="col-xl-4 col-lg-5">
                    <div class="service-details__sidebar">
                        <div class="service-details__sidebar-service">
                            <ul class="service-details__sidebar-service-list list-unstyled p-0">
                                @foreach(\App\Models\Category::where('type','post')->get() as $r)
                                    <li class="{{ $r->id==$category->id?'current':'' }}">
                                        <a href="{{ route('post_category',[$r->id,$r->slug]) }}">
                                            {!! $r->title !!}
                                            <span class="icon-right-arrow"></span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-8 col-lg-7">
                    <section class="blog-one blog-one__blog-page pt-0">
                        <div class="row infinit">
                            @foreach($result_set as $r)
                                <div class="item col-6 wow fadeInUp" data-wow-delay="{{ $r->iteration }}00ms">
                                    <div class="blog-one__single">
                                        <div class="blog-one__img">
                                            <img src="{{ img($r->img,'370x265') }}" alt="">
                                            <a href="{{ $r->route }}">
                                                <span class="blog-one__plus"></span>
                                            </a>
{{--                                            <div class="blog-one__date">--}}
{{--                                                <p>{{ format_date('d',$r->created_at) }}--}}
{{--                                                    <br> {{ format_date('M',$r->created_at) }}</p>--}}
{{--                                            </div>--}}
                                        </div>
                                        <div class="blog-one__content">
                                            <ul class="list-unstyled blog-one__meta p-0">
                                                <li><a href="{{ $r->route }}"><i
                                                            class="far fa-folder-open"></i> {!! @$r->category->title !!}
                                                    </a></li>
                                            </ul>
                                            <h4 class="blog-one__title mb-0">
                                                <a href="{{ $r->route }}">{!! $r->title !!}</a>
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        {!! $result_set->links() !!}
                    </section>
                </div>
            </div>
        </div>
    </section>
    @if($result_set->hasMorePages())
        <a class="pagination__next" style="display: none;"
           href="{{ $result_set->nextPageUrl() }}">Next page</a>
    @endif
@endsection
@push('scripts')
    @if($result_set->hasMorePages())
        <script type="text/javascript"
                src="https://unpkg.com/infinite-scroll@4.0.1/dist/infinite-scroll.pkgd.min.js"></script>
        <script>
            let $elem = document.querySelector('.infinit');
            let $content = new InfiniteScroll($elem, {
                path: '.pagination__next',
                append: '.infinit .item',
                scrollThreshold: true,
            });
            $content.on('append', function (response, path, items) {
                halImagesLoaded();
            });
        </script>
    @endif
@endpush
