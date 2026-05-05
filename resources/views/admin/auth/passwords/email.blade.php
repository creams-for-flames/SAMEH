@extends('admin.auth.layout')
@section('title','استعادة كلمة المرور')
@section('content')
    <div class="login-content flex-column-fluid d-flex flex-column p-10">
        <div class="d-flex flex-row-fluid flex-center">
            <div class="login-form">
                <form class="form fv-plugins-bootstrap fv-plugins-framework needs-validation ajax"
                      id="kt_login_forgot_form"
                      action="{{ route('password.email') }}" novalidate="novalidate" method="post" data-notify="true"
                      data-after-submit="reset_form"
                >
                    @csrf
                    <div class="pb-5 pb-lg-15">
                        <h3 class="font-weight-bolder text-dark font-size-h2 font-size-h1-lg">نسيت كلمة المرور ؟</h3>
                        <p class="text-muted font-weight-bold font-size-h4">أدخل بريدك الإلكتروني لإعادة تعيين كلمة
                            المرور الخاصة بك</p>
                    </div>
                    <div class="form-group fv-plugins-icon-container">
                        <input class="form-control h-auto py-7 px-6 border-0 rounded-lg font-size-h6" type="email"
                               placeholder="البريد الإلكتروني" name="email" required>
                        <div class="fv-plugins-message-container"></div>
                    </div>
                    <div class="form-group d-flex flex-wrap">
                        <button type="submit" id="kt_login_forgot_form_submit_button"
                                class="btn btn-primary font-weight-bolder font-size-h6 px-8 py-4 my-3 mr-4">ارسال
                        </button>
                        <a href="{{ route('login') }}" id="kt_login_forgot_cancel"
                           class="btn btn-light-primary font-weight-bolder font-size-h6 px-8 py-4 my-3">الغاء</a>
                    </div>
                    <input type="hidden">
                    <div></div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script>
        function reset_form(form, $response) {
            if ($response.status)
                form.find('input').val('');
        }
    </script>
@endpush
