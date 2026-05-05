@php($menu=\App\Models\Menu::with('links')->find(2))
<div class="site-footer__top-right-social">
    @foreach($menu->links as $r)
        <a href="{{ $r->link }}" target="_blank">
            {!! $r->icon !!}
        </a>
    @endforeach
</div>
