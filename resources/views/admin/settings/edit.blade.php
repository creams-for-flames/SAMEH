@extends('admin.layout.app')
@section('menu_item_active','settings')
@section('title','الاعدادات')
@section('breadcrumb')
    <ul class="breadcrumb breadcrumb-transparent breadcrumb-dot font-weight-bold p-0 my-2 font-size-sm">
        <li class="breadcrumb-item">
            <a href="" class="text-muted">الرئيسية</a>
        </li>
        <li class="breadcrumb-item">
            الاعدادات
        </li>
    </ul>
@endsection
@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="d-flex flex-column-fluid">
            <div class="container">
                <form class="ajax needs-validation" id="kt_form" method="post" novalidate
                      data-notify="true"
                      action="{{ route('admin.settings.update') }}">
                    @csrf
                    <div class="card card-custom card-sticky" id="kt_page_sticky_card">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label">
                                    اعدادات الموقع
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
                            <div class="my-5">
                                <h5 class="card-label mb-5">
                                    عربي
                                </h5>
                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <label>عنوان الموقع (عربي)</label>
                                        <div>
                                            <input class="form-control" type="text" name="app[ar][name]"
                                                   value="{{ settings('app.ar.name') }}"
                                                   placeholder="عنوان الموقع" required/>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label>عنوان الموقع</label>
                                        <div>
                                            <input class="form-control" type="text" name="app[en][name]"
                                                   value="{{ settings('app.en.name') }}"
                                                   placeholder="عنوان الموقع" required/>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <label>وصف الموقع (عربي)</label>
                                        <div>
                                            <textarea class="form-control" type="text" name="app[ar][description]"
                                                      placeholder="وصف الموقع"
                                                      required>{!! settings('app.ar.description') !!}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label>وصف الموقع</label>
                                        <div>
                                            <textarea class="form-control" type="text" name="app[en][description]"
                                                      placeholder="وصف الموقع"
                                                      required>{!! settings('app.en.description') !!}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <label>كلمات مفتاحية (عربي)</label>
                                        <div>
                                            <div>
                                                <input id="arTags" class="form-control tagify" name='app[ar][tags]'
                                                       placeholder='أدخل الكلمات المفتاحية..'
                                                       value="{{ settings('app.ar.tags') }}"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label>كلمات مفتاحية</label>
                                        <div>
                                            <input id="enTags" class="form-control tagify" name='app[en][tags]'
                                                   placeholder='أدخل الكلمات المفتاحية..'
                                                   value="{{ settings('app.en.tags') }}"
                                            />
                                        </div>
                                    </div>
                                </div>
                                <div class="separator separator-dashed mb-4"></div>
                                <h5 class="card-label mb-5">
                                    المشاريع
                                </h5>
                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <label>عنوان لطيف (عربي)</label>
                                        <div>
                                            <input class="form-control" type="text" name="home[projects][ar][slogan]"
                                                   value="{{ settings('home.projects.ar.slogan') }}"
                                                   required/>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label>عنوان لطيف (English)</label>
                                        <div>
                                            <input class="form-control" type="text" name="home[projects][en][slogan]"
                                                   value="{{ settings('home.projects.en.slogan') }}"
                                                   required/>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <label>العنوان (عربي)</label>
                                        <div>
                                            <input class="form-control" type="text" name="home[projects][ar][title]"
                                                   value="{{ settings('home.projects.ar.title') }}"
                                                   required/>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label>العنوان (English)</label>
                                        <div>
                                            <input class="form-control" type="text" name="home[projects][en][title]"
                                                   value="{{ settings('home.projects.en.title') }}"
                                                   required/>
                                        </div>
                                    </div>
                                </div>
                                <div class="separator separator-dashed mb-4"></div>
                                <h5 class="card-label mb-5">
                                    المدونة
                                </h5>
                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <label>العنوان (عربي)</label>
                                        <div>
                                            <input class="form-control" type="text" name="home[posts][ar][title]"
                                                   value="{{ settings('home.posts.ar.title') }}"
                                                   required/>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label>العنوان (English)</label>
                                        <div>
                                            <input class="form-control" type="text" name="home[posts][en][title]"
                                                   value="{{ settings('home.posts.en.title') }}"
                                                   required/>
                                        </div>
                                    </div>
                                </div>
                                <div class="separator separator-dashed mb-4"></div>
                                <h5 class="card-label mb-5">
                                    اتصل بنا
                                </h5>
                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <label>عنوان لطيف (عربي)</label>
                                        <div>
                                            <input class="form-control" type="text" name="home[contact][ar][slogan]"
                                                   value="{{ settings('home.contact.ar.slogan') }}"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label>عنوان لطيف (English)</label>
                                        <div>
                                            <input class="form-control" type="text" name="home[contact][en][slogan]"
                                                   value="{{ settings('home.contact.en.slogan') }}"
                                            />
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <label>العنوان (عربي)</label>
                                        <div>
                                            <input class="form-control" type="text" name="home[contact][ar][title]"
                                                   value="{{ settings('home.contact.ar.title') }}"
                                                   required/>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label>العنوان (English)</label>
                                        <div>
                                            <input class="form-control" type="text" name="home[contact][en][title]"
                                                   value="{{ settings('home.contact.en.title') }}"
                                                   required/>
                                        </div>
                                    </div>
                                </div>
                                <div class="separator separator-dashed mb-4"></div>
                                <h5 class="card-label mb-5">
                                    معلومات التواصل
                                </h5>
                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <label>العنوان (عربي)</label>
                                        <div>
                                            <input class="form-control" type="text" name="contact[ar][address]"
                                                   value="{{ settings('contact.ar.address') }}"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label>العنوان (English)</label>
                                        <div>
                                            <input class="form-control" type="text" name="contact[en][address]"
                                                   value="{{ settings('contact.en.address') }}"
                                            />
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-12">
                                        <label>هاتف</label>
                                        <div>
                                            <input class="form-control" type="text" name="contact[phone]"
                                                   value="{{ settings('contact.phone') }}"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-12">
                                        <label>البريد الإلكتروني</label>
                                        <div>
                                            <input class="form-control" type="email" name="contact[email]"
                                                   value="{{ settings('contact.email') }}" required
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <label>حقوق النشر (عربي)</label>
                                        <div>
                                            <input class="form-control" type="text" name="app[ar][copyright]"
                                                   value="{{ settings('app.ar.copyright') }}"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label>حقوق النشر (English)</label>
                                        <div>
                                            <input class="form-control" type="text" name="app[en][copyright]"
                                                   value="{{ settings('app.en.copyright') }}"
                                            />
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
    <script>
        new Tagify(document.getElementById('arTags'));
        new Tagify(document.getElementById('enTags'));
    </script>
@endpush
