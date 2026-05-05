@extends('front.layout.app')
@section('title',__('Projects'))
@section('content')
    <style>
        .blog-one__title{
            font-size: 18px;
            font-weight: bold;}
    </style>
    @include('front.layout.page-header',['title'=>__('Projects')])
    <div class="container py-5">
        @foreach(\App\Models\Category::where('type','project')->has('projects')->get() as $category)
            <section class="team-one py-4">
                <div class="team-one-container">
                    <div class="section-title text-center">
                        <span class="section-title__tagline">{!! $category->slogan !!}</span>
                        <h2 class="section-title__title">{!! $category->title !!}</h2>
                    </div>
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="team-one__carousel owl-theme owl-carousel">
                                @foreach($category->projects as $r)
                                    <div class="team-one__single">
                                        <div class="team-one__img">
                                            <a href="{{ $r->route }}">
                                                <img src="{{ img($r->img,'415x306') }}" alt="">
                                            </a>
                                        </div>
                                        <div class="team-one__content px-3">
                                            <h5 class="team-one__name main-darken">{!! \Illuminate\Support\Str::limit($r->title,35) !!}</h5>
                                            <a href="{{ $r->route }}" class="d-block thm-link mt-2">
                                                <i class="fal fa-plus"></i>
                                                <span class="small">{{ __('Read more') }}</span>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endforeach
    </div>
@endsection
@push('scripts')
@endpush
