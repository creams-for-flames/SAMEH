@extends('admin.layout.app')
@section('content')
    <?php $inputs = request()->all();?>
    {{--    {{ dd() }}--}}
    <div class="m-grid__item m-grid__item--fluid m-wrapper">
        <div class="m-subheader ">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h3 class="m-subheader__title m-subheader__title--separator">المشرفين</h3>
                    <ul class="m-subheader__breadcrumbs m-nav m-nav--inline">
                        <li class="m-nav__item m-nav__item--home">
                            <a href="{{ route('admin.dashboard') }}" class="m-nav__link m-nav__link--icon">
                                <i class="m-nav__link-icon la la-home"></i>
                            </a>
                        </li>
                        <li class="m-nav__separator">-</li>
                        <li class="m-nav__item">
                            <a href="{{ route('admin.admins.index') }}" class="m-nav__link">
                                <span class="m-nav__link-text">المشرفين</span>
                            </a>
                        </li>
                        <li class="m-nav__separator">-</li>
                        <li class="m-nav__item">
                            <a class="m-nav__link">
                                <span class="m-nav__link-text">سلة المهملات</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="m-content">
            <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">
                                بحث متقدم
                            </h3>
                        </div>
                    </div>
                    <div class="m-portlet__head-tools">
                        <ul class="m-portlet__nav">
                            <li class="m-portlet__nav-item">
                                <a href="{{ route('admin.admins.create') }}"
                                   class="btn btn-focus m-btn m-btn--custom m-btn--pill m-btn--icon m-btn--air">
                                    <span>
                                        <i class="la la-plus"></i>
                                        <span>ملف جديد</span>
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <form class="m-form m-form--fit m--margin-bottom-20">
                        <div class="row m--margin-bottom-20">
                            <div class="col-lg-3 m--margin-bottom-10-tablet-and-mobile">
                                <label>كلمة البحث</label>
                                <input type="text" class="form-control m-input" placeholder="مثال: غزة" name="q"
                                       value="{{ request()->input('q') }}">
                            </div>
                            <div class="col-lg-3 m--margin-bottom-10-tablet-and-mobile">
                                <label>المشرف:</label>
                                <select class="form-control m-input m-select2" name="admin_id">
                                    <option value="">اختر</option>
                                    @foreach($admins as $r)
                                        <option
                                            value="{{ $r->id }}" {{ @$inputs['admin_id']==$r->id?'selected':'' }}>{{ $r->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-3 m--margin-bottom-10-tablet-and-mobile">
                                <label>حذف بواسطة:</label>
                                <select class="form-control m-input m-select2" name="deleted_by">
                                    <option value="">اختر</option>
                                    @foreach($admins as $r)
                                        <option
                                            value="{{ $r->id }}" {{ @$inputs['deleted_by']==$r->id?'selected':'' }}>{{ $r->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="m-separator m-separator--md m-separator--dashed"></div>
                        <div class="row">
                            <div class="col-lg-12">
                                <button class="btn btn-brand m-btn m-btn--icon">
                                    <span>
                                        <i class="la la-search"></i>
                                        <span>بحث</span>
                                    </span>
                                </button>
                                @if(request()->input())
                                    <a href="{{ route('admin.admins.trash') }}"
                                       class="btn btn-secondary m-btn m-btn--icon">
                                    <span>
                                        <i class="la la-close"></i>
                                        <span>إعادة تعيين</span>
                                    </span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                    <div class="table-responsive m-badge-bordered--primary ">
                        <table class="table table-striped table-hover border"
                               data-sort-url="{{ route('admin.sort','admins') }}" data-transfer-model="admins" >
                            <thead>
                            <tr>
                                <th>العنوان</th>
                                <th>المشرف</th>
                                <th>حذف بواسطة</th>
                                <th>وقت النشر</th>
                                <th>وقت الحذف</th>
                                <th>الحالة</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($result_set as $r)
                                <tr class="item swal-item" data-id="{{ $r->id }}" >
                                    <td class="right">
                                        <span class="swal-title">{!! $r->name !!}</span>
                                        <div class="toolbar">
                                            <a class="text-info restore" href="{{ route('admin.restore',['admin',$r->id]) }}">استعادة</a>
                                        </div>
                                    </td>
                                    <td>{{ @$r->admin->name }}</td>
                                    <td>{{ @$r->deleter->name }}</td>
                                    <td class="ltr "><span data-toggle="m-tooltip" title="{{ ar_date('H:i Y-m-d',$r->created_at) }}">{{ $r->created_at->diffForHumans(\Carbon\Carbon::now()) }}</span></td>
                                    <td class="ltr "><span data-toggle="m-tooltip" title="{{ ar_date('H:i Y-m-d',$r->deleted_at) }}">{{ $r->deleted_at->diffForHumans(\Carbon\Carbon::now()) }}</span></td>
                                    <td><span class="status">{{ $r->case?trans('app.admins.'.$r->case):($r->status?'تم النشر':'معطل') }}</span></td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        {{ $result_set->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('bottom')
@endsection
