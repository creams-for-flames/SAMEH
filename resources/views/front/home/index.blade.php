@extends('front.layout.app')
@section('canonical',route('home'))

@section('content')
    @include('front.home.slider')
    @include('front.home.services')
    @include('front.home.get-to-know')
    @include('front.home.clients')
    @include('front.home.statistics')
    @include('front.home.why-choose-one')
{{--    @include('front.home.projects')--}}
    @include('front.home.posts')
    @include('front.home.contact')
@endsection
