@extends('admin.layout.app')
@section('menu_item_active','roles')
@section('title','أدوار المشرفين')
@section('breadcrumb')
    <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
        <li class="breadcrumb-item">
            <a href="" class="text-muted">الرئيسية</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('admin.roles.index') }}" class="text-muted">أدوار المشرفين</a>
        </li>
        <li class="breadcrumb-item">
            تعديل
        </li>
    </ul>
@endsection
@push('head')
    <style>
        .table th, .table td{
            padding: 1rem;
        }
    </style>
@endpush
@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="d-flex flex-column-fluid">
            <div class="container">
                <form class="ajax needs-validation" id="kt_form" method="post" novalidate
                      data-notify="true"
                      action="{{ route('admin.roles.update',$role) }}">
                    @csrf
                    @method('PUT')
                    <div class="card card-custom card-sticky" id="kt_page_sticky_card">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label">
                                    تعديل دور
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
                            <div class="m-form m-form--label-align-right m-form--state-">
                                <div class="form-group">
                                    <label class="col-form-label">الاسم</label>
                                    <input type="text" class="form-control m-input--square" name="name"
                                           value="{{ $role->name }}" required>
                                </div>
                                <div class="table-responsive m-badge-bordered--primary ">
                                    <table class="table table-striped table-hover border">
                                        <thead>
                                        <tr>
                                            <th class="text-left checkbox-inline">
                                                <label
                                                    class="checkbox checkbox-outline checkbox-success justify-content-center">
                                                    <input id="checkAll" type="checkbox">
                                                    <span></span>
                                                    التطبيقات
                                                </label>
                                            </th>
                                            <th class="text-center">عرض</th>
                                            <th class="text-center">اضافة</th>
                                            <th class="text-center">تعديل</th>
                                            <th class="text-center">حذف</th>
                                            <th class="text-center">تفعيل/تعطيل</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($routes as $k=>$app)
                                            @if(is_array($app))
                                                <tr>
                                                    <td class="text-left checkbox-list">
                                                        <label class="checkbox checkbox-outline checkbox-success">
                                                            <input type="checkbox"
                                                                   class="app">
                                                            <span></span>
                                                            {{ trans('app.tables.'.$k) }}
                                                        </label>
                                                    </td>
                                                    @foreach(['index','create','edit','destroy','status'] as $r)
                                                        <td class="text-center">
                                                            <label
                                                                class="checkbox checkbox-outline checkbox-success justify-content-center">
                                                                <input type="checkbox"
                                                                       @if(!in_array("admin.{$k}.$r",$app))
                                                                       disabled
                                                                       @endif
                                                                           @if(in_array("admin.$k.$r",$role_routes))
                                                                           checked
                                                                           @endif
                                                                       name="routes[]"
                                                                       value="admin.{{ $k }}.{{$r}}">
                                                                <span></span>
                                                            </label>
                                                        </td>

                                                    @endforeach
                                                </tr>
                                            @else
                                                <input type="hidden" name="routes[]" value="{{ $app }}">
                                            @endif
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="row d-none">
                                <div class="col">
                                    <label class="checkbox checkbox-outline checkbox-success"
                                           style="margin-right: 9px;">
                                        <input id="other_permissions" type="checkbox">صلاحيات اخرى
                                        <span></span>
                                    </label>
                                    <div class="m-scrollable" data-scrollable="true" style="height: 400px">
                                        <div class="table-responsive m-badge-bordered--primary ">
                                            <table class="table table-striped table-hover border">
                                                <tbody>
                                                @foreach($routes as $k=>$app)
                                                    @if(is_array($app))
                                                        @foreach($app as $r)
                                                            @if(!in_array($r,["admin.{$k}.index","admin.{$k}.create","admin.{$k}.store","admin.{$k}.edit","admin.{$k}.update","admin.{$k}.destroy","admin.{$k}.trash","admin.{$k}.status","admin.{$k}.show"]))
                                                                <tr>
                                                                    <td class="text-left">
                                                                        <label
                                                                            class="checkbox checkbox-outline checkbox-success">
                                                                            <input type="checkbox"
                                                                                   class="other_permissions"
                                                                                   name="routes[]"
                                                                                   value="{{ $r }}"> {{ trans("app.other_routes.{$r}") }}
                                                                            <span></span>
                                                                        </label>
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                @endforeach
                                                </tbody>
                                            </table>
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
    <script type="text/javascript">
        $(document).on('change', '#other_permissions', function (event) {
            var $checked = $(this).prop('checked');
            $('input.other_permissions').prop('checked', $checked);
            $('input.other_permissions').trigger('change')
        });
        $(document).on('change', '.app', function (event) {
            var $checked = $(this).prop('checked');
            $(this).closest('tr').find('input[type="checkbox"]:not([disabled])').prop('checked', $checked)
        });
        $(document).on('change', '#checkAll', function (event) {
            var $checked = $(this).prop('checked');
            $(this).closest('table').find('input[type="checkbox"]:not([disabled])').prop('checked', $checked)
        });
    </script>
@endpush
