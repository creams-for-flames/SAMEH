@extends('admin.layout.app')
@section('title','لوحة التحكم')
@section('content')
    <div class="m-grid__item m-grid__item--fluid m-wrapper">
        <div class="m-content">
            <div class="col-md-12">
                <h1 class="text-muted"> 404 </h1>
                <div class="">
                    <h3 class="m--font-metal m--padding-buttom-2">لا يمكنك زيارة هذه الصفحة</h3>
                    <p class="m--font-secondary"> لا يمكننا العثور على الصفحة التي تبحث عنها.
                        <br>
                        <a href="{{ route('admin.dashboard') }}"> العودة الى لوحة الرئيسية</a></p>
                </div>
            </div>
        </div>
    </div>
@stop
