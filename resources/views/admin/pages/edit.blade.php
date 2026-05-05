@extends('admin.layout.app')
@section('menu_item_active','pages')
@section('title','الصفحات')
@section('breadcrumb')
    <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
        <li class="breadcrumb-item">
            <a href="" class="text-muted">الرئيسية</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('admin.pages.index') }}" class="text-muted">الصفحات</a>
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
                      action="{{ route('admin.pages.update',$page) }}">
                    @csrf
                    @method('PUT')
                    <div class="card card-custom card-sticky" id="kt_page_sticky_card">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label">
                                    تعديل صفحة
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
                                                       value="{{ $page->ar_title }}"
                                                       value="{{ old('ar_title') }}" required
                                                       placeholder="عنوان الصفحة"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>العنوان (english)</label>
                                            <div>
                                                <input class="form-control" type="text" name="en_title"
                                                       value="{{ $page->en_title }}"
                                                       value="{{ old('en_title') }}" required
                                                       placeholder="عنوان الصفحة"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>عنوان لطيف (عربي)</label>
                                            <input type="text" class="form-control" placeholder=""
                                                   name="ar_slogan" value="{{ $page->ar_slogan }}">
                                        </div>
                                        <div class="form-group">
                                            <label>عنوان لطيف (english)</label>
                                            <input type="text" class="form-control" placeholder=""
                                                   name="en_slogan" value="{{ $page->en_slogan }}">
                                        </div>
                                        {{--                                        <div class="form-group">--}}
                                        {{--                                            <label>كلمات مفتاحية</label>--}}
                                        {{--                                            <div>--}}
                                        {{--                                                <input id="tags" class="form-control tagify" name='tags'--}}
                                        {{--                                                       value="{{ $page->tags->pluck('ar_title') }}"--}}
                                        {{--                                                       placeholder='أدخل الكلمات المفتاحية..'--}}
                                        {{--                                                />--}}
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
                                            <label>تفاصيل (عربي)</label>
                                            <div>
                                                <textarea name="ar_body" class="editor" id="editor_ar"
                                                >{!! $page->details->ar_body !!}</textarea>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>تفاصيل (english)</label>
                                            <div>
                                                <textarea name="en_body" class="editor" id="editor_en"
                                                >{!! $page->details->en_body !!}</textarea>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>مقتطف (عربي)</label>
                                            <div>
                                                <textarea name="ar_description" rows="4" class="form-control"
                                                >{!! $page->ar_description !!}</textarea>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>مقتطف (english)</label>
                                            <div>
                                                <textarea name="en_description" rows="4" class="form-control"
                                                >{!! $page->en_description !!}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 pl-10">
                                    <div class="my-5">
                                        <h3 class=" text-dark font-weight-bold mb-10">خيارات</h3>
                                        <div class="form-group">
                                            <label>التصنيف</label>
                                            <div>
                                                <select class="form-control selectpicker bordered" data-size="5"
                                                        data-live-search="true" name="category_id"
                                                        title="اختر"
                                                >
                                                    <option value="0">بدون</option>
                                                    @foreach(\App\Models\Category::where('type','page')->sorted()->get() as $r)
                                                        <option
                                                            value="{{ $r->id }}" {{ $r->id==$page->category_id?'selected':'' }}>{{ $r->ar_title }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>قطاع المشاريع</label>
                                            <div>
                                                <select class="form-control selectpicker bordered" data-size="5"
                                                        data-live-search="true" name="projects_category_id"
                                                        title="اختر"
                                                >
                                                    <option value="0">بدون</option>
                                                    @foreach(\App\Models\Category::where('type','project')->sorted()->get() as $r)
                                                        <option
                                                            value="{{ $r->id }}" {{ $r->id==$page->projects_category_id?'selected':'' }}>{{ $r->ar_title }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>الرابط</label>
                                            <input type="text" class="form-control" placeholder="مثال: about"
                                                   name="url" value="{{ $page->url }}">
                                            <span class="form-text text-muted">{{ url('{url}') }}</span>
                                        </div>
                                        <div class="form-group">
                                            <label>تتبع ل:</label>
                                            <div>
                                                <select class="form-control selectpicker bordered" data-size="5"
                                                        data-live-search="true" name="parent_id"
                                                        title="اختر"
                                                >
                                                    <option value="0">بدون</option>
                                                    @foreach(\App\Models\Page::root()->where('id','<>',$page->id)->sorted()->get() as $r)
                                                        <option
                                                            value="{{ $r->id }}" {{ $page->parent_id==$r->id?'selected':'' }}>{{ $r->ar_title }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row m-0">
                                            <label class="col-5 col-form-label" for="show_side_menu">اظهار قائمة
                                                جانبية</label>
                                            <div class="col-3">
															<span class="switch switch-sm switch-icon">
																<label>
                                  <input type="hidden" name="show_side_menu" value="0">
																	<input id="show_side_menu" type="checkbox"
                                                                           @if($page->show_side_menu) checked="checked"
                                                                           @endif
                                                                           name="show_side_menu" value="1">
																	<span></span>
																</label>
															</span>
                                            </div>
                                        </div>
                                        <div class="form-group row m-0">
                                            <label class="col-5 col-form-label" for="show_in_side_menu">الظهور في القائمة الجانبية
                                                </label>
                                            <div class="col-3">
															<span class="switch switch-sm switch-icon">
																<label>
                                  <input type="hidden" name="show_in_side_menu" value="0">
																	<input id="show_in_side_menu" type="checkbox"
                                                                           @if($page->show_in_side_menu) checked="checked"
                                                                           @endif
                                                                           name="show_in_side_menu" value="1">
																	<span></span>
																</label>
															</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="separator separator-dashed my-10"></div>
                                    <div class="my-5 text-center">
                                        <h3 class=" text-dark font-weight-bold mb-10">صورة</h3>
                                        <div class="form-group ">
                                            <div>
                                                <div class="image-input custom-width __files droppable"
                                                     data-type="main_img"
                                                     data-dimensions="310x200">
                                                    <div class="image-input-wrapper"
                                                         style="background-image: url({{ img($page->img,'310x200') }});width: 310px;height: 200px;"></div>
                                                    <label
                                                        class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                                        data-action="change" data-toggle="tooltip" title=""
                                                        data-original-title="تعديل الصورة">
                                                        <i class="fa fa-pen icon-sm text-muted"></i>
                                                        <input type="hidden" name="img" value="{{ $page->img }}"
                                                               class="__image_path">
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
                                                         style="background-image: url({{ img($page->bg?:'assets/images/header.png','310x150') }});width: 310px;height: 150px;"></div>
                                                    <label
                                                        class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                                        data-action="change" data-toggle="tooltip" title=""
                                                        data-original-title="تعديل الصورة">
                                                        <i class="fa fa-pen icon-sm text-muted"></i>
                                                        <input type="hidden" name="bg" class="__image_path"
                                                               value="{{ $page->bg }}">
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
                                        <h3 class=" text-dark font-weight-bold mb-10">أيقونة</h3>
                                        <div class="form-group ">
                                            <div>
                                                <div class="image-input custom-width __files droppable"
                                                     data-type="main_img"
                                                     data-dimensions="150x150">
                                                    <div class="image-input-wrapper"
                                                         style="background-image: url({{ img($page->icon,'150x150') }});width: 150px;height: 150px;"></div>
                                                    <label
                                                        class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                                        data-action="change" data-toggle="tooltip" title=""
                                                        data-original-title="تعديل الصورة">
                                                        <i class="fa fa-pen icon-sm text-muted"></i>
                                                        <input type="hidden" name="icon" class="__image_path"
                                                               value="{{ $page->icon }}">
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
    <script>
        // tagify = new Tagify(document.getElementById('tags'));
        // tagify = new Tagify(document.getElementById('en_tags'));
    </script>
@endpush
