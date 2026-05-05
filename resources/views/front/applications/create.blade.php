@extends('front.layout.app')
@section('content')
    <section class="contact-page contact-page-two">
        <div class="container">
            <div class="section-title text-center">
                <h2 class="section-title__title" >
                    {{ __('Recruitment application') }}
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
                        <form action="{{ route('applications.store') }}" method="POST" novalidate
                              class="needs-validation comment-one__form" novalidate="novalidate"
                              data-after-submit="show_notification" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-xl-6 mb-3">
                                    <div class="comment-form__input-box">
                                        <label  class="form-label">{{ __('Full name') }}</label>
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
                                        <label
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
                                        <label class="form-label">{{ __('Email address') }}</label>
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
                                        <label class="form-label">{{ __('Phone number') }}</label>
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
                                        <label  class="form-label">{{ __('Date of birth') }}</label>
                                        <input type="text" data-input="date" name="birth_date" class="form-control"
                                               value="{{ old('birth_date') }}">
                                        <div class="invalid-feedback">{{ __('Please check your input') }}</div>
                                        @error('birth_date')
                                        <div class="alert alert-danger p-0 m-0">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-6 mb-3 d-flex align-items-center">
                                    <label class="me-2">{{ __('Gender') }}</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" id="male"
                                               value="male"
                                               {{ old('gender') === 'male' ? 'checked=true' : '' }} required>
                                        <label class="form-check-label" for="male" >{{ __('Male') }}</label>
                                        <div class="invalid-feedback">{{ __('Please check your input') }}</div>
                                        @error('gender')
                                        <div class="alert alert-danger p-0 m-0">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" data-input type="radio" name="gender"
                                               id="female"
                                               value="female"
                                               {{ old('gender') === 'female' ? 'checked=true' : '' }} required>
                                        <label class="form-check-label" for="female" >{{ __('Female') }}</label>
                                        <div class="invalid-feedback">{{ __('Please check your input') }}</div>
                                        @error('gender')
                                        <div class="alert alert-danger p-0 m-0">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-6 mb-3">
                                    <div class="comment-form__input-box">
                                        <label>{{ __('Educational degree') }}</label>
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
                                        <label>{{ __('Specialization') }}</label>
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
                                        <label>{{ __('job') }}</label>
                                        <input type="text" name="job_title" required value="{{ old('job_title') }}">
                                        <div class="invalid-feedback">{{ __('Please check your input') }}</div>
                                        @error('job_title')
                                        <div class="alert alert-danger p-0 m-0">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-6 mb-3">
                                    <div class="comment-form__input-box">
                                        <label>{{ __('Years of expertise') }}</label>
                                        <input type="number" name="experience" required value="{{ old('experience') }}">
                                        <div class="invalid-feedback">{{ __('Please check your input') }}</div>
                                        @error('experience')
                                        <div class="alert alert-danger p-0 m-0">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-12 mb-3">
                                    <div class="comment-form__input-box">
                                        <label>{{ __('Choose field') }}</label>
                                        <select name="category_id" required>
                                            <option selected value="0">{{ __('Select') }}</option>
                                            @foreach ($data as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ old('category_id') === $item->id ? 'selected' : '' }}>{{ $item->title }}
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
                                        <label>{{__('CV link')}}</label>
                                        <input type="text" name="cv_link" required value="{{ old('cv_link') }}">
                                        <div class="invalid-feedback">{{ __('Please check your input') }}</div>
                                        @error('cv_link')
                                        <div class="alert alert-danger p-0 m-0">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-12 mb-3">
                                    <div class="comment-form__input-box">
                                        <label>{{ __('CV attachment') }}</label>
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
                                    <button type="submit" class="thm-btn comment-form__btn"
                                            >{{ __('Send') }}</button>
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
