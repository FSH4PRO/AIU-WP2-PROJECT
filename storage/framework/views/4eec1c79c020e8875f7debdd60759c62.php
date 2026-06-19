<?php $__env->startSection('title', __('messages.marketing_title')); ?>

<?php $__env->startSection('content'); ?>
<style>
    .hero-section { background:linear-gradient(135deg,#0f766e 0%,#4e73df 100%); color:#fff; padding:30px; border-radius:15px; margin-bottom:30px; }
    .dashboard-card { border:none; border-radius:15px; background:#fff; box-shadow:0 4px 12px rgba(0,0,0,.06); margin-bottom:20px; }
    .officer-card { border:none; border-radius:15px; background:#fff; box-shadow:0 4px 12px rgba(0,0,0,.06); padding:20px; transition:.3s; }
    .officer-card:hover { transform:translateY(-3px); box-shadow:0 8px 24px rgba(0,0,0,.1); }
    .officer-avatar { width:56px; height:56px; border-radius:50%; background:linear-gradient(135deg,#0f766e,#4e73df); color:#fff; display:flex; align-items:center; justify-content:center; font-size:1.3rem; font-weight:700; }
    .stat-pill { background:#f0fdf4; color:#065f46; border-radius:20px; padding:4px 12px; font-size:.78rem; font-weight:600; }
    .stat-pill-vip { background:#faf5ff; color:#7c3aed; border-radius:20px; padding:4px 12px; font-size:.78rem; font-weight:600; }
    .btn-brand { background:#4e73df; color:#fff; border-radius:8px; transition:.3s; }
    .btn-brand:hover { background:#003366; color:#fff; transform:translateY(-2px); }
</style>


<div class="hero-section">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h3 class="mb-1"><i class="fas fa-bullhorn me-2"></i><?php echo e(__('messages.marketing_title')); ?></h3>
            <p class="mb-0 opacity-75"><?php echo e(__('messages.marketing_subtitle')); ?></p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('marketing.gifts')); ?>" class="btn btn-light fw-semibold">
                <i class="fas fa-gift me-1"></i> <?php echo e(__('messages.gifts_title')); ?>

            </a>
        </div>
    </div>
</div>


<?php if(session('success')): ?>
    <div class="alert alert-success border-0 rounded-3 mb-4">
        <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

    </div>
<?php endif; ?>


<div class="dashboard-card p-4 mb-4">
    <h6 class="fw-bold mb-4"><i class="fas fa-user-tag me-2 text-primary"></i><?php echo e(__('messages.assign_officer')); ?></h6>
    <div class="row g-3 align-items-end">
        <div class="col-md-5">
            <label class="form-label fw-semibold small text-muted"><?php echo e(__('messages.select_customer')); ?></label>
            <select id="assignCustomer" class="form-select">
                <option value=""><?php echo e(__('messages.select_customer')); ?></option>
                <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($c->id); ?>"><?php echo e($c->full_name); ?>

                        <?php if($c->customerType?->name === 'VIP'): ?> ⭐ VIP <?php endif; ?>
                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-5">
            <label class="form-label fw-semibold small text-muted"><?php echo e(__('messages.select_officer')); ?></label>
            <select id="assignOfficer" class="form-select">
                <option value=""><?php echo e(__('messages.select_officer')); ?></option>
                <?php $__currentLoopData = $officers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($o['id']); ?>"><?php echo e($o['name']); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-2">
            <button id="assignBtn" class="btn btn-brand w-100">
                <i class="fas fa-link me-1"></i> <?php echo e(__('messages.assign_officer')); ?>

            </button>
        </div>
    </div>
    <div id="assignMsg" class="mt-3"></div>
</div>


<h6 class="fw-bold mb-3 text-muted text-uppercase" style="font-size:.8rem; letter-spacing:.05em;">
    <i class="fas fa-id-badge me-2"></i><?php echo e(__('messages.marketing_officers')); ?>

</h6>
<div class="row g-4">
    <?php $__empty_1 = true; $__currentLoopData = $officers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="col-md-6 col-xl-4">
        <div class="officer-card h-100">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="officer-avatar"><?php echo e(strtoupper(substr($o['name'], 0, 1))); ?></div>
                <div>
                    <div class="fw-bold"><?php echo e($o['name']); ?></div>
                    <small class="text-muted"><?php echo e($o['email']); ?></small>
                </div>
            </div>
            <div class="d-flex gap-2">
                <span class="stat-pill"><i class="fas fa-users me-1"></i><?php echo e($o['customers']); ?> <?php echo e(__('messages.total_customers')); ?></span>
                <span class="stat-pill-vip"><i class="fas fa-crown me-1"></i><?php echo e($o['vip']); ?> VIP</span>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="col-12">
        <div class="dashboard-card p-5 text-center text-muted">
            <i class="fas fa-users-slash fa-3x mb-3 opacity-25"></i>
            <p class="mb-0">No marketing officers found.</p>
        </div>
    </div>
    <?php endif; ?>
</div>


<div class="dashboard-card mt-4">
    <div class="p-4 border-bottom">
        <h6 class="mb-0 fw-bold"><i class="fas fa-list me-2 text-muted"></i><?php echo e(__('messages.customer_list')); ?></h6>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th><?php echo e(__('messages.employee')); ?></th>
                    <th><?php echo e(__('messages.customer_type')); ?></th>
                    <th><?php echo e(__('messages.customer_status')); ?></th>
                    <th><?php echo e(__('messages.assigned_officer')); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><strong><?php echo e($c->full_name); ?></strong><br>
                        <small class="text-muted"><?php echo e($c->email); ?></small></td>
                    <td>
                        <?php if($c->customerType?->name === 'VIP'): ?>
                            <span class="badge rounded-pill" style="background:#7c3aed;">
                                <i class="fas fa-crown me-1"></i>VIP
                            </span>
                        <?php else: ?>
                            <span class="badge bg-secondary"><?php echo e($c->customerType?->name ?? '—'); ?></span>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge bg-light text-dark border"><?php echo e($c->customerStatus?->name ?? '—'); ?></span></td>
                    <td>
                        <?php if($c->marketingOfficers->count()): ?>
                            <?php $__currentLoopData = $c->marketingOfficers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="badge bg-info text-dark me-1"><?php echo e($mo->full_name); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                            <span class="text-muted small"><?php echo e(__('messages.no_officer_assigned')); ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="4" class="text-center py-4 text-muted"><?php echo e(__('messages.no_customers_found')); ?></td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
const ASSIGN_URL = "<?php echo e(route('marketing.assign')); ?>";
const CSRF       = "<?php echo e(csrf_token()); ?>";

$('#assignBtn').on('click', function() {
    const cid = $('#assignCustomer').val();
    const oid = $('#assignOfficer').val();
    if (!cid || !oid) { alert('Please select both a customer and an officer.'); return; }

    $.post(ASSIGN_URL, { customer_id: cid, officer_id: oid, _token: CSRF }, function(res) {
        $('#assignMsg').html(`<div class="alert alert-success border-0">${res.message}</div>`);
        setTimeout(() => location.reload(), 1500);
    }).fail(xhr => {
        $('#assignMsg').html(`<div class="alert alert-danger border-0">${xhr.responseJSON?.message || 'Error'}</div>`);
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Firas\Desktop\AIU\AIU-WP2-PROJECT-hr-product-store\resources\views/customers/marketing.blade.php ENDPATH**/ ?>