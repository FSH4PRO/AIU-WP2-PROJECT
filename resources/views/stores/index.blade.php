@extends('layouts.app')

@section('title', __('messages.stores_list'))

@section('content')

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
                    @foreach($governorates as $governorate)
                        <option value="{{ $governorate }}" {{ request('governorate') === $governorate ? 'selected' : '' }}>
                            {{ $governorate }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-brand w-100">{{ __('messages.search') }}</button>
                <a href="{{ route('stores.index') }}" class="btn btn-outline-secondary w-100">{{ __('messages.clear') }}</a>
            </div>
        </form>

        @if($stores->isEmpty())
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
                        @foreach($stores as $store)
                            <tr>
                                <td>{{ $store->name }}</td>
                                <td>{{ $store->city ?: __('messages.none') }}</td>
                                <td>
                                    <div>{{ $store->address ?: __('messages.none') }}</div>
                                    <div>{{ $store->phone ?: __('messages.none') }}</div>
                                </td>
                                <td>
                                    @if($store->brochure)
                                        <a href="{{ asset($store->brochure) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                            <i class="fas fa-download"></i> {{ __('messages.download') }}
                                        </a>
                                    @else
                                        <span class="text-muted">{{ __('messages.none') }}</span>
                                    @endif
                                </td>
                                <td>{{ optional($store->manager)->full_name ?: __('messages.none') }}</td>
                                <td>{{ $store->products->count() }}</td>
                                <td class="d-flex gap-2">
                                    <a href="{{ route('stores.show', $store) }}" class="btn btn-outline-secondary btn-sm">{{ __('messages.view_button') }}</a>
                                    <a href="{{ route('stores.edit', $store) }}" class="btn btn-brand btn-sm">{{ __('messages.edit') }}</a>
                                    @if(session('user_role') === 'manager')
                                        <form action="{{ route('stores.destroy', $store) }}" method="POST" class="m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('{{ __('messages.confirm_delete_store') }}');">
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
