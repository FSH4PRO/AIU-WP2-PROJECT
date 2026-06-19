<?php $__env->startSection('title', __('messages.customers_title')); ?>

<?php $__env->startSection('content'); ?>
    <style>
        :root {
            --primary-blue: #003366;
            --accent-blue: #4e73df;
            --light-bg: #f4f7f6;
        }

        .hero-section {
            background: linear-gradient(135deg, #7c3aed 0%, #4e73df 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .dashboard-card {
            border: none;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .06);
            margin-bottom: 20px;
        }

        .table thead th {
            border: none;
            color: var(--primary-blue);
            font-weight: 700;
            padding: 15px;
            background: #f8f9fc;
        }

        .table tbody td {
            padding: 14px 15px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f1f1;
        }

        .customer-avatar {
            width: 44px;
            height: 44px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #e3e6f0;
        }

        .customer-avatar-placeholder {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, #7c3aed, #4e73df);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: .9rem;
        }

        .badge-vip {
            background: #7c3aed;
            color: #fff;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: .75rem;
        }

        .badge-regular {
            background: #e2e8f0;
            color: #475569;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: .75rem;
        }

        .badge-active {
            background: #d1fae5;
            color: #065f46;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: .75rem;
        }

        .badge-inactive {
            background: #fee2e2;
            color: #991b1b;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: .75rem;
        }

        .badge-pending {
            background: #fef3c7;
            color: #92400e;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: .75rem;
        }

        .btn-brand {
            background: var(--accent-blue);
            color: #fff;
            border-radius: 8px;
            transition: .3s;
        }

        .btn-brand:hover {
            background: var(--primary-blue);
            color: #fff;
            transform: translateY(-2px);
        }

        #loadingSpinner {
            display: none;
        }
    </style>

    
    <div class="hero-section">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h3 class="mb-1"><i class="fas fa-user-friends me-2"></i><?php echo e(__('messages.customers_title')); ?></h3>
                <p class="mb-0 opacity-75"><?php echo e(__('messages.customers_subtitle')); ?></p>
            </div>
            <?php if(session('role_name') === 'manager' || session('role_name') === 'employee'): ?>
                <a href="<?php echo e(route('customers.create')); ?>" class="btn btn-light fw-semibold">
                    <i class="fas fa-plus me-1"></i> <?php echo e(__('messages.add_customer')); ?>

                </a>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="dashboard-card p-4 mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label fw-semibold small text-muted"><?php echo e(__('messages.search')); ?></label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" id="searchInput" class="form-control border-start-0"
                        placeholder="<?php echo e(__('messages.search_customers')); ?>">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small text-muted"><?php echo e(__('messages.customer_type')); ?></label>
                <select id="typeFilter" class="form-select">
                    <option value=""><?php echo e(__('messages.all_types')); ?></option>
                    <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($t->id); ?>"><?php echo e($t->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small text-muted"><?php echo e(__('messages.customer_status')); ?></label>
                <select id="statusFilter" class="form-select">
                    <option value=""><?php echo e(__('messages.all_statuses')); ?></option>
                    <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s->id); ?>"><?php echo e($s->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-1 d-flex gap-2">
                <button id="searchBtn" class="btn btn-brand w-100"><i class="fas fa-search"></i></button>
                <button id="clearBtn" class="btn btn-outline-secondary w-100"><i class="fas fa-times"></i></button>
            </div>
        </div>
    </div>

    
    <div class="dashboard-card">
        <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold"><i class="fas fa-table me-2 text-muted"></i><?php echo e(__('messages.customer_list')); ?></h6>
            <span id="resultCount" class="badge bg-primary rounded-pill">0</span>
        </div>

        <div id="loadingSpinner" class="text-center py-5">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-2 text-muted small">Loading…</p>
        </div>

        <div class="table-responsive" id="tableWrapper">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th><?php echo e(__('messages.photo')); ?></th>
                        <th><?php echo e(__('messages.employee')); ?></th>
                        <th><?php echo e(__('messages.contact_info')); ?></th>
                        <th><?php echo e(__('messages.customer_type')); ?></th>
                        <th><?php echo e(__('messages.customer_status')); ?></th>
                        <th><?php echo e(__('messages.actions')); ?></th>
                    </tr>
                </thead>
                <tbody id="customerTableBody">
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fas fa-search fa-2x mb-3 d-block opacity-25"></i>
                            <?php echo e(__('messages.search_customers')); ?>

                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    
    <div class="modal fade" id="customerModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 rounded-4">
                <div class="modal-header"
                    style="background:linear-gradient(135deg,#7c3aed,#4e73df);color:#fff;border-radius:16px 16px 0 0;">
                    <h5 class="modal-title"><i class="fas fa-user me-2"></i><span id="modalCustomerName"></span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4" id="modalBody">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    

    <div class="modal fade" id="statusModal" tabindex="-1">
        <div class="modal-dialog modal-sm">
            <div class="modal-content border-0 rounded-4">
                <div class="modal-header bg-warning">
                    <h6 class="modal-title fw-bold"><?php echo e(__('messages.change_status')); ?></h6>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-3">
                    <input type="hidden" id="statusCustomerId">
                    <select id="newStatusSelect" class="form-select mb-3">
                        <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($s->id); ?>"><?php echo e($s->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <button id="confirmStatusBtn"
                        class="btn btn-warning w-100 fw-semibold"><?php echo e(__('messages.save')); ?></button>
                </div>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        const SEARCH_URL = "<?php echo e(route('customers.search')); ?>";
        const SHOW_URL = "<?php echo e(url('/api/customers')); ?>/";
        const STATUS_URL = "<?php echo e(url('/api/customers')); ?>/";
        const DELETE_URL = "<?php echo e(url('/api/customers')); ?>/";
        const EDIT_URL = "<?php echo e(url('/customers')); ?>/";
        const IS_MANAGER = <?php echo e(session('role_name') === 'manager' ? 'true' : 'false'); ?>;
        const CSRF = "<?php echo e(csrf_token()); ?>";

        /* ─── Search ─── */
        function doSearch() {
            const params = new URLSearchParams({
                search: $('#searchInput').val(),
                type: $('#typeFilter').val(),
                status: $('#statusFilter').val(),
            });
            $('#loadingSpinner').show();
            $('#tableWrapper').hide();

            $.get(SEARCH_URL + '?' + params, function(res) {
                renderTable(res.data);
            }).always(() => {
                $('#loadingSpinner').hide();
                $('#tableWrapper').show();
            });
        }

        function renderTable(data) {
            $('#resultCount').text(data.length);
            if (!data.length) {
                $('#customerTableBody').html(`
            <tr><td colspan="7" class="text-center py-5 text-muted">
                <i class="fas fa-inbox fa-2x mb-2 d-block opacity-25"></i>
                <?php echo e(__('messages.no_customers_found')); ?>

            </td></tr>`);
                return;
            }
            const rows = data.map((c, i) => {
                const avatar = c.image_url ?
                    `<img src="${c.image_url}" class="customer-avatar" alt="">` :
                    `<div class="customer-avatar-placeholder">${c.name.charAt(0).toUpperCase()}</div>`;

                const typeBadge = c.type === 'VIP' ?
                    `<span class="badge-vip"><i class="fas fa-crown me-1"></i>${c.type}</span>` :
                    `<span class="badge-regular">${c.type}</span>`;

                const statusLower = (c.status || '').toLowerCase();
                const statusBadge = `<span class="badge-${statusLower}">${c.status}</span>`;

                const managerBtns = IS_MANAGER ? `
            <button class="btn btn-sm btn-outline-warning px-2 btn-change-status"
                data-id="${c.id}" title="<?php echo e(__('messages.change_status')); ?>">
                <i class="fas fa-toggle-on"></i>
            </button>
            <button class="btn btn-sm btn-outline-danger px-2 btn-delete"
                data-id="${c.id}" data-name="${c.name}" title="<?php echo e(__('messages.delete')); ?>">
                <i class="fas fa-trash"></i>
            </button>` : '';

                return `<tr>
            <td>${i+1}</td>
            <td>${avatar}</td>
            <td><strong>${c.name}</strong></td>
            <td><small class="text-muted">${c.email || '—'}<br>${c.phone || '—'}</small></td>
            <td>${typeBadge}</td>
            <td>${statusBadge}</td>
            <td>
                <div class="d-flex gap-1 flex-wrap">
                    <button class="btn btn-sm btn-outline-primary px-2 btn-view"
                        data-id="${c.id}" data-name="${c.name}" title="<?php echo e(__('messages.view_button')); ?>">
                        <i class="fas fa-eye"></i>
                    </button>
                    <a href="${EDIT_URL}${c.id}/edit"
                        class="btn btn-sm btn-outline-secondary px-2" title="<?php echo e(__('messages.edit_button')); ?>">
                        <i class="fas fa-edit"></i>
                    </a>
                    ${managerBtns}
                </div>
            </td>
        </tr>`;
            });
            $('#customerTableBody').html(rows.join(''));
        }

        /* ─── View detail modal ─── */
        $(document).on('click', '.btn-view', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            $('#modalCustomerName').text(name);
            $('#modalBody').html(
                '<div class="text-center py-4"><div class="spinner-border text-primary"></div></div>');
            $('#customerModal').modal('show');

            $.get(SHOW_URL + id, function(res) {
                const c = res.customer;
                const avatar = c.image_url ?
                    `<img src="${c.image_url}" class="rounded-circle mb-3" style="width:80px;height:80px;object-fit:cover;">` :
                    `<div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width:80px;height:80px;font-size:2rem;">${c.first_name.charAt(0)}</div>`;

                const officers = c.officers.length ?
                    c.officers.map(o => `<span class="badge bg-secondary me-1">${o.name}</span>`).join('') :
                    '<span class="text-muted">—</span>';

                const offers = c.offers.length ?
                    c.offers.map(o =>
                        `<span class="badge bg-purple me-1" style="background:#7c3aed;">${o.name}</span>`)
                    .join('') :
                    '<span class="text-muted">—</span>';

                $('#modalBody').html(`
            <div class="text-center mb-4">${avatar}
                <h5 class="mb-0">${c.first_name} ${c.last_name}</h5>
                <small class="text-muted">${c.type || ''}</small>
            </div>
            <div class="row g-3">
                <div class="col-md-6"><div class="dashboard-card p-3">
                    <h6 class="fw-bold text-muted small text-uppercase mb-2"><?php echo e(__('messages.contact_info')); ?></h6>
                    <p class="mb-1"><i class="fas fa-envelope me-2 text-primary"></i>${c.email || '—'}</p>
                    <p class="mb-1"><i class="fas fa-phone me-2 text-primary"></i>${c.phone || '—'}</p>
                    <p class="mb-0"><i class="fas fa-map-marker-alt me-2 text-primary"></i>${c.address || '—'}</p>
                </div></div>
                <div class="col-md-6"><div class="dashboard-card p-3">
                    <h6 class="fw-bold text-muted small text-uppercase mb-2"><?php echo e(__('messages.employee_data')); ?></h6>
                    <p class="mb-1"><i class="fas fa-id-card me-2 text-primary"></i>${c.national_id}</p>
                    <p class="mb-1"><i class="fas fa-birthday-cake me-2 text-primary"></i>${c.birth_date || '—'}</p>
                    <p class="mb-0"><i class="fas fa-venus-mars me-2 text-primary"></i>${c.gender || '—'}</p>
                </div></div>
                <div class="col-12"><div class="dashboard-card p-3">
                    <h6 class="fw-bold text-muted small text-uppercase mb-2"><?php echo e(__('messages.marketing_officers')); ?></h6>
                    <div>${officers}</div>
                </div></div>
                <div class="col-12"><div class="dashboard-card p-3">
                    <h6 class="fw-bold text-muted small text-uppercase mb-2"><?php echo e(__('messages.gifts_title')); ?></h6>
                    <div>${offers}</div>
                </div></div>
            </div>`);
            });
        });

        /* ─── Status change (manager) ─── */
        $(document).on('click', '.btn-change-status', function() {
            $('#statusCustomerId').val($(this).data('id'));
            $('#statusModal').modal('show');
        });

        $('#confirmStatusBtn').on('click', function() {
            const id = $('#statusCustomerId').val();
            const sid = $('#newStatusSelect').val();
            $.ajax({
                url: STATUS_URL + id + '/status',
                type: 'PATCH',
                data: {
                    customer_status_id: sid,
                    _token: CSRF
                },
                success: function() {
                    $('#statusModal').modal('hide');
                    doSearch();
                }
            });
        });

        /* ─── Delete (manager) ─── */
        $(document).on('click', '.btn-delete', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            if (!confirm(`<?php echo e(__('messages.confirm_delete_customer')); ?>\n${name}`)) return;
            $.ajax({
                url: DELETE_URL + id,
                type: 'DELETE',
                data: {
                    _token: CSRF
                },
                success: function() {
                    doSearch();
                },
                error: function(xhr) {
                    alert(xhr.responseJSON?.message || 'Error');
                }
            });
        });

        /* ─── Wiring ─── */
        $('#searchBtn').on('click', doSearch);
        $('#clearBtn').on('click', function() {
            $('#searchInput').val('');
            $('#typeFilter, #statusFilter').val('');
            doSearch();
        });
        $('#searchInput').on('keyup', function(e) {
            if (e.key === 'Enter') doSearch();
        });

        // Auto-load on page open
        $(document).ready(doSearch);
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Firas\Desktop\AIU\AIU-WP2-PROJECT-hr-product-store\resources\views/customers/index.blade.php ENDPATH**/ ?>