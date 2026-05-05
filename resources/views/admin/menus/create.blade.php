@extends('admin.layout.app')
@section('menu_item_active','menus')
@section('title','القوائم')
@section('breadcrumb')
    <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
        <li class="breadcrumb-item">
            <a href="" class="text-muted">الرئيسية</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('admin.menus.index') }}" class="text-muted">القوائم</a>
        </li>
        <li class="breadcrumb-item">
            اضافة
        </li>
    </ul>
@endsection
@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="d-flex flex-column-fluid">
            <div class="container">
                <form class="ajax needs-validation" id="kt_form" method="post" novalidate
                      data-notify="true"
                      action="{{ route('admin.menus.store') }}">
                    @csrf
                    <div class="card card-custom card-sticky" id="kt_page_sticky_card">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label">
                                    إضافة قائمة
                                </h3>
                            </div>
                            <div class="card-toolbar">
                                <button type="submit" name="status" value="1"
                                        class="btn btn-primary font-weight-bolder">
                                    <i class="ki ki-check icon-sm"></i>حفظ
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-10 mx-auto">
                                    <div class="my-5">
                                        <div class="form-group">
                                            <label>الاسم</label>
                                            <div>
                                                <input class="form-control" type="text" name="title"
                                                       value="{{ old('title') }}"
                                                       placeholder="الاسم"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
@endpush
