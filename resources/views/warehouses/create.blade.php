@extends('layouts.app')
@section('title', $warehouse ? __('messages.edit_warehouse') : __('messages.add_warehouse'))

@section('content')
    <style>
        .hero-section {
            background: linear-gradient(135deg, #0f766e 0%, #0369a1 100%);
            color: #fff;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .dashboard-card {
            border: none;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .06);
        }

        .btn-brand {
            background: #0f766e;
            color: #fff;
            border-radius: 8px;
            transition: .3s;
        }

        .btn-brand:hover {
            background: #0c4a6e;
            color: #fff;
            transform: translateY(-2px);
        }

        .field-error {
            color: #dc3545;
            font-size: .8rem;
            margin-top: 3px;
        }

        .file-zone {
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 28px;
            text-align: center;
            cursor: pointer;
            transition: .3s;
        }

        .file-zone:hover {
            border-color: #0f766e;
            background: #f0fdfa;
        }
    </style>

    <div class="hero-section">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('warehouses.index') }}" class="btn btn-light btn-sm rounded-pill px-3">
                <i class="fas fa-arrow-left me-1"></i> {{ __('messages.back') }}
            </a>
            <div>
                <h3 class="mb-1">
                    @if ($warehouse)
                        <i class="fas fa-edit me-2"></i>{{ __('messages.edit_warehouse') }}: {{ $warehouse->name }}
                    @else
                        <i class="fas fa-plus me-2"></i>{{ __('messages.add_warehouse') }}
                    @endif
                </h3>
                <p class="mb-0 opacity-75">
                    {{ $warehouse ? __('messages.update_warehouse_details') : __('messages.fill_warehouse_details') }}
                </p>
            </div>
        </div>
    </div>

    <div class="dashboard-card p-4">
        @if ($errors->any())
            <div class="alert alert-danger border-0 rounded-3 mb-4">
                <ul class="mb-0">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="warehouseForm" enctype="multipart/form-data">
            @csrf
            @if ($warehouse)
                @method('PUT')
            @endif

            <div class="row g-3">
                {{-- Name --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">{{ __('messages.warehouse_name') }} <span
                            class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required maxlength="100"
                        value="{{ old('name', $warehouse?->name) }}">
                </div>

                {{-- City --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">{{ __('messages.city') }}</label>
                    <select name="city" class="form-select">
                        <option value="">— {{ __('messages.select_city') }} —</option>
                        @foreach ($cities as $c)
                            <option value="{{ $c }}"
                                {{ old('city', $warehouse?->city) === $c ? 'selected' : '' }}>{{ $c }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Phone --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">{{ __('messages.phone') }}</label>
                    <input type="text" name="phone" class="form-control" maxlength="20" placeholder="+963 1X XXXXXXX"
                        value="{{ old('phone', $warehouse?->phone) }}">
                </div>

                {{-- Manager --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">{{ __('messages.select_manager') }}</label>
                    <select name="manager_id" class="form-select">
                        <option value="">— {{ __('messages.none') }} —</option>
                        @foreach ($managers as $m)
                            <option value="{{ $m->id }}"
                                {{ old('manager_id', $warehouse?->manager_id) == $m->id ? 'selected' : '' }}>
                                {{ $m->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Address --}}
                <div class="col-12">
                    <label class="form-label fw-semibold">{{ __('messages.address') }}</label>
                    <input type="text" name="address" class="form-control" maxlength="255"
                        value="{{ old('address', $warehouse?->address) }}">
                </div>

                {{-- Linked Stores --}}
                <div class="col-12">
                    <label class="form-label fw-semibold">{{ __('messages.stores') }}</label>
                    <select name="store_ids[]" class="form-select" multiple style="height:110px;">
                        @foreach ($stores as $s)
                            <option value="{{ $s->id }}"
                                {{ in_array($s->id, (array) old('store_ids', $warehouse?->stores->pluck('id')->toArray() ?? [])) ? 'selected' : '' }}>
                                {{ $s->name }} @if ($s->city)
                                    ({{ $s->city }})
                                @endif
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">{{ __('messages.multi_select_hint') }}</small>
                </div>

                {{-- Brochure Upload --}}
                <div class="col-12">
                    <label class="form-label fw-semibold">{{ __('messages.brochure') }}</label>
                    <div class="file-zone" onclick="$('#brochureInput').click()">
                        <i class="fas fa-file-pdf fa-2x text-muted mb-2 d-block"></i>
                        <span id="fileLabel" class="text-muted small">
                            @if ($warehouse?->brochure)
                                <i class="fas fa-check-circle text-success me-1"></i>
                                {{ __('messages.current_brochure') }}: {{ basename($warehouse->brochure) }}
                                — {{ __('messages.click_to_replace') }}
                            @else
                                {{ __('messages.click_to_upload') }} (PDF, DOC — max 5 MB)
                            @endif
                        </span>
                    </div>
                    <input type="file" id="brochureInput" name="brochure" accept=".pdf,.doc,.docx" class="d-none">
                </div>
            </div>

            <div class="d-flex justify-content-end gap-3 mt-4 pt-3 border-top">
                <a href="{{ route('warehouses.index') }}"
                    class="btn btn-outline-secondary px-4">{{ __('messages.back') }}</a>
                <button type="submit" class="btn btn-brand px-5" id="submitBtn">
                    <span id="submitSpinner" class="spinner-border spinner-border-sm me-2 d-none"></span>
                    <i class="fas fa-save me-2"></i>{{ $warehouse ? __('messages.update') : __('messages.save') }}
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        const IS_EDIT = {{ $warehouse ? 'true' : 'false' }};
        const STORE_URL = "{{ route('warehouses.store') }}";
        const UPDATE_URL = "{{ $warehouse ? route('warehouses.update', $warehouse->id) : '' }}";
        const CSRF = "{{ csrf_token() }}";

        $('#brochureInput').on('change', function() {
            const name = this.files[0]?.name || '';
            if (name) $('#fileLabel').html(`<i class="fas fa-check-circle text-success me-1"></i>${name}`);
        });

        $('#warehouseForm').on('submit', function(e) {
            e.preventDefault();
            $('#submitSpinner').removeClass('d-none');
            $('#submitBtn').prop('disabled', true);

            const fd = new FormData(this);
            $.ajax({
                url: IS_EDIT ? UPDATE_URL : STORE_URL,
                type: 'POST',
                data: fd,
                processData: false,
                contentType: false,
                success: () => {
                    window.location.href = "{{ route('warehouses.index') }}";
                },
                error: xhr => {
                    $('#submitSpinner').addClass('d-none');
                    $('#submitBtn').prop('disabled', false);
                    const errs = xhr.responseJSON?.errors || {};
                    const first = Object.values(errs)[0]?.[0] || xhr.responseJSON?.message ||
                        'Validation error.';
                    alert(first);
                }
            });
        });
    </script>
@endpush
