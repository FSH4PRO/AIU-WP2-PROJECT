@extends('layouts.app')

@section('title', __('messages.hr_title'))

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

    <div class="container-fluid py-4">
        <div class="hero-section shadow-sm d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold mb-1">{{ __('messages.hr_title') }}</h2>
                <p class="opacity-75 mb-0">{{ __('messages.hr_subtitle') }}</p>
            </div>
            <button id="btn-add" type="button" class="btn btn-light btn-lg fw-bold" data-bs-toggle="modal"
                data-bs-target="#employeeModal" onclick="openEmployeeModal()">
                <i class="fas fa-plus-circle me-2"></i> {{ __('messages.add_employee') }}
            </button>
        </div>

        <div class="dashboard-card p-4">
            <div class="row g-3">
                <div class="col-md-5">
                    <input id="search-input" type="text" class="form-control"
                        placeholder="{{ __('messages.search_placeholder') }}">
                </div>
                <div class="col-md-3">
                    <select id="filter-department" class="form-select">
                        <option value="">{{ __('messages.all_departments') }}</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button id="btn-reset" class="btn btn-outline-secondary w-100">{{ __('messages.reset') }}</button>
                </div>
                <div class="col-md-2 text-center">
                    <span class="badge bg-primary p-2 w-100">{{ __('messages.results') }}: <span
                            id="employee-count">0</span></span>
                </div>
            </div>
        </div>

        <div class="table-container shadow-sm">
            <table class="table table-hover mb-0" id="employees-table">
                <thead>
                    <tr>
                        <th>{{ __('messages.photo') }}</th>
                        <th>{{ __('messages.employee') }}</th>
                        <th>{{ __('messages.contact_info') }}</th>
                        <th>{{ __('messages.department_label') }}</th>
                        <th>{{ __('messages.status_label') }}</th>
                        <th class="text-center">{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="employeeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                <form id="employee-form" enctype="multipart/form-data">
                    <div class="modal-header bg-light">
                        <h5 class="fw-bold mb-0" id="modal-title">{{ __('messages.employee_data') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div id="employee-photo-preview-wrapper" class="mb-3 d-none text-center">
                            <img id="employee-photo-preview" src="" alt="Employee Photo"
                                class="img-fluid rounded shadow-sm" style="max-height: 140px;">
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">{{ __('messages.first_name') }}</label>
                                <input name="first_name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">{{ __('messages.last_name') }}</label>
                                <input name="last_name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Father's Name</label>
                                <input name="father_name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Mother's Name</label>
                                <input name="mother_name" class="form-control" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold">{{ __('messages.email') }}</label>
                                <input name="email" type="email" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">{{ __('messages.phone') }}</label>
                                <input name="phone" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">{{ __('messages.national_id') }}</label>
                                <input name="national_id" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">{{ __('messages.birth_date') }}</label>
                                <input name="birth_date" type="date" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">{{ __('messages.gender') }}</label>
                                <select name="gender" class="form-select" required>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">{{ __('messages.department_label') }}</label>
                                <select name="department_id" class="form-select">
                                    <option value="">{{ __('messages.select_department') }}</option>
                                    @foreach ($departments as $dept)
                                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">{{ __('messages.role_label') }}</label>
                                <select name="role_id" class="form-select" required>
                                    <option value="">{{ __('messages.select_role') }}</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">{{ __('messages.status_field') }}</label>
                                <select name="status" class="form-select" required>
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status['key'] }}">{{ $status['label'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">{{ __('messages.hire_date') }}</label>
                                <input name="hire_date" type="date" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">{{ __('messages.salary') }}</label>
                                <input name="salary" type="number" min="0" class="form-control" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold">{{ __('messages.image') }}</label>
                                <input name="image" type="file" class="form-control" accept="image/*" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold">{{ __('messages.address') }}</label>
                                <textarea name="address" class="form-control" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">{{ __('messages.cancel') }}</button>
                        <button type="submit" class="btn btn-brand"
                            id="submit-button">{{ __('messages.save_data') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        const searchUrl = "{{ route('hr.search') }}";
        const apiBaseUrl = "{{ url('/api/hr/employees') }}";
        const translations = {
            view: @json(__('messages.view_button')),
            edit: @json(__('messages.edit_button')),
            delete: @json(__('messages.delete_button')),
            noRecords: @json(__('messages.no_records')),
            loadingError: @json(__('messages.loading_error')),
            failedSaveData: @json(__('messages.failed_save_data')),
            addNewEmployee: @json(__('messages.add_new_employee')),
            editEmployeeLabel: @json(__('messages.edit_employee')),
            saveData: @json(__('messages.save_data')),
            updateData: @json(__('messages.update_data')),
            confirmDelete: @json(__('messages.confirm_delete_employee')),
        };
        let activeEmployeeId = null;
        const employeeModalElement = document.getElementById('employeeModal');
        const employeeModalInstance = new bootstrap.Modal(employeeModalElement);
        const imageInput = $('[name="image"]');

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function formatEmployeeRow(employee) {
            return `
                <tr>
                    <td>
                        ${employee.image_url ? `<img src="${employee.image_url}" alt="${employee.name}" class="employee-thumbnail">` : '<span class="text-muted">-</span>'}
                    </td>
                    <td>
                        <div class="fw-bold">${employee.name}</div>
                        <div class="text-muted small">${employee.email}</div>
                    </td>
                    <td>
                        <div>${employee.phone || '-'}</div>
                        <div class="text-muted small">${employee.national_id || '-'}</div>
                    </td>
                    <td>
                        <div>${employee.department || '-'}</div>
                    </td>
                    <td><span class="badge bg-info text-dark">${employee.status || '-'}</span></td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-primary me-1" onclick="viewEmployee(${employee.id})">${translations.view}</button>
                        <button type="button" class="btn btn-sm btn-primary me-1" onclick="editEmployee(${employee.id})">${translations.edit}</button>
                        <button type="button" class="btn btn-sm btn-danger" onclick="deleteEmployee(${employee.id})">${translations.delete}</button>
                    </td>
                </tr>
            `;
        }

        function renderEmployees(employees) {
            if (!Array.isArray(employees)) {
                employees = [];
            }

            const rows = employees.map(formatEmployeeRow).join('');
            const tbody = rows ||
                `<tr><td colspan="5" class="text-center py-4 text-muted">${translations.noRecords}</td></tr>`;
            $('#employees-table tbody').html(tbody);
            $('#employee-count').text(employees.length);
        }

        function loadEmployees() {
            const params = {
                search: $('#search-input').val().trim(),
                department: $('#filter-department').val() || '',
            };

            $.ajax({
                url: searchUrl,
                method: 'GET',
                dataType: 'json',
                data: params,
                success(response) {
                    const employees = Array.isArray(response.data) ?
                        response.data :
                        Array.isArray(response) ?
                        response : [];
                    renderEmployees(employees);
                },
                error() {
                    $('#employees-table tbody').html(
                        `<tr><td colspan="5" class="text-center py-4 text-danger">${translations.loadingError}</td></tr>`
                    );
                    $('#employee-count').text(0);
                }
            });
        }

        function openEmployeeModal(employee = null) {
            activeEmployeeId = null;
            $('#employee-form')[0].reset();
            $('#employee-photo-preview-wrapper').addClass('d-none');
            $('#employee-photo-preview').attr('src', '');
            $('#modal-title').text(translations.addNewEmployee);
            $('#submit-button').text(translations.saveData);
            imageInput.prop('required', true);

            if (employee) {
                activeEmployeeId = employee.id;
                $('#modal-title').text(translations.editEmployeeLabel);
                $('#submit-button').text(translations.updateData);
                $('[name="first_name"]').val(employee.first_name);
                $('[name="last_name"]').val(employee.last_name);
                $('[name="father_name"]').val(employee.father_name || '');
                $('[name="mother_name"]').val(employee.mother_name || '');
                $('[name="email"]').val(employee.email);
                $('[name="phone"]').val(employee.phone);
                $('[name="national_id"]').val(employee.national_id);
                $('[name="birth_date"]').val(employee.birth_date);
                $('[name="gender"]').val(employee.gender);
                $('[name="department_id"]').val(employee.department_id || '');
                $('[name="role_id"]').val(employee.role_id || '');
                $('[name="status"]').val(employee.status || '');
                $('[name="hire_date"]').val(employee.hire_date);
                $('[name="salary"]').val(employee.salary || '');
                $('#employee-photo-preview').attr('src', employee.image_url || '');
                if (employee.image_url) {
                    $('#employee-photo-preview-wrapper').removeClass('d-none');
                } else {
                    $('#employee-photo-preview-wrapper').addClass('d-none');
                }
                imageInput.prop('required', false);
                $('[name="address"]').val(employee.address || '');
            }

            employeeModalInstance.show();
        }

        function viewEmployee(employeeId) {
            $.getJSON(`${apiBaseUrl}/${employeeId}`, function(response) {
                const employee = response.employee;
                openEmployeeModal(employee);
            }).fail(function() {
                alert(translations.loadingError);
            });
        }

        function editEmployee(employeeId) {
            $.getJSON(`${apiBaseUrl}/${employeeId}`, function(response) {
                const employee = response.employee;
                openEmployeeModal(employee);
            }).fail(function() {
                alert(translations.loadingError);
            });
        }

        function deleteEmployee(employeeId) {
            if (!confirm(translations.confirmDelete)) {
                return;
            }

            $.ajax({
                url: `${apiBaseUrl}/${employeeId}`,
                method: 'DELETE',
                success() {
                    loadEmployees();
                },
                error() {
                    alert(@json(__('messages.failed_delete_employee')));
                }
            });
        }

        function submitEmployeeForm(event) {
            event.preventDefault();
            const form = $('#employee-form')[0];
            const formData = new FormData(form);
            const url = activeEmployeeId ? `${apiBaseUrl}/${activeEmployeeId}` : "{{ route('hr.store') }}";
            const method = activeEmployeeId ? 'POST' : 'POST';

            if (activeEmployeeId) {
                formData.set('_method', 'PUT');
            }

            $.ajax({
                url: url,
                type: method,
                data: formData,
                processData: false,
                contentType: false,
                success() {
                    employeeModalInstance.hide();
                    loadEmployees();
                },
                error(xhr) {
                    const errors = xhr.responseJSON?.errors || xhr.responseJSON?.message || [
                        translations.failedSaveData
                    ];
                    const message = typeof errors === 'string' ? errors : Object.values(errors).flat().join('\n');
                    alert(message);
                }
            });
        }

        $(document).ready(function() {
            loadEmployees();

            $('#search-input, #filter-department').on('input change', function() {
                loadEmployees();
            });

            $('#btn-reset').on('click', function() {
                $('#search-input').val('');
                $('#filter-department').val('');
                loadEmployees();
            });

            $('#btn-add').on('click', function() {
                openEmployeeModal();
            });

            $('#employee-form').on('submit', submitEmployeeForm);

            window.openEmployeeModal = openEmployeeModal;
        });
    </script>
@endpush
