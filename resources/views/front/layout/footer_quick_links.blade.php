@php($menu=\App\Models\Menu::with('links')->find(3))
<div class="col-xl-2 col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="200ms">
    <div class="footer-widget__column footer-widget__links clearfix">
        <h3 class="footer-widget__title">{{ __('Quick links') }}</h3>
        <ul class="footer-widget__links-list list-unstyled clearfix">
            @if (isset($menu) && $menu->links()->exists() )
            @foreach($menu->links->slice(0,ceil($menu->links->count()/2)) as $r)
                <li><a href="{{ $r->link }}">{!! $r->title !!}</a></li>
            @endforeach
            @endif

        </ul>
    </div>
</div>
<div class="col-xl-2 col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="300ms">
    <div class="footer-widget__column footer-widget__explore clearfix">
        <h3 class="footer-widget__title visibility-hidden">. </h3>
        <ul class="footer-widget__explore-list list-unstyled clearfix">
            @if (isset($menu) && $menu->links()->exists() )
            @foreach($menu->links->slice(ceil($menu->links->count()/2)) as $r)
                <li><a href="{{ $r->link }}">{!! $r->title !!}</a></li>
            @endforeach
            @endif
        </ul>
    </div>
</div>
