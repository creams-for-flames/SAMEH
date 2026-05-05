@if(isset($record))
    <title>{!! $record->title !!} | {!! settings("app.{$local}.name") !!}</title>
    <link rel="canonical" href="{{ $record->route }}">
    <meta name="description" content="{{ $record->description }}"/>
{{--    <meta name="keywords" content="{{ $record->tags->pluck('title')->implode(',') }}"/>--}}
@else
    @hasSection('title')
        <title>@yield('title') | {!! settings("app.{$local}.name") !!}</title>
    @else
        <title>{!! settings("app.{$local}.name") !!}</title>
    @endif
    @hasSection('canonical')
        <link rel="canonical" href="@yield('canonical')">
    @endif
    @hasSection('description')
        <meta name="description" content="@yield('description')"/>
    @endif
    @hasSection('keywords')
        <meta name="keywords" content="@yield('keywords')"/>
    @endif
@endif
<meta name="robots" content="noodp,noydir"/>
<meta name="robots" content="index,follow"/>
<meta name="robots" content="ALL"/>
