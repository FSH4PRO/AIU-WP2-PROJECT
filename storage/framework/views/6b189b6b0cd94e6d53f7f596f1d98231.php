<?php $__env->startSection('title', __('messages.hr_title')); ?>

<?php $__env->startSection('content'); ?>




    <style>
        /* الستايلات العصرية - Modern UI */
        :root {
            --primary-blue: #0d2a4a;
            --accent-blue: #007bff;
            --soft-bg: #f8fafd;
            --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --transition-speed: 0.3s;
        }

        body {
            background-color: var(--soft-bg);
            font-family: 'Cairo', 'Segoe UI', sans-serif;
            color: #333;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-blue) 0%, #1a4a7e 100%);
            color: white;
            padding: 40px;
            border-radius: 24px;
            margin-bottom: 30px;
            box-shadow: 0 15px 35px rgba(13, 42, 74, 0.2);
            position: relative;
            overflow: hidden;
        }

        .hero-section::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }

        /* Dashboard Card & Table */
        .dashboard-card {
            border: none;
            border-radius: 20px;
            background: #fff;
            box-shadow: var(--card-shadow);
            transition: transform var(--transition-speed);
        }

        .table-container {
            background: #fff;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.03);
        }

        .table thead th {
            background: #fcfdfe;
            color: var(--primary-blue);
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            padding: 20px 15px;
            border-bottom: 2px solid #f1f4f8;
        }

        .table tbody td {
            padding: 18px 15px;
            vertical-align: middle;
            border-bottom: 1px solid #f8f9fb;
        }

        .table-hover tbody tr:hover {
            background-color: #fbfcfe !important;
        }

        /* Employee Image Styles */
        .employee-thumbnail {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        /* Badge Styling */
        .badge-status {
            padding: 8px 14px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.75rem;
            background: rgba(0, 123, 255, 0.1);
            color: var(--accent-blue);
        }

        /* Action Buttons */
        .btn-action {
            width: 38px;
            height: 38px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            transition: all 0.2s;
            border: none;
        }

        .btn-view { background: #eef2ff; color: #4361ee; }
        .btn-edit { background: #fff4e5; color: #ff9f43; }
        .btn-delete { background: #fff0f0; color: #ea5455; }
        .btn-status { background: #e8f9fd; color: #00cfe8; }

        .btn-action:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 10px rgba(0,0,0,0.1);
        }

        /* Form Controls */
        .form-control, .form-select {
            border: 1px solid #e1e9f1;
            padding: 12px 18px;
            border-radius: 12px;
            background-color: #fdfdfe;
        }

        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.1);
            border-color: var(--accent-blue);
        }

        /* View Modal Profile Card */
        .profile-header {
            background: #fcfdfe;
            border-radius: 15px;
            padding: 20px;
            border: 1px solid #f1f4f8;
        }

        .view-label { font-size: 0.75rem; color: #8898aa; text-transform: uppercase; font-weight: 700; margin-bottom: 4px; }
        .view-value { font-size: 0.95rem; color: #32325d; font-weight: 600; margin-bottom: 15px; }

    </style>

    <?php if(session('status')): ?>
            <div class="alert alert-success border-0 shadow-sm mb-4" style="border-right: 5px solid #1cc88a !important;">
                <i class="fas fa-check-circle me-2"></i> <?php echo e(session('status')); ?>

            </div>
        <?php endif; ?>

    <div class="container-fluid py-4">
        <div class="hero-section d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold mb-1"><i class="fas fa-users-cog me-2"></i> <?php echo e(__('messages.hr_title')); ?></h2>
                <p class="opacity-75 mb-0"><?php echo e(__('messages.hr_subtitle')); ?></p>
            </div>
            <?php if(session('role_name') === 'manager' || session('role_name') === 'employee'): ?>
                <button type="button" class="btn btn-white btn-lg fw-bold shadow-sm" style="border-radius: 14px; background: white; color: var(--primary-blue);" onclick="openEmployeeModal()">
                    <i class="fas fa-plus me-2"></i> <?php echo e(__('messages.add_employee')); ?>

                </button>
            <?php endif; ?>
        </div>

        <div class="dashboard-card p-4 mb-4">
            <div class="row g-3 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0 text-muted" style="border-radius: 12px 0 0 12px;"><i class="fas fa-search"></i></span>
                        <input id="search-input" type="text" class="form-control border-start-0" style="border-radius: 0 12px 12px 0;" placeholder="<?php echo e(__('messages.search_placeholder')); ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <select id="filter-department" class="form-select">
                        <option value=""><?php echo e(__('messages.all_departments')); ?></option>
                        <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($dept->id); ?>"><?php echo e($dept->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button id="btn-reset" class="btn btn-outline-light text-dark border w-100 fw-bold" style="border-radius: 12px;"><?php echo e(__('messages.reset')); ?></button>
                </div>
                <div class="col-md-2 text-center">
                    <div class="p-2 border-start">
                        <small class="text-muted d-block"><?php echo e(__('messages.results')); ?></small>
                        <span class="fw-bold text-primary fs-5" id="employee-count">0</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-container">
            <table class="table table-hover mb-0" id="employees-table">
                <thead>
                    <tr>
                        <th width="80px"><?php echo e(__('messages.photo')); ?></th>
                        <th><?php echo e(__('messages.employee')); ?></th>
                        <th><?php echo e(__('messages.contact_info')); ?></th>
                        <th><?php echo e(__('messages.department_label')); ?></th>
                        <th><?php echo e(__('messages.status_label')); ?></th>
                        <th class="text-center" width="300px"><?php echo e(__('messages.actions')); ?></th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="viewEmployeeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 25px;">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 pt-0" id="view-employee-content">
                    <div class="profile-header text-center mb-4">
                        <div class="position-relative d-inline-block">
                            <img id="v-image" src="" class="rounded-circle shadow" style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #fff;">
                        </div>
                        <h4 id="v-full-name" class="mt-3 fw-bold color-primary-blue mb-1"></h4>
                        <span id="v-status" class="badge badge-status"></span>
                    </div>
                    <div class="row px-3">
                        <div class="col-md-4">
                            <div class="view-label">Father's Name</div>
                            <div id="v-father" class="view-value"></div>
                        </div>
                        <div class="col-md-4">
                            <div class="view-label">Mother's Name</div>
                            <div id="v-mother" class="view-value"></div>
                        </div>
                        <div class="col-md-4">
                            <div class="view-label"><?php echo e(__('messages.gender')); ?></div>
                            <div id="v-gender" class="view-value"></div>
                        </div>
                        <div class="col-md-6">
                            <div class="view-label"><?php echo e(__('messages.email')); ?></div>
                            <div id="v-email" class="view-value"></div>
                        </div>
                        <div class="col-md-6">
                            <div class="view-label"><?php echo e(__('messages.phone')); ?></div>
                            <div id="v-phone" class="view-value"></div>
                        </div>
                        <div class="col-md-4">
                            <div class="view-label"><?php echo e(__('messages.department_label')); ?></div>
                            <div id="v-dept" class="view-value"></div>
                        </div>
                        <div class="col-md-4">
                            <div class="view-label"><?php echo e(__('messages.hire_date')); ?></div>
                            <div id="v-hire" class="view-value"></div>
                        </div>
                        <div class="col-md-4">
                            <div class="view-label"><?php echo e(__('messages.salary')); ?></div>
                            <div id="v-salary" class="view-value text-success"></div>
                        </div>
                        <div class="col-md-12">
                            <div class="view-label"><?php echo e(__('messages.address')); ?></div>
                            <div id="v-address" class="view-value"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="employeeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 25px;">
                <form id="employee-form" enctype="multipart/form-data">
                    <div class="modal-header border-0 p-4 pb-0">
                        <h4 class="fw-bold mb-0" id="modal-title"></h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div id="employee-photo-preview-wrapper" class="mb-4 d-none text-center">
                            <img id="employee-photo-preview" src="" class="rounded shadow-sm" style="max-height: 120px; border: 3px solid #f8f9fb;">
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted"><?php echo e(__('messages.first_name')); ?></label>
                                <input name="first_name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted"><?php echo e(__('messages.last_name')); ?></label>
                                <input name="last_name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Father's Name</label>
                                <input name="father_name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Mother's Name</label>
                                <input name="mother_name" class="form-control" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label small fw-bold text-muted"><?php echo e(__('messages.email')); ?></label>
                                <input name="email" type="email" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted"><?php echo e(__('messages.password')); ?></label>
                                <input name="password" type="password" class="form-control" id="employee-password">
                                <small class="text-muted" id="password-help"></small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted"><?php echo e(__('messages.confirm_password')); ?></label>
                                <input name="password_confirmation" type="password" class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted"><?php echo e(__('messages.phone')); ?></label>
                                <input name="phone" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted"><?php echo e(__('messages.national_id')); ?></label>
                                <input name="national_id" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted"><?php echo e(__('messages.birth_date')); ?></label>
                                <input name="birth_date" type="date" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted"><?php echo e(__('messages.gender')); ?></label>
                                <select name="gender" class="form-select" required>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted"><?php echo e(__('messages.department_label')); ?></label>
                                <select name="department_id" class="form-select" >
                                    <option value=""><?php echo e(__('messages.select_department')); ?></option>
                                    <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($dept->id); ?>"><?php echo e($dept->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted"><?php echo e(__('messages.role_label')); ?></label>
                                <select name="role_id" class="form-select" required>
                                    <option value=""><?php echo e(__('messages.select_role')); ?></option>
                                    <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($role->id); ?>"><?php echo e($role->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-6" id="status-field-wrapper">
                                <label class="form-label small fw-bold text-muted"><?php echo e(__('messages.status_field')); ?></label>
                                <select name="status" class="form-select">
                                    <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($status['key']); ?>"><?php echo e($status['label']); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted"><?php echo e(__('messages.hire_date')); ?></label>
                                <input name="hire_date" type="date" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted"><?php echo e(__('messages.salary')); ?></label>
                                <input name="salary" type="number" min="0" class="form-control" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label small fw-bold text-muted"><?php echo e(__('messages.image')); ?></label>
                                <input name="image" type="file" class="form-control" accept="image/*">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label small fw-bold text-muted"><?php echo e(__('messages.address')); ?></label>
                                <textarea name="address" class="form-control" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4">
                        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal" style="border-radius: 12px;"><?php echo e(__('messages.cancel')); ?></button>
                        <button type="submit" class="btn btn-primary px-5" id="submit-button" style="border-radius: 12px; background: var(--accent-blue);"><?php echo e(__('messages.save_data')); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="statusModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold"><?php echo e(__('messages.change_status')); ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="status-form">
                        <input type="hidden" id="status-employee-id">
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted"><?php echo e(__('messages.status_label')); ?></label>
                            <select id="new-status-code" class="form-select" required>
                                <option value=""><?php echo e(__('messages.select_status')); ?></option>
                                <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($status['key']); ?>"><?php echo e($status['label']); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" style="border-radius: 12px;"><?php echo e(__('messages.update_data')); ?></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        const searchUrl = "<?php echo e(route('hr.search')); ?>";
        const apiBaseUrl = "<?php echo e(url('/api/hr/employees')); ?>";
        const translations = {
            view: <?php echo json_encode(__('messages.view_button'), 15, 512) ?>,
            edit: <?php echo json_encode(__('messages.edit_button'), 15, 512) ?>,
            delete: <?php echo json_encode(__('messages.delete_button'), 15, 512) ?>,
            noRecords: <?php echo json_encode(__('messages.no_records'), 15, 512) ?>,
            loadingError: <?php echo json_encode(__('messages.loading_error'), 15, 512) ?>,
            failedSaveData: <?php echo json_encode(__('messages.failed_save_data'), 15, 512) ?>,
            addNewEmployee: <?php echo json_encode(__('messages.add_new_employee'), 15, 512) ?>,
            editEmployeeLabel: <?php echo json_encode(__('messages.edit_employee'), 15, 512) ?>,
            saveData: <?php echo json_encode(__('messages.save_data'), 15, 512) ?>,
            updateData: <?php echo json_encode(__('messages.update_data'), 15, 512) ?>,
            confirmDelete: <?php echo json_encode(__('messages.confirm_delete_employee'), 15, 512) ?>,
            changeStatus: <?php echo json_encode(__('messages.change_status'), 15, 512) ?>,
            leaveEmpty: "اتركه فارغاً إذا كنت لا تريد تغيير كلمة المرور"
        };

        const employeeModalInstance = new bootstrap.Modal(document.getElementById('employeeModal'));
        const statusModalInstance = new bootstrap.Modal(document.getElementById('statusModal'));
        const viewModalInstance = new bootstrap.Modal(document.getElementById('viewEmployeeModal'));
        let activeEmployeeId = null;

        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        function formatEmployeeRow(employee) {
            return `
                <tr>
                    <td>${employee.image_url ? `<img src="${employee.image_url}" class="employee-thumbnail">` : '<div class="employee-thumbnail d-flex align-items-center justify-content-center bg-light text-muted"><i class="fas fa-user"></i></div>'}</td>
                    <td>
                        <div class="fw-bold color-primary-blue">${employee.name}</div>
                        <div class="text-muted small">${employee.email}</div>
                    </td>
                    <td>
                        <div class="small fw-bold"><i class="fas fa-phone-alt me-1 text-muted"></i> ${employee.phone || '-'}</div>
                        <div class="text-muted small"><i class="fas fa-id-card me-1 text-muted"></i> ${employee.national_id || '-'}</div>
                    </td>
                    <td><span class="text-muted fw-bold small">${employee.department || '-'}</span></td>
                    <td><span class="badge-status">${employee.status || '-'}</span></td>
                    <td class="text-center">
                        <button class="btn-action btn-view me-1" title="${translations.view}" onclick="viewEmployee(${employee.id})"><i class="fas fa-eye"></i></button>
                        <button class="btn-action btn-edit me-1" title="${translations.edit}" onclick="editEmployee(${employee.id})"><i class="fas fa-pen"></i></button>
                        <?php if(session('role_name') === 'manager'): ?>
                        <button class="btn-action btn-delete me-1" title="${translations.delete}" onclick="deleteEmployee(${employee.id})"><i class="fas fa-trash"></i></button>
                        <button class="btn-action btn-status" title="${translations.changeStatus}" onclick="changeEmployeeStatus(${employee.id})"><i class="fas fa-sync-alt"></i></button>
                        <?php endif; ?>
                    </td>
                </tr>`;
        }

        function loadEmployees() {
            $.ajax({
                url: searchUrl,
                method: 'GET',
                data: { search: $('#search-input').val(), department: $('#filter-department').val() },
                success(response) {
                    const data = response.data || response;
                    const rows = data.map(formatEmployeeRow).join('');
                    $('#employees-table tbody').html(rows || `<tr><td colspan="6" class="text-center py-5 text-muted"><i class="fas fa-info-circle me-1"></i> ${translations.noRecords}</td></tr>`);
                    $('#employee-count').text(data.length);
                }
            });
        }

        function viewEmployee(id) {
            $.getJSON(`${apiBaseUrl}/${id}`, function(response) {
                const emp = response.employee;
                $('#v-image').attr('src', emp.image_url || 'https://via.placeholder.com/120');
                $('#v-full-name').text(emp.first_name + ' ' + emp.last_name);
                $('#v-status').text(emp.status_name || emp.status || '-');
                $('#v-father').text(emp.father_name || '-');
                $('#v-mother').text(emp.mother_name || '-');
                $('#v-gender').text(emp.gender_label || emp.gender || '-');
                $('#v-email').text(emp.email || '-');
                $('#v-phone').text(emp.phone || '-');
                $('#v-dept').text(emp.department_name || '-');
                $('#v-hire').text(emp.hire_date || '-');
                $('#v-salary').text('$' + (emp.salary || '0'));
                $('#v-address').text(emp.address || '-');
                viewModalInstance.show();
            });
        }

        function openEmployeeModal(employee = null) {
            activeEmployeeId = null;
            $('#employee-form')[0].reset();
            $('#employee-photo-preview-wrapper').addClass('d-none');
            
            if (employee) {
                activeEmployeeId = employee.id;
                $('#modal-title').text(translations.editEmployeeLabel);
                $('#submit-button').text(translations.updateData);
                $('#status-field-wrapper').hide();
                $('[name="image"]').prop('required', false);
                
                // التحكم في حقل كلمة المرور عند التعديل
                $('#employee-password').prop('required', false);
                $('#password-help').text(translations.leaveEmpty);

                // Fill data
                Object.keys(employee).forEach(key => {
                    const el = $(`#employee-form [name="${key}"]`);
                    if(el.length) el.val(employee[key]);
                });

                if (employee.image_url) {
                    $('#employee-photo-preview').attr('src', employee.image_url);
                    $('#employee-photo-preview-wrapper').removeClass('d-none');
                }
            } else {
                activeEmployeeId = null;
                $('#modal-title').text(translations.addNewEmployee);
                $('#submit-button').text(translations.saveData);
                $('#status-field-wrapper').show();
                $('[name="image"]').prop('required', true);
                
                // التحكم في حقل كلمة المرور عند الإضافة
                $('#employee-password').prop('required', true);
                $('#password-help').text("");
            }
            employeeModalInstance.show();
        }

        function editEmployee(id) {
            $.getJSON(`${apiBaseUrl}/${id}`, response => openEmployeeModal(response.employee));
        }

        function deleteEmployee(id) {
            if (confirm(translations.confirmDelete)) {
                $.ajax({ url: `${apiBaseUrl}/${id}`, method: 'DELETE', success: loadEmployees });
            }
        }

        function changeEmployeeStatus(id) {
            $('#status-employee-id').val(id);
            $('#new-status-code').val('');
            statusModalInstance.show();
        }

        $('#employee-form').on('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const url = activeEmployeeId ? `${apiBaseUrl}/${activeEmployeeId}` : "<?php echo e(route('hr.store')); ?>";
            
            // Laravel يحتاج _method PUT للتعامل مع FormData في التعديل
            if (activeEmployeeId) formData.append('_method', 'PUT');

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: () => { 
                    employeeModalInstance.hide(); 
                    loadEmployees(); 
                },
                error: (xhr) => {
                    let msg = xhr.responseJSON?.message || translations.failedSaveData;
                    if (xhr.responseJSON?.errors) {
                        msg = Object.values(xhr.responseJSON.errors).flat().join('\n');
                    }
                    alert(msg);
                }
            });
        });

        $('#status-form').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: `${apiBaseUrl}/${$('#status-employee-id').val()}/status`,
                method: 'POST',
                data: { status: $('#new-status-code').val() },
                success: () => { statusModalInstance.hide(); loadEmployees(); }
            });
        });

        $(document).ready(() => {
            loadEmployees();
            $('#search-input, #filter-department').on('input change', loadEmployees);
            $('#btn-reset').on('click', () => { $('#search-input').val(''); $('#filter-department').val(''); loadEmployees(); });
        });
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Firas\Desktop\AIU\AIU-WP2-PROJECT-hr-product-store\resources\views/hr/index.blade.php ENDPATH**/ ?>