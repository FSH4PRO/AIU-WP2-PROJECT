@extends('layouts.app')

@section('title', __('messages.store_details'))

@section('content')
    <div class="dashboard-card p-4 shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>{{ __('messages.store_details') }}</h2>
                <p class="text-muted mb-0">{{ __('messages.store_detail_subtitle') }}</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('stores.edit', $store) }}" class="btn btn-brand">{{ __('messages.edit') }}</a>
                <a href="{{ route('stores.index') }}" class="btn btn-outline-secondary">{{ __('messages.back') }}</a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card p-4">
                    <h4>{{ $store->name }}</h4>
                    <p class="text-muted mb-3">{{ __('messages.governorate') }}: {{ $store->city ?: __('messages.none') }}</p>
                    <p><strong>{{ __('messages.address') }}:</strong> {{ $store->address ?: __('messages.none') }}</p>
                    <p><strong>{{ __('messages.phone') }}:</strong> {{ $store->phone ?: __('messages.none') }}</p>
                    <p><strong>{{ __('messages.brochure') }}:</strong>
                        @if($store->brochure)
                            <a href="{{ asset($store->brochure) }}" target="_blank">{{ __('messages.download') }}</a>
                        @else
                            {{ __('messages.none') }}
                        @endif
                    </p>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card p-4">
                    <h5>{{ __('messages.store_assignments') }}</h5>
                    <p><strong>{{ __('messages.manager') }}:</strong> {{ optional($store->manager)->full_name ?: __('messages.none') }}</p>
                    <p><strong>{{ __('messages.staff_members') }}:</strong></p>
                    @if($store->staff->isEmpty())
                        <p class="text-muted">{{ __('messages.no_staff_assigned') }}</p>
                    @else
                        <ul>
                            @foreach($store->staff as $employee)
                                <li>{{ $employee->full_name }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <div class="col-12">
                <div class="card p-4">
                    <h5>{{ __('messages.products') }}</h5>
                    @if($store->products->isEmpty())
                        <p class="text-muted">{{ __('messages.no_products_available') }}</p>
                    @else
                        <ul>
                            @foreach($store->products as $product)
                                <li>{{ $product->name }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <div class="col-12">
                <div class="card p-4">
                    <h5>{{ __('messages.warehouses') }}</h5>
                    @if($store->warehouses->isEmpty())
                        <p class="text-muted">{{ __('messages.none') }}</p>
                    @else
                        <ul>
                            @foreach($store->warehouses as $warehouse)
                                <li>{{ $warehouse->name }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
