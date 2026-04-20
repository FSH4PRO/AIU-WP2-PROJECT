@extends('layouts.app')

@section('title', __('messages.add_store'))

@section('content')
    <div class="dashboard-card p-4 shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>{{ __('messages.add_store') }}</h2>
                <p class="text-muted mb-0">{{ __('messages.fill_store_details') }}</p>
            </div>
            <a href="{{ route('stores.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> {{ __('messages.back') }}
            </a>
        </div>

        <form action="{{ route('stores.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">{{ __('messages.store_name') }}</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('messages.governorate') }}</label>
                    <select name="city" class="form-select @error('city') is-invalid @enderror">
                        <option value="">{{ __('messages.select_governorate') }}</option>
                        @foreach($provinces as $province)
                            <option value="{{ $province->name }}" {{ old('city') == $province->name ? 'selected' : '' }}>
                                {{ $province->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('messages.address') }}</label>
                    <input type="text" name="address" value="{{ old('address') }}" class="form-control @error('address') is-invalid @enderror">
                    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('messages.phone') }}</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('messages.brochure') }}</label>
                    <input type="file" name="brochure" class="form-control @error('brochure') is-invalid @enderror" accept="application/pdf,image/*">
                    @error('brochure')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('messages.select_manager') }}</label>
                    <select name="manager_id" class="form-select @error('manager_id') is-invalid @enderror">
                        <option value="">{{ __('messages.select_manager') }}</option>
                        @foreach($managers as $manager)
                            <option value="{{ $manager->id }}" {{ old('manager_id') == $manager->id ? 'selected' : '' }}>
                                {{ $manager->full_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('manager_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label class="form-label">{{ __('messages.select_staff') }}</label>
                    <select name="staff_ids[]" multiple size="6" class="form-select @error('staff_ids') is-invalid @enderror @error('staff_ids.*') is-invalid @enderror">
                        @foreach($staff as $employee)
                            <option value="{{ $employee->id }}" {{ in_array($employee->id, old('staff_ids', [])) ? 'selected' : '' }}>
                                {{ $employee->full_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('staff_ids')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @error('staff_ids.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-brand">{{ __('messages.save') }}</button>
                <a href="{{ route('stores.index') }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
            </div>
        </form>
    </div>
@endsection
