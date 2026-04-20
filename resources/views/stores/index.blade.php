@extends('layouts.app')

@section('title', __('messages.stores_list'))

@section('content')
    <style>
        /* الستايل الجديد: ألوان AIU واحترافية عالية */
        :root {
            --primary-blue: #003366;
            --accent-blue: #4e73df;
            --light-bg: #f4f7f6;
        }

        body {
            background-color: var(--light-bg);
            font-family: 'Cairo', sans-serif;
        }

        /* تنسيق الكروت */
        .dashboard-card {
            border: none;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .hero-section {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--accent-blue) 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        /* تنسيق الجدول */
        .table-container {
            background: #fff;
            border-radius: 15px;
            overflow: hidden;
        }

        .table thead {
            background: #f8f9fc;
        }

        .table thead th {
            border: none;
            color: var(--primary-blue);
            font-weight: 700;
            padding: 15px;
        }

        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f1f1;
        }

        .employee-thumbnail {
            width: 48px;
            height: 48px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #e3e6f0;
        }

        /* الأزرار والحقول */
        .btn-brand {
            background-color: var(--accent-blue);
            color: white;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn-brand:hover {
            background-color: var(--primary-blue);
            color: white;
            transform: translateY(-2px);
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            border: 1px solid #e3e6f0;
            padding: 10px;
        }
    </style>
    <div class="dashboard-card p-4 shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>{{ __('messages.stores_list') }}</h2>
                <p class="text-muted mb-0">{{ __('messages.manage_stores_desc') }}</p>
            </div>
            <a href="{{ route('stores.create') }}" class="btn btn-brand">
                <i class="fas fa-plus"></i> {{ __('messages.add_store') }}
            </a>
        </div>

        <form method="GET" class="row gx-3 gy-3 mb-4">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="{{ __('messages.search_stores') }}"
                    value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="governorate" class="form-select">
                    <option value="">{{ __('messages.select_governorate') }}</option>
                    @foreach ($governorates as $governorate)
                        <option value="{{ $governorate }}" {{ request('governorate') === $governorate ? 'selected' : '' }}>
                            {{ $governorate }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-brand w-100">{{ __('messages.search') }}</button>
                <a href="{{ route('stores.index') }}"
                    class="btn btn-outline-secondary w-100">{{ __('messages.clear') }}</a>
            </div>
        </form>

        @if ($stores->isEmpty())
            <div class="alert alert-warning">{{ __('messages.no_stores_found') }}</div>
        @else
            <div class="table-responsive custom-table-container">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>{{ __('messages.store_name') }}</th>
                            <th>{{ __('messages.governorate') }}</th>
                            <th>{{ __('messages.contact_info') }}</th>
                            <th>{{ __('messages.brochure') }}</th>
                            <th>{{ __('messages.manager') }}</th>
                            <th>{{ __('messages.products') }}</th>
                            <th>{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($stores as $store)
                            <tr>
                                <td>{{ $store->name }}</td>
                                <td>{{ $store->city ?: __('messages.none') }}</td>
                                <td>
                                    <div>{{ $store->address ?: __('messages.none') }}</div>
                                    <div>{{ $store->phone ?: __('messages.none') }}</div>
                                </td>
                                <td>
                                    @if ($store->brochure)
                                        <a href="{{ asset($store->brochure) }}" target="_blank"
                                            class="btn btn-sm btn-outline-secondary">
                                            <i class="fas fa-download"></i> {{ __('messages.download') }}
                                        </a>
                                    @else
                                        <span class="text-muted">{{ __('messages.none') }}</span>
                                    @endif
                                </td>
                                <td>{{ optional($store->manager)->full_name ?: __('messages.none') }}</td>
                                <td>{{ $store->products->count() }}</td>
                                <td class="d-flex gap-2">
                                    <a href="{{ route('stores.show', $store) }}"
                                        class="btn btn-outline-secondary btn-sm">{{ __('messages.view_button') }}</a>
                                    <a href="{{ route('stores.edit', $store) }}"
                                        class="btn btn-brand btn-sm">{{ __('messages.edit') }}</a>
                                    @if (session('role_name') === 'manager')
                                        <form action="{{ route('stores.destroy', $store) }}" method="POST" class="m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('{{ __('messages.confirm_delete_store') }}');">
                                                {{ __('messages.delete') }}
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
