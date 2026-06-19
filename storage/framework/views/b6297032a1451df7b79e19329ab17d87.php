<?php $__env->startSection('title', __('messages.gifts_title')); ?>

<?php $__env->startSection('content'); ?>
<style>
    .hero-section { background:linear-gradient(135deg,#7c3aed 0%,#db2777 100%); color:#fff; padding:30px; border-radius:15px; margin-bottom:30px; }
    .dashboard-card { border:none; border-radius:15px; background:#fff; box-shadow:0 4px 12px rgba(0,0,0,.06); margin-bottom:20px; }
    .offer-card { border:none; border-radius:15px; padding:22px; background: linear-gradient(135deg,#faf5ff,#fff); border-left:4px solid #7c3aed; box-shadow:0 4px 12px rgba(0,0,0,.05); transition:.3s; cursor:pointer; }
    .offer-card:hover { transform:translateY(-3px); border-left-color:#db2777; }
    .offer-card.selected { border-left-color:#db2777; background:linear-gradient(135deg,#fdf2f8,#faf5ff); box-shadow:0 6px 20px rgba(219,39,119,.15); }
    .vip-badge { background:linear-gradient(135deg,#7c3aed,#db2777); color:#fff; border-radius:20px; padding:3px 12px; font-size:.75rem; font-weight:700; }
    .btn-brand { background:#7c3aed; color:#fff; border-radius:8px; transition:.3s; }
    .btn-brand:hover { background:#6d28d9; color:#fff; transform:translateY(-2px); }
    .customer-row:hover { background:#faf5ff; }
</style>


<div class="hero-section">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h3 class="mb-1"><i class="fas fa-gift me-2"></i><?php echo e(__('messages.gifts_title')); ?></h3>
            <p class="mb-0 opacity-75"><?php echo e(__('messages.gifts_subtitle')); ?></p>
        </div>
        <a href="<?php echo e(route('marketing.index')); ?>" class="btn btn-light fw-semibold">
            <i class="fas fa-arrow-left me-1"></i> <?php echo e(__('messages.marketing_title')); ?>

        </a>
    </div>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success border-0 rounded-3 mb-4">
        <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<div class="row g-4">

    
    <div class="col-lg-5">
        <h6 class="fw-bold text-muted text-uppercase mb-3" style="font-size:.78rem;">
            <i class="fas fa-tags me-1"></i> <?php echo e(__('messages.offer_name')); ?> Catalog
        </h6>
        <div id="offersList">
            <?php $__empty_1 = true; $__currentLoopData = $offers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="offer-card mb-3" id="offer-<?php echo e($offer->id); ?>"
                 onclick="selectOffer(<?php echo e($offer->id); ?>, '<?php echo e(addslashes($offer->name)); ?>')">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="fw-bold mb-1"><?php echo e($offer->name); ?></h6>
                        <p class="text-muted small mb-2"><?php echo e($offer->details); ?></p>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>
                            <?php echo e($offer->end_date ? $offer->end_date->format('d M Y') : 'Ongoing'); ?>

                        </small>
                    </div>
                    <i class="fas fa-check-circle fa-lg text-success offer-check-<?php echo e($offer->id); ?>" style="display:none;"></i>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="dashboard-card p-4 text-center text-muted">
                <i class="fas fa-inbox fa-2x mb-2 opacity-25 d-block"></i>No offers available.
            </div>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="col-lg-7">
        <h6 class="fw-bold text-muted text-uppercase mb-3" style="font-size:.78rem;">
            <i class="fas fa-crown me-1"></i> <?php echo e(__('messages.vip_customers')); ?>

        </h6>

        <div class="dashboard-card mb-3 p-3" id="selectedOfferBar" style="display:none; background:linear-gradient(135deg,#fdf2f8,#faf5ff); border:2px solid #7c3aed;">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-gift text-purple" style="color:#7c3aed;"></i>
                <span class="fw-semibold">Sending: <strong id="selectedOfferName"></strong></span>
                <button onclick="clearOffer()" class="btn btn-sm btn-outline-secondary ms-auto">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th><?php echo e(__('messages.employee')); ?></th>
                            <th><?php echo e(__('messages.gifts_sent')); ?></th>
                            <th><?php echo e(__('messages.assigned_officer')); ?></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $vipCustomers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="customer-row">
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                                         style="width:38px;height:38px;background:linear-gradient(135deg,#7c3aed,#db2777);color:#fff;font-weight:700;font-size:.85rem;flex-shrink:0;">
                                        <?php echo e(strtoupper(substr($c->first_name, 0, 1))); ?>

                                    </div>
                                    <div>
                                        <strong><?php echo e($c->full_name); ?></strong>
                                        <span class="vip-badge ms-1"><i class="fas fa-crown me-1"></i>VIP</span>
                                        <br><small class="text-muted"><?php echo e($c->email); ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <?php echo e($c->offers->count()); ?> <?php echo e(__('messages.gifts_sent')); ?>

                                </span>
                            </td>
                            <td>
                                <?php $__currentLoopData = $c->marketingOfficers->take(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="badge bg-info text-dark me-1"><?php echo e($mo->full_name); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php if(!$c->marketingOfficers->count()): ?>
                                    <span class="text-muted small">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-brand btn-send-gift"
                                        data-customer-id="<?php echo e($c->id); ?>"
                                        data-customer-name="<?php echo e($c->full_name); ?>">
                                    <i class="fas fa-paper-plane me-1"></i><?php echo e(__('messages.send_gift')); ?>

                                </button>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="4" class="text-center py-4 text-muted">
                            <i class="fas fa-crown fa-2x mb-2 d-block opacity-25"></i>
                            <?php echo e(__('messages.no_vip_customers')); ?>

                        </td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div id="giftMsg" class="mt-3"></div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
const SEND_URL = "<?php echo e(route('marketing.gifts.send')); ?>";
const CSRF     = "<?php echo e(csrf_token()); ?>";
let selectedOfferId   = null;
let selectedOfferName = '';

function selectOffer(id, name) {
    // Deselect previous
    if (selectedOfferId) {
        $(`#offer-${selectedOfferId}`).removeClass('selected');
        $(`.offer-check-${selectedOfferId}`).hide();
    }
    selectedOfferId   = id;
    selectedOfferName = name;
    $(`#offer-${id}`).addClass('selected');
    $(`.offer-check-${id}`).show();
    $('#selectedOfferName').text(name);
    $('#selectedOfferBar').slideDown(200);
}

function clearOffer() {
    if (selectedOfferId) {
        $(`#offer-${selectedOfferId}`).removeClass('selected');
        $(`.offer-check-${selectedOfferId}`).hide();
    }
    selectedOfferId   = null;
    selectedOfferName = '';
    $('#selectedOfferBar').slideUp(200);
}

$(document).on('click', '.btn-send-gift', function() {
    if (!selectedOfferId) {
        alert('Please select an offer from the left panel first.');
        return;
    }
    const cid  = $(this).data('customer-id');
    const name = $(this).data('customer-name');
    if (!confirm(`Send "${selectedOfferName}" to ${name}?`)) return;

    $.post(SEND_URL, { customer_id: cid, offer_id: selectedOfferId, _token: CSRF }, function(res) {
        $('#giftMsg').html(`<div class="alert alert-success border-0">${res.message}</div>`);
        setTimeout(() => location.reload(), 1500);
    }).fail(xhr => {
        $('#giftMsg').html(`<div class="alert alert-danger border-0">${xhr.responseJSON?.message || 'Error'}</div>`);
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Firas\Desktop\AIU\AIU-WP2-PROJECT-hr-product-store\resources\views/customers/gifts.blade.php ENDPATH**/ ?>