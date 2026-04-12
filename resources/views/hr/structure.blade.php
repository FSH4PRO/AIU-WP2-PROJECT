@extends('layouts.app')

@section('title', __('messages.structure_title'))

@section('content')
    <style>
        /* توحيد الستايل مع صفحة الموظفين */
        :root {
            --primary-blue: #003366;
            --accent-blue: #4e73df;
            --light-bg: #f8f9fc;
        }

        body {
            background-color: var(--light-bg);
            font-family: 'Cairo', sans-serif;
        }

        .header-card {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--accent-blue) 100%);
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .structure-card {
            border: none;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            border-top: 5px solid var(--accent-blue);
            height: 100%;
        }

        .form-label {
            font-weight: 700;
            color: var(--primary-blue);
            font-size: 0.9rem;
        }

        .table thead th {
            background-color: #f8f9fc;
            color: var(--primary-blue);
            border: none;
            font-weight: 800;
            text-transform: uppercase;
            font-size: 0.8rem;
        }

        .btn-brand {
            background: var(--accent-blue);
            color: white;
            border-radius: 8px;
            font-weight: 600;
            padding: 8px 20px;
            border: none;
        }

        .btn-brand:hover {
            background: var(--primary-blue);
            color: white;
            transform: translateY(-2px);
            transition: 0.3s;
        }

        .badge-stat {
            font-size: 0.9rem;
            padding: 8px 15px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>

    <div class="container-fluid py-4">
        <div class="header-card shadow-sm">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="fw-bold mb-1"><i class="fas fa-sitemap me-2"></i> {{ __('messages.structure_title') }}</h2>
                    <p class="mb-0 opacity-75">{{ __('messages.structure_subtitle') }}</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                        <span class="badge-stat text-white">{{ __('messages.departments') }}:
                            {{ $departments->count() }}</span>
                    </div>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm mb-4" style="border-right: 5px solid #e74a3b !important;">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li><i class="fas fa-exclamation-triangle me-2"></i> {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('status'))
            <div class="alert alert-success border-0 shadow-sm mb-4" style="border-right: 5px solid #1cc88a !important;">
                <i class="fas fa-check-circle me-2"></i> {{ session('status') }}
            </div>
        @endif

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="structure-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0 text-primary"><i class="fas fa-building me-2"></i>
                            {{ __('messages.add_department') }}</h5>
                    </div>

                    <form method="POST" action="{{ route('hr.structure.departments.store') }}" class="mb-4">
                        @csrf
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">{{ __('messages.department_name') }}</label>
                                <input name="name" class="form-control"
                                    placeholder="{{ __('messages.department_name_placeholder') }}" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">{{ __('messages.department_description') }}</label>
                                <textarea name="description" class="form-control" rows="2"
                                    placeholder="{{ __('messages.department_description_placeholder') }}"></textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-brand w-100 mt-2">
                            <i class="fas fa-plus me-1"></i> {{ __('messages.save_department') }}
                        </button>
                    </form>

                    <div class="table-responsive shadow-sm rounded border">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('messages.department_table_name') }}</th>
                                    <th>{{ __('messages.department_table_description') }}</th>
                                    <th class="text-center">{{ __('messages.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($departments as $department)
                                    <tr>
                                        <td class="fw-bold text-dark">{{ $department->name }}</td>
                                        <td class="small text-muted">{{ Str::limit($department->description, 40) }}</td>
                                        <td class="text-center">
                                            <form method="POST"
                                                action="{{ route('hr.structure.departments.destroy', $department) }}"
                                                onsubmit="return confirm('{{ __('messages.delete_department_confirm') }}');">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-outline-danger btn-sm border-0"><i
                                                        class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted small">
                                            {{ __('messages.no_departments') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="structure-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0 text-primary"><i class="fas fa-user-tag me-2"></i>
                            {{ __('messages.add_position') }}</h5>
                    </div>

                    <form method="POST" action="{{ route('hr.structure.roles.store') }}" class="mb-4">
                        @csrf
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">{{ __('messages.position_name') }}</label>
                                <input name="name" class="form-control"
                                    placeholder="{{ __('messages.position_name_placeholder') }}" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">{{ __('messages.position_description') }}</label>
                                <textarea name="description" class="form-control" rows="2"
                                    placeholder="{{ __('messages.position_description_placeholder') }}"></textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-brand w-100 mt-2">
                            <i class="fas fa-plus me-1"></i> {{ __('messages.save_position') }}
                        </button>
                    </form>

                    <div class="table-responsive shadow-sm rounded border">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('messages.position_table_name') }}</th>
                                    <th>{{ __('messages.position_table_description') }}</th>
                                    <th class="text-center">{{ __('messages.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($roles as $role)
                                    <tr>
                                        <td class="fw-bold text-dark">{{ $role->name }}</td>
                                        <td class="small text-muted">{{ Str::limit($role->description, 40) }}</td>
                                        <td class="text-center">
                                            <form method="POST" action="{{ route('hr.structure.roles.destroy', $role) }}"
                                                onsubmit="return confirm('{{ __('messages.delete_position_confirm') }}');">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-outline-danger btn-sm border-0"><i
                                                        class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted small">
                                            {{ __('messages.no_positions') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
