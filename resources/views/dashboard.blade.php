@extends('layouts.app')

@section('title', __('messages.dashboard'))

@section('content')
    <style>
        :root {
            --primary-dark: #003366;
            --accent-blue: #4e73df;
            --bg-light: #f8f9fc;
        }

        body {
            background-color: var(--bg-light);
            font-family: 'Cairo', sans-serif;
        }

        /* كرت الترحيب */
        .welcome-banner {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--accent-blue) 100%);
            border-radius: 20px;
            padding: 40px;
            color: white;
            margin-bottom: 30px;
            box-shadow: 0 10px 20px rgba(0, 51, 102, 0.2);
            position: relative;
            overflow: hidden;
        }

        .welcome-banner::after {
            content: '\f5ad';
            /* أيقونة متجر من FontAwesome */
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            position: absolute;
            left: 5%;
            top: 50%;
            transform: translateY(-50%);
            font-size: 8rem;
            opacity: 0.1;
        }

        /* كروت الإحصائيات */
        .stat-card {
            border: none;
            border-radius: 15px;
            transition: all 0.3s ease;
            background: #fff;
        }

        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
        }

        .icon-box {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        /* الروابط السريعة */
        .quick-link-card {
            border: 2px solid transparent;
            border-radius: 15px;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
            display: block;
            background: #fff;
        }

        .quick-link-card:hover {
            border-color: var(--accent-blue);
            background: #f0f4ff;
        }
    </style>

    <div class="container-fluid py-4">

        <div class="welcome-banner">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h1 class="fw-bold">{{ __('messages.dashboard_welcome', ['name' => session('user_name')]) }}</h1>
                    <p class="lead opacity-75">{{ __('messages.dashboard_subtitle') }}</p>
                    <div class="mt-4">
                        <span
                            class="badge bg-white text-primary px-3 py-2 rounded-pill">{{ __('messages.user_role', ['role' => session('role_name')]) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="stat-card p-4 shadow-sm border-bottom border-primary border-5">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted fw-bold">{{ __('messages.employees_total') }}</h6>
                            <h2 class="fw-bold mb-0 text-dark">{{ $totalEmployees }}</h2>
                        </div>
                        <div class="icon-box bg-light-primary text-primary">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>

            @foreach ($statusCounts as $stat)
                <div class="col-md-3">
                    <div class="stat-card p-4 shadow-sm border-bottom border-success border-5">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted fw-bold">
                                    {{ $stat->name ?? ($stat->status_name ?? __('messages.unauthorized')) }}</h6>
                                <h2 class="fw-bold mb-0 text-dark">{{ $stat->employee_count ?? ($stat->count ?? 0) }}</h2>
                            </div>
                            <div class="icon-box bg-light-success text-success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- Block 2: Customer stats --}}
            <div class="col-md-3">
                <a href="{{ route('customers.index') }}" style="text-decoration:none;">
                    <div class="stat-card p-4 shadow-sm border-5" style="border-bottom:5px solid #7c3aed !important;">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted fw-bold">{{ __('messages.customers_title') }}</h6>
                                <h2 class="fw-bold mb-0 text-dark">{{ $totalCustomers ?? 0 }}</h2>
                            </div>
                            <div class="icon-box" style="background:#f5f3ff; color:#7c3aed; width:60px; height:60px; border-radius:12px; display:flex; align-items:center; justify-content:center;">
                                <i class="fas fa-user-friends"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('marketing.gifts') }}" style="text-decoration:none;">
                    <div class="stat-card p-4 shadow-sm border-5" style="border-bottom:5px solid #db2777 !important;">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted fw-bold">{{ __('messages.vip_customers') }}</h6>
                                <h2 class="fw-bold mb-0 text-dark">{{ $vipCustomers ?? 0 }}</h2>
                            </div>
                            <div class="icon-box" style="background:#fdf2f8; color:#db2777; width:60px; height:60px; border-radius:12px; display:flex; align-items:center; justify-content:center;">
                                <i class="fas fa-crown"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Block 4: Warehouse stat --}}
            <div class="col-md-3">
                <a href="{{ route('warehouses.index') }}" style="text-decoration:none;">
                    <div class="stat-card p-4 shadow-sm border-5" style="border-bottom:5px solid #0f766e !important;">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted fw-bold">{{ __('messages.warehouses_title') }}</h6>
                                <h2 class="fw-bold mb-0 text-dark">{{ $totalWarehouses ?? 0 }}</h2>
                            </div>
                            <div class="icon-box" style="background:#f0fdfa; color:#0f766e; width:60px; height:60px; border-radius:12px; display:flex; align-items:center; justify-content:center;">
                                <i class="fas fa-warehouse"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            {{-- products count --}}
            <div class="col-md-3">
                <a href="{{ route('products.index') }}" style="text-decoration:none;">
                    <div class="stat-card p-4 shadow-sm border-5" style="border-bottom:5px solid #f59e0b !important;">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted fw-bold">{{ __('messages.products_title') }}</h6>
                                <h2 class="fw-bold mb-0 text-dark">{{ $totalProducts ?? 0 }}</h2>
                            </div>
                            <div class="icon-box" style="background:#fffbeb; color:#f59e0b; width:60px; height:60px; border-radius:12px; display:flex; align-items:center; justify-content:center;">
                                <i class="fas fa-boxes"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>


        </div>

        <h4 class="fw-bold mb-4 text-dark"><i class="fas fa-rocket me-2"></i> {{ __('messages.quick_access') }}</h4>
        <div class="row g-4">
            <div class="col-md-4">
                <a href="{{ route('hr.index') }}" class="quick-link-card p-4 shadow-sm text-center">
                    <i class="fas fa-user-tie fa-3x text-primary mb-3"></i>
                    <h5 class="fw-bold text-dark">{{ __('messages.manage_employees') }}</h5>
                    <p class="text-muted small mb-0">{{ __('messages.employees_management_desc') }}</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('hr.structure') }}" class="quick-link-card p-4 shadow-sm text-center">
                    <i class="fas fa-sitemap fa-3x text-info mb-3"></i>
                    <h5 class="fw-bold text-dark">{{ __('messages.manage_structure') }}</h5>
                    <p class="text-muted small mb-0">{{ __('messages.structure_management_desc') }}</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('products.index') }}" class="quick-link-card p-4 shadow-sm text-center">
                    <i class="fas fa-boxes fa-3x text-warning mb-3"></i>
                    <h5 class="fw-bold text-dark">{{ __('messages.manage_products') }}</h5>
                    <p class="text-muted small mb-0">{{ __('messages.products_management_desc') }}</p>
                </a>
            </div>
            {{-- Block 2 quick access cards --}}
            <div class="col-md-4">
                <a href="{{ route('customers.index') }}" class="quick-link-card p-4 shadow-sm text-center">
                    <i class="fas fa-user-friends fa-3x mb-3" style="color:#7c3aed;"></i>
                    <h5 class="fw-bold text-dark">{{ __('messages.customers_title') }}</h5>
                    <p class="text-muted small mb-0">{{ __('messages.customers_subtitle') }}</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('marketing.index') }}" class="quick-link-card p-4 shadow-sm text-center">
                    <i class="fas fa-bullhorn fa-3x mb-3" style="color:#db2777;"></i>
                    <h5 class="fw-bold text-dark">{{ __('messages.marketing_title') }}</h5>
                    <p class="text-muted small mb-0">{{ __('messages.marketing_subtitle') }}</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('marketing.gifts') }}" class="quick-link-card p-4 shadow-sm text-center">
                    <i class="fas fa-gift fa-3x mb-3" style="color:#7c3aed;"></i>
                    <h5 class="fw-bold text-dark">{{ __('messages.gifts_title') }}</h5>
                    <p class="text-muted small mb-0">{{ __('messages.gifts_subtitle') }}</p>
                </a>
            </div>

            {{-- Block 4: Warehouse quick access --}}
            <div class="col-md-4">
                <a href="{{ route('warehouses.index') }}" class="quick-link-card p-4 shadow-sm text-center">
                    <i class="fas fa-warehouse fa-3x mb-3" style="color:#0f766e;"></i>
                    <h5 class="fw-bold text-dark">{{ __('messages.warehouses_title') }}</h5>
                    <p class="text-muted small mb-0">{{ __('messages.warehouses_subtitle') }}</p>
                </a>
            </div>
        </div>
    </div>

@endsection
