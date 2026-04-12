@extends('layouts.app')

@section('title', __('messages.edit_product'))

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

        /* Form Styles */
        .form-label {
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 8px;
            display: block;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            border: 1px solid #e3e6f0;
            padding: 10px;
            font-family: 'Cairo', sans-serif;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.1);
        }

        .preview-container {
            text-align: center;
            margin: 20px 0;
        }

        #preview {
            max-width: 100%;
            max-height: 300px;
            border-radius: 10px;
            margin-top: 15px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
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
        }

        .btn-outline-secondary:hover {
            background: #6c757d;
            color: white;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e3e6f0;
        }

        .form-actions .btn-brand,
        .form-actions .btn-outline-secondary {
            flex: 1;
        }

        .invalid-feedback {
            color: #dc3545;
            font-size: 0.85rem;
            display: block;
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
            }
        }
    </style>

    <div class="container-fluid py-4">
        <div class="hero-section shadow-sm">
            <h2 class="fw-bold mb-1">{{ __('messages.edit_product') }}</h2>
            <p class="opacity-75 mb-0">{{ __('messages.update_product_details') }}</p>
        </div>

        <div class="dashboard-card p-4 shadow-sm">
            <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">{{ __('messages.product_name') }} <span style="color: #dc3545;">*</span></label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        placeholder="{{ __('messages.enter_product_name') }}"
                        value="{{ old('name', $product->name) }}"
                        required
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('messages.price') }} <span style="color: #dc3545;">*</span></label>
                    <input
                        type="number"
                        step="0.01"
                        id="price"
                        name="price"
                        class="form-control @error('price') is-invalid @enderror"
                        placeholder="{{ __('messages.enter_price') }}"
                        value="{{ old('price', $product->price) }}"
                        required
                    >
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label class="form-label">{{ __('messages.description') }}</label>
                    <textarea
                        id="description"
                        name="description"
                        class="form-control @error('description') is-invalid @enderror"
                        placeholder="{{ __('messages.enter_description') }}"
                        rows="3"
                    >{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label class="form-label">{{ __('messages.product_image') }}</label>
                    <input type="file" id="image" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                    <div class="preview-container">
                        <img
                            id="preview"
                            class="preview"
                            src="{{ $product->image ? asset($product->image) : '' }}"
                            style="{{ $product->image ? '' : 'display:none;' }}"
                        >
                    </div>
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('messages.warehouse') }}</label>
                    <select id="warehouse_id" name="warehouse_id" class="form-select @error('warehouse_id') is-invalid @enderror">
                        <option value="">{{ __('messages.select_warehouse') }}</option>
                        @foreach($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}"
                                {{ old('warehouse_id', optional($product->warehouses->first())->id) == $warehouse->id ? 'selected' : '' }}>
                                {{ $warehouse->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('warehouse_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('messages.store') }}</label>
                    <select id="store_ids" name="store_ids[]" multiple size="5" class="form-select @error('store_ids') is-invalid @enderror @error('store_ids.*') is-invalid @enderror">
                        @php $selectedStores = old('store_ids', $product->stores->pluck('id')->toArray()); @endphp
                        @foreach($stores as $store)
                            <option value="{{ $store->id }}" {{ in_array($store->id, $selectedStores) ? 'selected' : '' }}>
                                {{ $store->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('store_ids')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @error('store_ids.*')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-brand">
                    <i class="fas fa-check"></i> {{ __('messages.update') }}
                </button>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> {{ __('messages.back') }}
                </a>
            </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('image')?.addEventListener('change', function (e) {
            const file = e.target.files[0];
            const preview = document.getElementById('preview');

            if (file && preview) {
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
            }
        });
    </script>
@endsection
