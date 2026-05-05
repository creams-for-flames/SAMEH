@extends('admin.layout.app')
@section('menu_item_active','projects')
@section('title','المشاريع')
@section('breadcrumb')
    <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
        <li class="breadcrumb-item">
            <a href="" class="text-muted">الرئيسية</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('admin.projects.index') }}" class="text-muted">المشاريع</a>
        </li>
        <li class="breadcrumb-item">
            تعديل
        </li>
    </ul>
@endsection
@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="d-flex flex-column-fluid">
            <div class="container">
                <form class="ajax needs-validation" id="kt_form" method="post" novalidate
                      data-notify="true"
                      action="{{ route('admin.projects.update',$project) }}">
                    @csrf
                    @method('PUT')
                    <div class="card card-custom card-sticky" id="kt_page_sticky_card">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label">
                                    تعديل مشروع
                                </h3>
                            </div>
                            <div class="card-toolbar">
                                <button type="submit" name="status" value="0"
                                        class="btn btn-warning font-weight-bolder mr-2">
                                    حفظ مسودة
                                </button>
                                <button type="submit" name="status" value="1"
                                        class="btn btn-primary font-weight-bolder">
                                    <i class="ki ki-check icon-sm"></i>حفظ ونشر
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="my-5">
                                        <div class="form-group">
                                            <label>العنوان (عربي)</label>
                                            <div>
                                                <input class="form-control" type="text" name="ar_title"
                                                       value="{{ $project->ar_title }}" required
                                                       placeholder="عنوان الصفحة"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>العنوان (english)</label>
                                            <div>
                                                <input class="form-control" type="text" name="en_title"
                                                       value="{{ $project->en_title }}" required
                                                       placeholder="عنوان الصفحة"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="separator separator-dashed my-5"></div>
                                    <div class="my-5">
                                        <div class="form-group">
                                            <label>تفاصيل (عربي)</label>
                                            <div>
                                                <textarea name="ar_body" class="editor" id="editor_ar"
                                                >{{ $project->details->ar_body }}</textarea>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>تفاصيل (english)</label>
                                            <div>
                                                <textarea name="en_body" class="editor" id="editor_en"
                                                >{{ $project->details->en_body }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 pl-10">

                                    <div class="form-group">
                                        <label>التصنيف (نطاق الأعمال)</label>
                                        <div>
                                            <select class="form-control selectpicker bordered" data-size="5"
                                                    data-live-search="true" name="category_id"
                                                    title="اختر"
                                            >
                                                <option value="0">بدون</option>
                                                @foreach(\App\Models\Category::where('type','project')->sorted()->get() as $r)
                                                    <option
                                                        value="{{ $r->id }}" {{ $project->category_id==$r->id?'selected':'' }}>{{ $r->ar_title }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>التاريخ</label>
                                        <input type="date" class="form-control" placeholder=""
                                               name="date" value="{{ $project->date }}">
                                    </div>
                                    <div class="form-group">
                                        <label>العميل</label>
                                        <input type="text" class="form-control" placeholder=""
                                               name="client" value="{{ $project->client }}">
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-9 col-form-label">
                                            <div class="checkbox-inline">
                                                <label class="checkbox">
                                                    <input type="hidden" name="featured" value="0">
                                                    <input type="checkbox" name="featured" value="1" {{ $project->featured?'checked':'' }}>
                                                    <span></span>مميز</label>
                                            </div>
                                            <span class="form-text text-muted">يظهر في الصفحة الرئيسية</span>
                                        </div>
                                    </div>
                                    <div class="separator separator-dashed my-10"></div>
                                    <div class="my-5 text-center">
                                        <h3 class=" text-dark font-weight-bold mb-3">صورة</h3>
                                        <div class="form-group ">
                                            <div>
                                                <div class="image-input custom-width __files droppable"
                                                     data-type="main_img"
                                                     data-dimensions="310x200">
                                                    <div class="image-input-wrapper"
                                                         style="background-image: url({{ img($project->img,'310x200') }});width: 310px;height: 200px;"></div>
                                                    <label
                                                        class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                                        data-action="change" data-toggle="tooltip" title=""
                                                        data-original-title="تعديل الصورة">
                                                        <i class="fa fa-pen icon-sm text-muted"></i>
                                                        <input type="hidden" name="img" value="{{ $project->img }}" class="__image_path">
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
                                    <div class="my-5 text-center">
                                        <h3 class=" text-dark font-weight-bold mb-3">الخلفية</h3>
                                        <div class="form-group ">
                                            <div>
                                                <div class="image-input custom-width __files droppable"
                                                     data-type="main_img"
                                                     data-dimensions="310x150">
                                                    <div class="image-input-wrapper"
                                                         style="background-image: url({{ img($project->bg,'310x150') }});width: 310px;height: 150px;"></div>
                                                    <label
                                                        class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                                        data-action="change" data-toggle="tooltip" title=""
                                                        data-original-title="تعديل الصورة">
                                                        <i class="fa fa-pen icon-sm text-muted"></i>
                                                        <input type="hidden" name="bg" value="{{ $project->bg }}" class="__image_path">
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
    @include('admin.layout.editor')
@endpush
