@extends('layouts.app')

@section('title', $customer ? __('messages.edit_button') . ' — ' . $customer->full_name : __('messages.add_customer'))

@section('content')
<style>
    .hero-section { background:linear-gradient(135deg,#7c3aed 0%,#4e73df 100%); color:#fff; padding:30px; border-radius:15px; margin-bottom:30px; }
    .dashboard-card { border:none; border-radius:15px; background:#fff; box-shadow:0 4px 12px rgba(0,0,0,.06); }
    .btn-brand { background:#4e73df; color:#fff; border-radius:8px; transition:.3s; }
    .btn-brand:hover { background:#003366; color:#fff; transform:translateY(-2px); }
    .preview-wrap { width:110px; height:110px; border-radius:50%; overflow:hidden; border:3px solid #e3e6f0; background:#f8f9fc; display:flex; align-items:center; justify-content:center; cursor:pointer; }
    .preview-wrap img { width:100%; height:100%; object-fit:cover; }
    .field-error { color:#dc3545; font-size:.8rem; margin-top:3px; }
</style>

{{-- HERO --}}
<div class="hero-section">
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('customers.index') }}" class="btn btn-light btn-sm rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> {{ __('messages.back') }}
        </a>
        <div>
            <h3 class="mb-1">
                @if($customer)
                    <i class="fas fa-edit me-2"></i>{{ __('messages.edit_button') }}: {{ $customer->full_name }}
                @else
                    <i class="fas fa-user-plus me-2"></i>{{ __('messages.add_customer') }}
                @endif
            </h3>
            <p class="mb-0 opacity-75">
                {{ $customer ? __('messages.update_customer_details') : __('messages.fill_customer_details') }}
            </p>
        </div>
    </div>
</div>

<div class="dashboard-card p-4">
    {{-- Validation errors --}}
    @if($errors->any())
        <div class="alert alert-danger border-0 rounded-3 mb-4">
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form id="customerForm" enctype="multipart/form-data">
        @csrf
        @if($customer)
            @method('PUT')
        @endif

        {{-- Photo --}}
        <div class="text-center mb-4">
            <div class="preview-wrap mx-auto" onclick="$('#imageInput').click()">
                @if($customer?->image)
                    <img src="{{ asset('storage/'.$customer->image) }}" id="imgPreview">
                @else
                    <img src="" id="imgPreview" style="display:none;">
                    <i class="fas fa-camera fa-2x text-muted" id="cameraIcon"></i>
                @endif
            </div>
            <small class="text-muted d-block mt-2">{{ __('messages.customer_photo') }}</small>
            <input type="file" id="imageInput" name="image" accept="image/*" class="d-none">
        </div>

        <div class="row g-3">
            {{-- Names --}}
            <div class="col-md-4">
                <label class="form-label fw-semibold">{{ __('messages.first_name') }} <span class="text-danger">*</span></label>
                <input type="text" name="first_name" class="form-control" required maxlength="100"
                       value="{{ old('first_name', $customer?->first_name) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">{{ __('messages.last_name') }} <span class="text-danger">*</span></label>
                <input type="text" name="last_name" class="form-control" required maxlength="100"
                       value="{{ old('last_name', $customer?->last_name) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">{{ __('messages.father_name') }}</label>
                <input type="text" name="father_name" class="form-control" maxlength="100"
                       value="{{ old('father_name', $customer?->father_name) }}">
            </div>

            {{-- Contact --}}
            <div class="col-md-6">
                <label class="form-label fw-semibold">{{ __('messages.email') }}</label>
                <input type="email" name="email" class="form-control" maxlength="255"
                       value="{{ old('email', $customer?->email) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">{{ __('messages.phone') }}</label>
                <input type="text" name="phone" class="form-control" maxlength="20"
                       placeholder="+963 9XX XXX XXX"
                       value="{{ old('phone', $customer?->phone) }}">
            </div>

            {{-- Identity --}}
            <div class="col-md-4">
                <label class="form-label fw-semibold">{{ __('messages.national_id') }} <span class="text-danger">*</span></label>
                <input type="text" name="national_id" class="form-control" required maxlength="20"
                       value="{{ old('national_id', $customer?->national_id) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">{{ __('messages.birth_date') }}</label>
                <input type="date" name="birth_date" class="form-control" id="birthDateInput"
                       value="{{ old('birth_date', $customer?->birth_date?->format('Y-m-d')) }}">
                <small class="field-error" id="dobError"></small>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">{{ __('messages.gender') }}</label>
                <select name="gender" class="form-select">
                    <option value="">—</option>
                    <option value="Male"   {{ old('gender', $customer?->gender) === 'Male'   ? 'selected' : '' }}>{{ __('messages.male') }}</option>
                    <option value="Female" {{ old('gender', $customer?->gender) === 'Female' ? 'selected' : '' }}>{{ __('messages.female') }}</option>
                </select>
            </div>

            {{-- Type & Status --}}
            <div class="col-md-4">
                <label class="form-label fw-semibold">{{ __('messages.customer_type') }} <span class="text-danger">*</span></label>
                <select name="customer_type_id" class="form-select" required>
                    <option value="">{{ __('messages.select_customer_type') }}</option>
                    @foreach($types as $t)
                        <option value="{{ $t->id }}" {{ old('customer_type_id', $customer?->customer_type_id) == $t->id ? 'selected' : '' }}>
                            {{ $t->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">{{ __('messages.customer_status') }} <span class="text-danger">*</span></label>
                <select name="customer_status_id" class="form-select" required>
                    <option value="">{{ __('messages.select_customer_status') }}</option>
                    @foreach($statuses as $s)
                        <option value="{{ $s->id }}" {{ old('customer_status_id', $customer?->customer_status_id) == $s->id ? 'selected' : '' }}>
                            {{ $s->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">{{ __('messages.address') }}</label>
                <input type="text" name="address" class="form-control" maxlength="255"
                       value="{{ old('address', $customer?->address) }}">
            </div>
        </div>

        <div class="d-flex justify-content-end gap-3 mt-4 pt-3 border-top">
            <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary px-4">{{ __('messages.back') }}</a>
            <button type="submit" class="btn btn-brand px-5" id="submitBtn">
                <span id="submitSpinner" class="spinner-border spinner-border-sm me-2 d-none"></span>
                <i class="fas fa-save me-2"></i>{{ $customer ? __('messages.update') : __('messages.save') }}
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
const IS_EDIT     = {{ $customer ? 'true' : 'false' }};
const STORE_URL   = "{{ route('customers.store') }}";
const UPDATE_URL  = "{{ $customer ? route('customers.update', $customer->id) : '' }}";
const CSRF        = "{{ csrf_token() }}";

/* Photo preview */
$('#imageInput').on('change', function() {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        $('#imgPreview').attr('src', e.target.result).show();
        $('#cameraIcon').hide();
    };
    reader.readAsDataURL(file);
});

/* Age validation (must be 18+) */
$('#birthDateInput').on('change', function() {
    const dob  = new Date(this.value);
    const age  = (Date.now() - dob) / (365.25 * 24 * 3600 * 1000);
    if (age < 18) {
        $('#dobError').text('Customer must be at least 18 years old.');
        this.value = '';
    } else {
        $('#dobError').text('');
    }
});

/* Submit via AJAX */
$('#customerForm').on('submit', function(e) {
    e.preventDefault();

    $('#submitSpinner').removeClass('d-none');
    $('#submitBtn').prop('disabled', true);

    const formData = new FormData(this);
    const url      = IS_EDIT ? UPDATE_URL : STORE_URL;
    const method   = IS_EDIT ? 'POST' : 'POST'; // Laravel _method spoofing handles PUT

    $.ajax({
        url, type: method,
        data: formData,
        processData: false,
        contentType: false,
        success: function() {
            window.location.href = "{{ route('customers.index') }}";
        },
        error: function(xhr) {
            $('#submitSpinner').addClass('d-none');
            $('#submitBtn').prop('disabled', false);
            const errs = xhr.responseJSON?.errors || {};
            // Show first error
            const first = Object.values(errs)[0]?.[0] || xhr.responseJSON?.message || 'Validation error.';
            alert(first);
        }
    });
});
</script>
@endpush
