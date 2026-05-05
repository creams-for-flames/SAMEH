@extends('admin.layout.app')
@section('menu_item_active','posts')
@section('title','المقالات')
@section('breadcrumb')
    <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
        <li class="breadcrumb-item">
            <a href="" class="text-muted">الرئيسية</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('admin.posts.index') }}" class="text-muted">المقالات</a>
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
                      action="{{ route('admin.posts.store') }}">
                    @csrf
                    <div class="card card-custom card-sticky" id="kt_page_sticky_card">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label">
                                    إضافة مقال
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
                                        <h3 class=" text-dark font-weight-bold mb-10">العناوين</h3>
                                        <div class="form-group">
                                            <label>العنوان (عربي)</label>
                                            <div>
                                                <input class="form-control" type="text" name="ar_title"
                                                       value="{{ old('ar_title') }}" required
                                                       placeholder="عنوان المقال"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>العنوان (english)</label>
                                            <div>
                                                <input class="form-control" type="text" name="en_title"
                                                       value="{{ old('en_title') }}" required
                                                       placeholder="عنوان المقال"/>
                                            </div>
                                        </div>
{{--                                        <div class="form-group">--}}
{{--                                            <label>كلمات مفتاحية</label>--}}
{{--                                            <div>--}}
{{--                                                <input id="tags" class="form-control tagify" name='tags'--}}
{{--                                                       placeholder='أدخل الكلمات المفتاحية..'--}}
{{--                                                       />--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                        <div class="form-group">--}}
{{--                                            <label>كلمات مفتاحية (english)</label>--}}
{{--                                            <div>--}}
{{--                                                <input id="en_tags" class="form-control tagify" name='en_tags'--}}
{{--                                                       placeholder='أدخل الكلمات المفتاحية..'--}}
{{--                                                       />--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
                                    </div>
                                    <div class="separator separator-dashed my-5"></div>
                                    <div class="my-5">
                                        <div class="form-group">
                                            <label>تفاصيل المقال (عربي)</label>
                                            <div>
                                                <textarea name="ar_body" class="editor" id="editor_ar"
                                                          >{{ old('ar_body') }}</textarea>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>تفاصيل المقال (english)</label>
                                            <div>
                                                <textarea name="en_body" class="editor" id="editor_en"
                                                          >{{ old('en_body') }}</textarea>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>مقتطف (عربي)</label>
                                            <div>
                                                <textarea name="ar_description" rows="4" class="form-control"
                                                          required>{{ old('ar_description') }}</textarea>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>مقتطف (english)</label>
                                            <div>
                                                <textarea name="en_description" rows="4" class="form-control"
                                                          required>{{ old('en_description') }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 pl-10">
                                    <div class="my-5">
                                        <h3 class=" text-dark font-weight-bold mb-10">صورة المقال</h3>
                                        <div class="form-group">
                                            <div>
                                                <div class="image-input custom-width __files droppable"
                                                     data-type="main_img"
                                                     data-dimensions="310x200">
                                                    <div class="image-input-wrapper"
                                                         style="background-image: url({{ img('admin/images/blank.png','310x200') }});width: 310px;height: 200px;"></div>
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
                                    <div class="separator separator-dashed my-10"></div>
                                    <div class="my-5">
                                        <h3 class=" text-dark font-weight-bold mb-10">خيارات</h3>
                                        <div class="form-group">
                                            <label>تاريخ النشر</label>
                                            <div>
                                                <div class="input-group date" id="published_at" data-target-input="nearest">
                                                    <input type="text" class="form-control datetimepicker-input" name="published_at" placeholder="اختر الوقت والتاريخ" data-target="#published_at" value="{{ date('d/m/Y h:i A') }}" required />
                                                    <div class="input-group-append" data-target="#published_at" data-toggle="datetimepicker">
															<span class="input-group-text">
																<i class="ki ki-calendar"></i>
															</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>التصنيف</label>
                                            <div>
                                                <select class="form-control selectpicker bordered" data-size="5"
                                                        data-live-search="true" name="category_id"
                                                        title="اختر"
                                                        required>
                                                    @foreach(\App\Models\Category::where('type','post')->sorted()->get() as $r)
                                                        <option
                                                            value="{{ $r->id }}" {{ old('category_id')==$r->id?'selected':'' }}>{{ $r->ar_title }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <label class="col-4 col-form-label">منشور مميز</label>
                                                <div class="col-4">
															<span class="switch switch-sm switch-icon">
																<label>
                                  <input type="hidden" name="featured" value="0">
																	<input type="checkbox" checked="checked"
                                                                           name="featured" value="1">
																	<span></span>
																</label>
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
    <script>

        // tagify = new Tagify(document.getElementById('tags'));
            // tagify = new Tagify(document.getElementById('en_tags'));
    </script>
@endpush
