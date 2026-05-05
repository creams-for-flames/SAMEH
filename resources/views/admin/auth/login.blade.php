@extends('admin.auth.layout')
@section('title','تسجيل الدخول')
@section('content')
    <div class="login-content flex-row-fluid d-flex flex-column p-10">
        <div class="d-flex flex-row-fluid flex-center">
            <div class="login-form">
                <form class="form needs-validation ajax" id="kt_login_singin_form" action="{{ route('login') }}" novalidate>
                    @csrf
                    <div class="pb-5 pb-lg-15">
                        <h3 class="font-weight-bolder text-dark font-size-h2 font-size-h1-lg">تسجيل الدخول</h3>
                    </div>
                    <div class="form-group">
                        <label class="font-size-h6 font-weight-bolder text-dark">البريد الإلكتروني</label>
                        <input class="form-control h-auto py-7 px-6 rounded-lg border-0" type="email" name="email"
                               required/>
                    </div>
                    <!--end::Form group-->
                    <div class="form-group">
                        <div class="d-flex justify-content-between mt-n5">
                            <label class="font-size-h6 font-weight-bolder text-dark pt-5">كلمة المرور</label>
                            <a href="{{ route('password.request') }}"
                               class="text-primary font-size-h6 font-weight-bolder text-hover-primary pt-5">نسيت
                                كلمة المرور؟</a>
                        </div>
                        <input class="form-control h-auto py-7 px-6 rounded-lg border-0" type="password"
                               name="password" autocomplete="off" required/>
                    </div>
                    <div class="pb-lg-0 pb-5">
                        <button type="submit" id="kt_login_singin_form_submit_button"
                                class="btn btn-primary font-weight-bolder font-size-h6 px-8 py-4 my-3 mr-3">دخول
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
@push('script')
@endpush
