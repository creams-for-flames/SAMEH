@extends('admin.layout.app')
@section('menu_item_active','users')
@section('title','المشرفين')
@section('breadcrumb')
    <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
        <li class="breadcrumb-item">
            <a href="" class="text-muted">الرئيسية</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('admin.users.index') }}" class="text-muted">المشرفين</a>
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
                      action="{{ route('admin.users.store') }}">
                    @csrf
                    <div class="card card-custom card-sticky" id="kt_page_sticky_card">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label">
                                    إضافة مشرف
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
                                <div class="col-md-9">
                                    <div class="my-5">
                                        <div class="form-group">
                                            <label>الاسم</label>
                                            <div>
                                                <input class="form-control" type="text" name="name"
                                                       value="{{ old('name') }}"
                                                       required
                                                       placeholder="اسم المشرف"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>البريد الإلكتروني</label>
                                            <div>
                                                <input class="form-control" type="text" name="email"
                                                       value="{{ old('email') }}"
                                                       required
                                                       placeholder="البريد الإلكتروني"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>كلمة المرور</label>
                                            <div>
                                                <input class="form-control" type="password" name="password"
                                                       value="{{ old('password') }}"
                                                       required
                                                       placeholder="كلمة المرور"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>الدور</label>
                                            <div>
                                                <select class="form-control selectpicker bordered" data-size="5"
                                                        data-live-search="true" name="role_id"
                                                        title="اختر"
                                                        required>
                                                    @foreach(\App\Models\Role::active()->orderBy('id','desc')->get() as $r)
                                                        <option
                                                            value="{{ $r->id }}" {{ old('role_id')==$r->id?'selected':'' }}>{{ $r->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 pl-10">
                                    <div class="my-5">
                                        <h3 class="text-dark font-weight-bold mb-10 text-center">صورة المشرف</h3>
                                        <div class="form-group">
                                            <div class="text-center">
                                                <div class="image-input custom-width __files droppable"
                                                     data-type="main_img"
                                                     data-dimensions="200x200">
                                                    <div class="image-input-wrapper"
                                                         style="background-image: url({{ img('admin/images/blank.png','200x200') }});width: 200px;height: 200px;"></div>
                                                    <label
                                                        class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                                        data-action="change" data-toggle="tooltip" title=""
                                                        data-original-title="تعديل الصورة">
                                                        <i class="fa fa-pen icon-sm text-muted"></i>
                                                        <input type="hidden" name="img" required class="__image_path">
                                                    </label>
                                                    <span
                                                        class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                                        data-action="cancel" data-toggle="tooltip" title=""
                                                        data-original-title="ازالة الصورة">
										<i class="ki ki-bold-close icon-xs text-muted"></i>
									</span>
                                                </div>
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
