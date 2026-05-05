@php($projects=\App\Models\Project::where('featured',1)->get())
@if($projects->count())
    <div class="container">
        <section class="team-one">
            <div class="team-one-container">
                <div class="section-title text-center">
                    <span class="section-title__tagline">{!! settings("home.projects.{$local}.slogan") !!}</span>
                    <h2 class="section-title__title">{!! settings("home.projects.{$local}.title") !!}</h2>
                </div>
                <div class="row">
                    <div class="col-xl-12">
                        <div class="team-one__carousel owl-theme owl-carousel">
                            @foreach($projects as $r)
                                <div class="team-one__single">
                                    <div class="team-one__img">
                                        <a href="{{ $r->route }}">
                                            <img src="{{ img($r->img,'415x306') }}" alt="">
                                        </a>
                                    </div>
                                    <div class="team-one__content px-3">
                                        <h5 class="team-one__name main-darken truncate">{!! $r->title !!}</h5>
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
    </div>
@endif
