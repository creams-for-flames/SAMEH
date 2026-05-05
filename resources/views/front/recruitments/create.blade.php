@extends('front.layout.app')
@section('content')

@include('front.layout.page-header',['title'=>$item->title])

    <section class="contact-page contact-page-two">
        <div class="container">

            <div class="section-title text-center">
                <h2 class="section-title__title" data-vavilon="recruitmentApplication">
                    {{__('Recruitment application')}}
                </h2>
                @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="contact-page__form">
                        <form action="{{ route('recruitments.application.store',$item->id) }}" method="POST" novalidate
                            class="needs-validation comment-one__form" novalidate="novalidate"
                            data-after-submit="show_notification" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-xl-6 mb-3">
                                    <div class="comment-form__input-box">
                                        <label data-vavilon="Full name" class="form-label">{{__('Full name')}}</label>
                                        <input required type="text" name="full_name" data-input class="form-control"
                                            value="{{ old('full_name') }}">
                                        <div class="invalid-feedback">{{ __('Please check your input') }}</div>
                                        @error('full_name')
                                            <div class="alert alert-danger p-0 m-0">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-6 mb-3">
                                    <div class="comment-form__input-box">
                                        <label data-vavilon="nationality"
                                            class="form-label">{{ __('Nationality') }}</label>
                                        <input required type="text" name="nationality" data-input class="form-control"
                                            value="{{ old('nationality') }}">
                                        <div class="invalid-feedback">{{ __('Please check your input') }}</div>
                                        @error('nationality')
                                            <div class="alert alert-danger p-0 m-0">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-6 mb-3">
                                    <div class="comment-form__input-box">
                                        <label data-vavilon="emailAddress" class="form-label">{{__('Email address')}}</label>
                                        <input required type="email" name="email" data-input class="form-control"
                                            value="{{ old('email') }}">
                                        <div class="invalid-feedback">{{ __('Please check your input') }}</div>
                                        @error('email')
                                            <div class="alert alert-danger p-0 m-0">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-6 mb-3">
                                    <div class="comment-form__input-box">
                                        <label data-vavilon="phoneNumber" class="form-label">{{__('Phone number')}}</label>
                                        <input required type="number" name="mobile" data-input class="form-control"
                                            value="{{ old('mobile') }}">
                                        <div class="invalid-feedback">{{ __('Please check your input') }}</div>
                                        @error('mobile')
                                            <div class="alert alert-danger p-0 m-0">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-6 mb-3">
                                    <div class="comment-form__input-box">
                                        <label data-vavilon="dateOfBirth" class="form-label">{{__('Date of birth')}}</label>
                                        <input type="text" data-input="date" name="birth_date" class="form-control"
                                            value="{{ old('birth_date') }}">
                                        <div class="invalid-feedback">{{ __('Please check your input') }}</div>
                                        @error('birth_date')
                                            <div class="alert alert-danger p-0 m-0">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-6 mb-3 d-flex align-items-center">
                                    <label data-vavilon="gender" class="me-2"></label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" id="male" value="male"
                                            {{ old('gender') === 'male' ? 'checked=true' : '' }} required>
                                        <label class="form-check-label" for="male" data-vavilon="male">{{__('Male')}}</label>
                                        <div class="invalid-feedback">{{ __('Please check your input') }}</div>
                                        @error('gender')
                                            <div class="alert alert-danger p-0 m-0">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" data-input type="radio" name="gender" id="female"
                                            value="female" {{ old('gender') === 'female' ? 'checked=true' : '' }} required>
                                        <label class="form-check-label" for="female" data-vavilon="female">{{__('Female')}}</label>
                                        <div class="invalid-feedback">{{ __('Please check your input') }}</div>
                                        @error('gender')
                                            <div class="alert alert-danger p-0 m-0">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-6 mb-3">
                                    <div class="comment-form__input-box">
                                        <label data-vavilon="educationalDegree">{{__('Educational degree')}}</label>
                                        <input type="text" data-input name="qualification" required
                                            value="{{ old('qualification') }}">
                                        <div class="invalid-feedback">{{ __('Please check your input') }}</div>
                                        @error('qualification')
                                            <div class="alert alert-danger p-0 m-0">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-6 mb-3">
                                    <div class="comment-form__input-box">
                                        <label data-vavilon="specialization">{{__('Specialization')}}</label>
                                        <input type="text" name="specialization" required
                                            value="{{ old('specialization') }}">
                                        <div class="invalid-feedback">{{ __('Please check your input') }}</div>
                                        @error('specialization')
                                            <div class="alert alert-danger p-0 m-0">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-6 mb-3">
                                    <div class="comment-form__input-box">
                                        <label data-vavilon="job">{{__('job')}}</label>
                                        <input type="text" name="job_title" required value="{{ old('job_title') }}">
                                        <div class="invalid-feedback">{{ __('Please check your input') }}</div>
                                        @error('job_title')
                                            <div class="alert alert-danger p-0 m-0">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-6 mb-3">
                                    <div class="comment-form__input-box">
                                        <label data-vavilon="yearsOfExpertise">{{__('Years of expertise')}}</label>
                                        <input type="number" name="experience" required value="{{ old('experience') }}">
                                        <div class="invalid-feedback">{{ __('Please check your input') }}</div>
                                        @error('experience')
                                            <div class="alert alert-danger p-0 m-0">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-12 mb-3">
                                    <div class="comment-form__input-box">
                                        <label data-vavilon="chooseField">{{__('Choose field')}}</label>
                                        <select name="category_id" required>
                                            <option selected data-vavilon="select"></option>
                                            @foreach ($data as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ old('gender') === $item->id ? 'selected' : '' }}>{{ $item->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">{{ __('Please check your input') }}</div>
                                        @error('category_id')
                                            <div class="alert alert-danger p-0 m-0">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-xl-12 mb-3">
                                    <div class="comment-form__input-box">
                                        <label data-vavilon="cvAttachment">{{__('CV attachment')}}</label>
                                        <input class="form-control form-control-lg" type="file" required id="cv_file"
                                            name="cv_file">
                                        <div class="invalid-feedback">{{ __('Please check your input') }}</div>
                                        @error('cv_file')
                                            <div class="alert alert-danger p-0 m-0">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xl-12 mb-3">
                                    <button type="submit" class="thm-btn comment-form__btn" data-vavilon="send">{{__('Send')}}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('scripts')
    <script>
        function show_notification($form, $response) {
            if ($response.status) {
                $form.removeClass('was-validated')
                $('#contactAlert').html('{{ __('Thank you for trusting us, we will contact you soon') }}')
                $('#contactAlert').removeClass('d-none');
                $([document.documentElement, document.body]).animate({
                    scrollTop: $("#contactAlert").offset().top - 300
                }, 500);
            }
        }
    </script>
@endpush
