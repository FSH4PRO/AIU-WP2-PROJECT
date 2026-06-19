<?php $__env->startSection('title', __('messages.warehouses_title')); ?>

<?php $__env->startSection('content'); ?>
<style>
    :root { --wh-blue:#0f766e; --wh-accent:#14b8a6; }
    .hero-section { background:linear-gradient(135deg,#0f766e 0%,#0369a1 100%); color:#fff; padding:30px; border-radius:15px; margin-bottom:30px; }
    .dashboard-card { border:none; border-radius:15px; background:#fff; box-shadow:0 4px 12px rgba(0,0,0,.06); margin-bottom:20px; }
    .table thead th { border:none; color:#003366; font-weight:700; padding:15px; background:#f8f9fc; }
    .table tbody td { padding:14px 15px; vertical-align:middle; border-bottom:1px solid #f1f1f1; }
    .badge-store  { background:#d1fae5; color:#065f46; padding:3px 10px; border-radius:20px; font-size:.75rem; }
    .badge-city   { background:#e0f2fe; color:#0369a1; padding:3px 10px; border-radius:20px; font-size:.75rem; }
    .btn-brand    { background:var(--wh-blue); color:#fff; border-radius:8px; transition:.3s; }
    .btn-brand:hover { background:#0c4a6e; color:#fff; transform:translateY(-2px); }
    #loadingSpinner { display:none; }
</style>

<div class="hero-section">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h3 class="mb-1"><i class="fas fa-warehouse me-2"></i><?php echo e(__('messages.warehouses_title')); ?></h3>
            <p class="mb-0 opacity-75"><?php echo e(__('messages.warehouses_subtitle')); ?></p>
        </div>
        <?php if(session('role_name') === 'employee' || session('role_name') === 'manager'): ?>
        <a href="<?php echo e(route('warehouses.create')); ?>" class="btn btn-light fw-semibold">
            <i class="fas fa-plus me-1"></i> <?php echo e(__('messages.add_warehouse')); ?>

        </a>
        <?php endif; ?>
    </div>
</div>


<div class="dashboard-card p-4 mb-4">
    <div class="row g-3 align-items-end">
        <div class="col-md-6">
            <label class="form-label fw-semibold small text-muted"><?php echo e(__('messages.search')); ?></label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                <input type="text" id="searchInput" class="form-control border-start-0"
                       placeholder="<?php echo e(__('messages.search_warehouses')); ?>">
            </div>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold small text-muted"><?php echo e(__('messages.city')); ?></label>
            <select id="cityFilter" class="form-select">
                <option value=""><?php echo e(__('messages.all_cities')); ?></option>
                <?php $__currentLoopData = $cities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($c); ?>"><?php echo e($c); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button id="searchBtn" class="btn btn-brand w-100"><i class="fas fa-search"></i></button>
            <button id="clearBtn" class="btn btn-outline-secondary w-100"><i class="fas fa-times"></i></button>
        </div>
    </div>
</div>


<div class="dashboard-card">
    <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="fas fa-table me-2 text-muted"></i><?php echo e(__('messages.warehouses_list')); ?></h6>
        <span id="resultCount" class="badge bg-teal rounded-pill" style="background:#0f766e!important;">0</span>
    </div>

    <div id="loadingSpinner" class="text-center py-5">
        <div class="spinner-border" style="color:#0f766e;" role="status"></div>
        <p class="mt-2 text-muted small"><?php echo e(__('messages.loading')); ?>…</p>
    </div>

    <div class="table-responsive" id="tableWrapper">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th><?php echo e(__('messages.warehouse_name')); ?></th>
                    <th><?php echo e(__('messages.city')); ?></th>
                    <th><?php echo e(__('messages.phone')); ?></th>
                    <th><?php echo e(__('messages.manager')); ?></th>
                    <th><?php echo e(__('messages.stores')); ?></th>
                    <th><?php echo e(__('messages.brochure')); ?></th>
                    <th><?php echo e(__('messages.actions')); ?></th>
                </tr>
            </thead>
            <tbody id="warehouseTableBody">
                <tr><td colspan="8" class="text-center py-5 text-muted">
                    <i class="fas fa-warehouse fa-2x mb-3 d-block opacity-25"></i>
                    <?php echo e(__('messages.search_warehouses')); ?>

                </td></tr>
            </tbody>
        </table>
    </div>
</div>


<div class="modal fade" id="whModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header rounded-top-4" style="background:linear-gradient(135deg,#0f766e,#0369a1);color:#fff;">
                <h5 class="modal-title"><i class="fas fa-warehouse me-2"></i><span id="modalWhName"></span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" id="modalBody">
                <div class="text-center py-4"><div class="spinner-border" style="color:#0f766e;"></div></div>
            </div>
            <div class="modal-footer">
                <a id="modalEditBtn" href="#" class="btn btn-outline-secondary">
                    <i class="fas fa-edit me-1"></i><?php echo e(__('messages.edit')); ?>

                </a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo e(__('messages.back')); ?></button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
const SEARCH_URL = "<?php echo e(route('warehouses.search')); ?>";
const SHOW_URL   = "<?php echo e(url('/api/warehouses')); ?>/";
const DELETE_URL = "<?php echo e(url('/api/warehouses')); ?>/";
const EDIT_URL   = "<?php echo e(url('/warehouses')); ?>/";
const IS_MANAGER = <?php echo e(session('role_name') === 'manager' ? 'true' : 'false'); ?>;
const CSRF       = "<?php echo e(csrf_token()); ?>";

function doSearch() {
    const params = new URLSearchParams({
        search: $('#searchInput').val(),
        city:   $('#cityFilter').val(),
    });
    $('#loadingSpinner').show(); $('#tableWrapper').hide();

    $.get(SEARCH_URL + '?' + params, function(res) {
        renderTable(res.data);
    }).always(() => { $('#loadingSpinner').hide(); $('#tableWrapper').show(); });
}

function renderTable(data) {
    $('#resultCount').text(data.length);
    if (!data.length) {
        $('#warehouseTableBody').html(`<tr><td colspan="8" class="text-center py-5 text-muted">
            <i class="fas fa-inbox fa-2x mb-2 d-block opacity-25"></i>
            <?php echo e(__('messages.no_warehouses_found')); ?></td></tr>`);
        return;
    }
    const rows = data.map((w, i) => {
        const brochureBtn = w.has_brochure
            ? `<a href="<?php echo e(url('/warehouses')); ?>/${w.id}/brochure" class="btn btn-sm btn-outline-success px-2" title="<?php echo e(__('messages.download')); ?>"><i class="fas fa-file-download"></i></a>`
            : `<span class="text-muted small">—</span>`;

        const deleteBtns = IS_MANAGER ? `
            <button class="btn btn-sm btn-outline-danger px-2 btn-delete"
                data-id="${w.id}" data-name="${w.name}" title="<?php echo e(__('messages.delete')); ?>">
                <i class="fas fa-trash"></i>
            </button>` : '';

        return `<tr>
            <td>${i+1}</td>
            <td><strong>${w.name}</strong></td>
            <td><span class="badge-city">${w.city}</span></td>
            <td><small>${w.phone}</small></td>
            <td>${w.manager}</td>
            <td><span class="badge-store"><i class="fas fa-store me-1"></i>${w.store_count}</span></td>
            <td>${brochureBtn}</td>
            <td>
                <div class="d-flex gap-1">
                    <button class="btn btn-sm btn-outline-primary px-2 btn-view"
                        data-id="${w.id}" data-name="${w.name}"><i class="fas fa-eye"></i></button>
                    <a href="${EDIT_URL}${w.id}/edit" class="btn btn-sm btn-outline-secondary px-2">
                        <i class="fas fa-edit"></i></a>
                    ${deleteBtns}
                </div>
            </td>
        </tr>`;
    });
    $('#warehouseTableBody').html(rows.join(''));
}

// Detail modal
$(document).on('click', '.btn-view', function() {
    const id = $(this).data('id'), name = $(this).data('name');
    $('#modalWhName').text(name);
    $('#modalEditBtn').attr('href', EDIT_URL + id + '/edit');
    $('#modalBody').html('<div class="text-center py-4"><div class="spinner-border" style="color:#0f766e;"></div></div>');
    $('#whModal').modal('show');

    $.get(SHOW_URL + id, function(res) {
        const w = res.warehouse;
        const stores = w.stores.length
            ? w.stores.map(s => `<span class="badge bg-success me-1">${s.name}</span>`).join('')
            : '<span class="text-muted">—</span>';
        const products = w.products.length
            ? w.products.map(p => `<span class="badge bg-secondary me-1">${p.name}</span>`).join('')
            : '<span class="text-muted">—</span>';
        const staff = w.staff.length
            ? w.staff.map(e => `<span class="badge bg-info text-dark me-1">${e.name}</span>`).join('')
            : '<span class="text-muted">—</span>';
        const brochureLink = w.brochure_url
            ? `<a href="${w.brochure_url}" class="btn btn-sm btn-success"><i class="fas fa-download me-1"></i><?php echo e(__('messages.download')); ?></a>`
            : '<span class="text-muted">—</span>';

        $('#modalBody').html(`
            <div class="row g-3">
                <div class="col-md-6"><div class="dashboard-card p-3">
                    <h6 class="fw-bold text-muted small text-uppercase mb-3"><?php echo e(__('messages.warehouse_info')); ?></h6>
                    <p class="mb-2"><i class="fas fa-warehouse me-2" style="color:#0f766e;"></i><strong>${w.name}</strong></p>
                    <p class="mb-2"><i class="fas fa-city me-2" style="color:#0f766e;"></i>${w.city || '—'}</p>
                    <p class="mb-2"><i class="fas fa-map-marker-alt me-2" style="color:#0f766e;"></i>${w.address || '—'}</p>
                    <p class="mb-2"><i class="fas fa-phone me-2" style="color:#0f766e;"></i>${w.phone || '—'}</p>
                    <p class="mb-0"><i class="fas fa-user-tie me-2" style="color:#0f766e;"></i>${w.manager || '—'}</p>
                </div></div>
                <div class="col-md-6"><div class="dashboard-card p-3">
                    <h6 class="fw-bold text-muted small text-uppercase mb-2"><?php echo e(__('messages.brochure')); ?></h6>
                    <div class="mb-3">${brochureLink}</div>
                    <h6 class="fw-bold text-muted small text-uppercase mb-2"><?php echo e(__('messages.staff_members')); ?></h6>
                    <div>${staff}</div>
                </div></div>
                <div class="col-12"><div class="dashboard-card p-3">
                    <h6 class="fw-bold text-muted small text-uppercase mb-2"><?php echo e(__('messages.stores')); ?></h6>
                    <div>${stores}</div>
                </div></div>
                <div class="col-12"><div class="dashboard-card p-3">
                    <h6 class="fw-bold text-muted small text-uppercase mb-2"><?php echo e(__('messages.products')); ?></h6>
                    <div>${products}</div>
                </div></div>
            </div>`);
    });
});

// Delete (manager only)
$(document).on('click', '.btn-delete', function() {
    const id = $(this).data('id'), name = $(this).data('name');
    if (!confirm(`<?php echo e(__('messages.confirm_delete_warehouse')); ?>\n${name}`)) return;
    $.ajax({
        url: DELETE_URL + id, type: 'DELETE', data: { _token: CSRF },
        success: () => doSearch(),
        error: xhr => alert(xhr.responseJSON?.message || 'Error')
    });
});

$('#searchBtn').on('click', doSearch);
$('#clearBtn').on('click', () => { $('#searchInput').val(''); $('#cityFilter').val(''); doSearch(); });
$('#searchInput').on('keyup', e => { if (e.key === 'Enter') doSearch(); });
$(document).ready(doSearch);
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Firas\Desktop\AIU\AIU-WP2-PROJECT-hr-product-store\resources\views/warehouses/index.blade.php ENDPATH**/ ?>