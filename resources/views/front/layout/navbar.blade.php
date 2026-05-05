@php($menu=\App\Models\Menu::with(['links'=>function($q){
    $q->where('parent_id',0)->with('children');
}])->find(1))
<header class="main-header clearfix">
    <nav class="main-menu clearfix">
        <div class="main-menu-wrapper clearfix">
            <div class="main-menu-wrapper__left">
                <div class="main-menu-wrapper__logo">
                    @if(optional(request()->route())->getName()=='home')
                        <h1 hidden>{!! settings("app.{$local}.name") !!}</h1>
                    @endif
                    <a href="{{ route('home') }}"> <img src="{{ asset('assets/images/logo.svg') }}"
                                                        style="max-width: 270px; max-height: 60px" alt=""> </a>
                </div>
                <div class="main-menu-wrapper__main-menu">
                    <a href="javascript:;" class="mobile-nav__toggler"> <i class="fa fa-bars"></i> </a>
                    <ul class="main-menu__list">
                        @foreach($menu->links as $r)
                            @if($r->children->count())
                                <li class="dropdown">
                                    <a href="javascript:;">
                                        <span class="ms-2">{!! $r->title !!}</span>
                                        <i class="d-none d-lg-inline fal fa-angle-down"></i>
                                    </a>
                                    <ul>
                                        @foreach($r->children as $c)
                                            <li><a href="/{{$local}}/{{ trim(@parse_url($c->link)['path'],'/') }}"
                                                   target="{{ $c->target }}">{!! $c->title !!}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                            @else
                                <li><a href="/{{$local}}/{{ trim(@parse_url($r->link)['path'],'/') }}"
                                       target="{{ $r->target }}">{!! $r->title !!}</a></li>
                            @endif
                        @endforeach
                        @if(app()->getLocale()=='ar')
                            <li>
                                <a href="{{ url('lang/en') }}">
                                    <span>{{ __('English') }}</span>
                                    <i class="fal fa-globe me-2"></i>
                                </a>
                            </li>
                        @else
                            <li>
                                <a href="{{ url('lang/ar') }}">
                                    <span>{{ __('Arabic') }}</span>
                                    <i class="fal fa-globe ms-2"></i>
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </nav>
</header>
<div class="stricky-header stricked-menu main-menu">
    <div class="sticky-header__content"></div>
</div>
