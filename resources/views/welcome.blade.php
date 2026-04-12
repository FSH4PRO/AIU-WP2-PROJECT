@extends('layouts.app') @section('title', __('messages.login_title'))

@section('content')
    <div class="container">
        <div class="row justify-content-center align-items-center" style="min-height: 70vh;">
            <div class="col-md-5">
                <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 20px;">
                    <div class="row g-0">
                        <div class="col-12 p-5">
                            <div class="text-center mb-4">
                                <div class="bg-primary bg-opacity-10 d-inline-block p-3 rounded-circle mb-3">
                                    <i class="fas fa-lock fa-2x text-primary"></i>
                                </div>
                                <h3 class="fw-bold text-dark">{{ __('messages.login_heading') }}</h3>
                                <p class="text-muted small">{{ __('messages.login_subtitle') }}</p>
                            </div>

                            <form method="POST" action="{{ route('login.post') }}">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">{{ __('messages.username_label') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0"><i
                                                class="fas fa-user text-muted"></i></span>
                                        <input type="text" name="username" class="form-control bg-light border-0 py-2"
                                            placeholder="{{ __('messages.username_placeholder') }}" required>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">{{ __('messages.password_label') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0"><i
                                                class="fas fa-key text-muted"></i></span>
                                        <input type="password" name="password" class="form-control bg-light border-0 py-2"
                                            placeholder="{{ __('messages.password_placeholder') }}" required>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-pill shadow-sm">
                                    {{ __('messages.login_button') }} <i class="fas fa-sign-in-alt ms-2"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4 text-muted small">
                    &copy; 2025 {{ __('messages.login_footer') }}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        /* تخصيص بسيط لإخفاء القائمة الجانبية في صفحة الدخول فقط */
        .sidebar {
            display: none !important;
        }

        .main-wrapper {
            margin-right: 0 !important;
            padding-top: 50px !important;
        }

        .navbar {
            display: none !important;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            height: 100vh;
        }

        .form-control:focus {
            background-color: #fff !important;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
        }
    </style>
@endpush
