@extends('admin.auth.layout')
@section('title','اعادة ضبط كلمة المرور')
@section('content')
    <div class="login-content flex-row-fluid d-flex flex-column p-10">
        <div class="d-flex flex-row-fluid flex-center">
            <div class="login-form">
                <form class="form needs-validation ajax" id="kt_login_singin_form"
                      action="{{ route('password.update') }}" method="post" novalidate
                >
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <input type="hidden" name="email" value="{{ $email ?? old('email') }}">
                    <div class="pb-5 pb-lg-15">
                        <h3 class="font-weight-bolder text-dark font-size-h2 font-size-h1-lg">اعادة ضبط كلمة المرور</h3>
                    </div>
                    <div class="form-group">
                        <div class="d-flex justify-content-between mt-n5">
                            <label class="font-size-h6 font-weight-bolder text-dark pt-5">كلمة المرور الجديدة</label>
                        </div>
                        <input class="form-control h-auto py-7 px-6 rounded-lg border-0" type="password"
                               name="password" autocomplete="off" required/>
                    </div>
                    <div class="form-group">
                        <div class="d-flex justify-content-between mt-n5">
                            <label class="font-size-h6 font-weight-bolder text-dark pt-5">تأكيد كلمة المرور</label>
                        </div>
                        <input class="form-control h-auto py-7 px-6 rounded-lg border-0" type="password"
                               name="password_confirmation" autocomplete="off" required/>
                    </div>
                    <div class="pb-lg-0 pb-5">
                        <button type="submit" id="kt_login_singin_form_submit_button"
                                class="btn btn-primary font-weight-bolder font-size-h6 px-8 py-4 my-3 mr-3">حفظ
                        </button>
                        <a href="{{ route('login') }}" id="kt_login_forgot_cancel"
                           class="btn btn-light-primary font-weight-bolder font-size-h6 px-8 py-4 my-3">الغاء</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('script')
@endpush
