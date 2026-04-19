@extends('layouts.app')

@section('title', __('messages.product_details'))

@section('content')
    <style>
        :root {
            --primary-blue: #003366;
            --accent-blue: #4e73df;
            --light-bg: #f4f7f6;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--accent-blue) 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .hero-section h2 {
            margin: 0;
            font-weight: 700;
        }

        /* Dashboard Card */
        .dashboard-card {
            border: none;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .product-detail-image {
            text-align: center;
            margin-bottom: 30px;
        }

        .product-detail-image img {
            max-width: 100%;
            max-height: 400px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .product-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }

        .info-item {
            padding: 20px;
            background: #f8f9fc;
            border-radius: 12px;
            border-left: 4px solid var(--accent-blue);
        }

        .info-label {
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--primary-blue);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 8px;
        }

        .info-value {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1e293b;
        }

        .info-value.price {
            color: var(--accent-blue);
            font-size: 1.5rem;
        }

        .description-section {
            padding: 20px;
            background: #f8f9fc;
            border-radius: 12px;
            margin-bottom: 30px;
            border-left: 4px solid var(--accent-blue);
        }

        .description-section label {
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--primary-blue);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            display: block;
            margin-bottom: 10px;
        }

        .description-section p {
            margin: 0;
            color: #1e293b;
            line-height: 1.6;
        }

        .actions {
            display: flex;
            gap: 15px;
            padding-top: 20px;
            border-top: 1px solid #e3e6f0;
        }

        .btn-brand {
            background-color: var(--accent-blue);
            color: white;
            border-radius: 8px;
            transition: 0.3s;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            flex: 1;
        }

        .btn-brand:hover {
            background-color: var(--primary-blue);
            color: white;
            transform: translateY(-2px);
        }

        .btn-outline-secondary {
            background: transparent;
            border: 1px solid #6c757d;
            color: #6c757d;
            border-radius: 8px;
            padding: 10px 20px;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            flex: 1;
        }

        .btn-outline-secondary:hover {
            background: #6c757d;
            color: white;
        }

        .empty-state {
            padding: 20px;
            background: #f8f9fc;
            border-radius: 12px;
            text-align: center;
            color: #6c757d;
        }

        @media (max-width: 768px) {
            .product-info-grid {
                grid-template-columns: 1fr;
            }

            .actions {
                flex-direction: column;
            }
        }
    </style>

    <div class="container-fluid py-4">
        <div class="hero-section shadow-sm">
            <h2 class="fw-bold mb-1">{{ __('messages.product_details') }}</h2>
            <p class="opacity-75 mb-0">{{ $product->name }}</p>
        </div>

        <div class="dashboard-card p-4 shadow-sm">
        @if($product->image)
            <div class="product-detail-image">
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
            </div>
        @endif

        <div class="product-info-grid">
            <div class="info-item">
                <div class="info-label">{{ __('messages.product_name') }}</div>
                <div class="info-value">{{ $product->name }}</div>
            </div>

            <div class="info-item">
                <div class="info-label">{{ __('messages.price') }}</div>
                <div class="info-value price">${{ number_format($product->price, 2) }}</div>
            </div>

            <div class="info-item">
                <div class="info-label">{{ __('messages.warehouse') }}</div>
                <div class="info-value">{{ optional($product->warehouses->first())->name ?: __('messages.none') }}</div>
            </div>

            <div class="info-item">
                <div class="info-label">{{ __('messages.store') }}</div>
                <div class="info-value">{{ optional($product->stores->first())->name ?: __('messages.none') }}</div>
            </div>
        </div>

        @if($product->description)
            <div class="description-section">
                <label>{{ __('messages.description') }}</label>
                <p>{{ $product->description }}</p>
            </div>
        @else
            <div class="empty-state">
                {{ __('messages.no_description') }}
            </div>
        @endif

        <div class="actions">
            <a href="{{ route('products.edit', $product) }}" class="btn btn-brand">
                <i class="fas fa-edit"></i> {{ __('messages.edit') }}
            </a>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> {{ __('messages.back') }}
            </a>
        </div>
        </div>
    </div>
@endsection
