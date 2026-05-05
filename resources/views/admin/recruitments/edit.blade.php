@extends('admin.layout.app')
@section('menu_item_active','recruitments')
@section('title','الوظائف')
@section('breadcrumb')
    <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
        <li class="breadcrumb-item">
            <a href="" class="text-muted">الرئيسية</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('admin.recruitments.index') }}" class="text-muted">الوظائف</a>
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
                      action="{{ route('admin.recruitments.update',$recruitment) }}">
                    @csrf
                    @method('PUT')
                    <div class="card card-custom card-sticky" id="kt_page_sticky_card">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label">
                                    تعديل وظيفة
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
                                                       value="{{ $recruitment->ar_title }}"
                                                       value="{{ old('ar_title') }}" required
                                                       placeholder="عنوان الوظيفة"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>العنوان (english)</label>
                                            <div>
                                                <input class="form-control" type="text" name="en_title"
                                                       value="{{ $recruitment->en_title }}"
                                                       value="{{ old('en_title') }}" required
                                                       placeholder="عنوان الوظيفة"/>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label>المدينة (عربي)</label>
                                            <input type="text" class="form-control" placeholder=""
                                            value="{{ $recruitment->ar_city }}"
                                            name="ar_city">
                                        </div>
                                        <div class="form-group">
                                            <label>المدينة(english)</label>
                                            <input type="text" class="form-control" placeholder=""
                                            value="{{ $recruitment->en_city }}"
                                            name="en_city">
                                        </div>
                                        <div class="form-group">
                                            <label>المجال (عربي)</label>
                                            <input type="text" class="form-control" placeholder=""
                                            value="{{ $recruitment->ar_career_field }}"
                                                   name="ar_career_field">
                                        </div>
                                        <div class="form-group">
                                            <label>المجال (english)</label>
                                            <input type="text" class="form-control" placeholder=""
                                            value="{{ $recruitment->en_career_field }}"
                                                   name="en_career_field">
                                        </div>
                                        <div class="form-group">
                                            <label>نوع الدوام</label>
                                            <div>
                                                <select class="form-control selectpicker bordered" data-size="5"
                                                    data-live-search="true" name="time_type" title="اختر">
                                                    {{-- <option value="0">بدون</option> --}}
                                                    <option @if($recruitment->time_type && $recruitment->time_type === 'fulltime') selected @endif  value="fulltime">دوام كامل</option>
                                                    <option @if($recruitment->time_type && $recruitment->time_type === 'parttime') selected @endif value="fulltime">دوام جزئي</option>
                                                    <option @if($recruitment->time_type && $recruitment->time_type === 'project') selected @endif value="project">مشروع</option>

                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="separator separator-dashed my-5"></div>
                                    <div class="my-5">
                                        <div class="form-group">
                                            <label>تفاصيل (عربي)</label>
                                            <div>
                                                <textarea name="ar_body" class="editor" id="editor_ar"
                                                >{{ $recruitment->details->ar_body }}</textarea>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>تفاصيل (english)</label>
                                            <div>
                                                <textarea name="en_body" class="editor" id="editor_en"
                                                >{{ $recruitment->details->en_body }}</textarea>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>مقتطف (عربي)</label>
                                            <div>
                                                <textarea name="ar_description" rows="4" class="form-control"
                                                >{{ $recruitment->ar_description }}</textarea>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>مقتطف (english)</label>
                                            <div>
                                                <textarea name="en_description" rows="4" class="form-control"
                                                >{{ $recruitment->en_description }}</textarea>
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
                                                    @foreach(\App\Models\Category::where('type','recruitment')->sorted()->get() as $r)
                                                        <option
                                                            value="{{ $r->id }}" {{ $r->id==$recruitment->category_id?'selected':'' }}>{{ $r->ar_title }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="separator separator-dashed my-10"></div>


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
    </script>
@endpush
