@extends('admin.layout.app')
@section('menu_item_active','statistics')
@section('title','احصائيات')
@section('breadcrumb')
    <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
        <li class="breadcrumb-item">
            <a href="" class="text-muted">الرئيسية</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('admin.statistics.index') }}" class="text-muted">احصائيات</a>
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
                      action="{{ route('admin.statistics.update',$statistic) }}">
                    @method('PUT')
                    @csrf
                    <div class="card card-custom card-sticky" id="kt_page_sticky_card">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label">
                                    تعديل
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
                                                       value="{{ $statistic->ar_title }}" required
                                                       placeholder="العنوان"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>العنوان (english)</label>
                                            <div>
                                                <input class="form-control" type="text" name="en_title"
                                                       value="{{ $statistic->en_title }}" required
                                                       placeholder="عنوان المقال"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>العداد</label>
                                            <div>
                                                <input class="form-control" type="number" min="0" name="counter"
                                                       value="{{ $statistic->counter }}" required
                                                       placeholder="العداد"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 pl-10">
                                    <div class="my-5">
                                        <h3 class=" text-dark font-weight-bold mb-10">الأيقونة</h3>
                                        <div class="form-group">
                                            <div>
                                                <div class="image-input custom-width __files droppable"
                                                     data-type="main_img"
                                                     data-dimensions="310x200">
                                                    <div class="image-input-wrapper"
                                                         style="background-image: url({{ img($statistic->icon,'310x200') }});width: 310px;height: 200px;"></div>
                                                    <label
                                                        class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                                        data-action="change" data-toggle="tooltip" title=""
                                                        data-original-title="تعديل ">
                                                        <i class="fa fa-pen icon-sm text-muted"></i>
                                                        <input type="hidden" name="icon" required class="__image_path"
                                                               value="{{ $statistic->icon }}">
                                                    </label>
                                                    <span
                                                        class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                                        data-action="cancel" data-toggle="tooltip" title=""
                                                        data-original-title="ازالة ">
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
