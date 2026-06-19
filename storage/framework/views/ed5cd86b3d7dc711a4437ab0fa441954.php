<?php $__env->startSection('title', $customer ? __('messages.edit_button') . ' — ' . $customer->full_name : __('messages.add_customer')); ?>

<?php $__env->startSection('content'); ?>
<style>
    .hero-section { background:linear-gradient(135deg,#7c3aed 0%,#4e73df 100%); color:#fff; padding:30px; border-radius:15px; margin-bottom:30px; }
    .dashboard-card { border:none; border-radius:15px; background:#fff; box-shadow:0 4px 12px rgba(0,0,0,.06); }
    .btn-brand { background:#4e73df; color:#fff; border-radius:8px; transition:.3s; }
    .btn-brand:hover { background:#003366; color:#fff; transform:translateY(-2px); }
    .preview-wrap { width:110px; height:110px; border-radius:50%; overflow:hidden; border:3px solid #e3e6f0; background:#f8f9fc; display:flex; align-items:center; justify-content:center; cursor:pointer; }
    .preview-wrap img { width:100%; height:100%; object-fit:cover; }
    .field-error { color:#dc3545; font-size:.8rem; margin-top:3px; }
</style>


<div class="hero-section">
    <div class="d-flex align-items-center gap-3">
        <a href="<?php echo e(route('customers.index')); ?>" class="btn btn-light btn-sm rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i> <?php echo e(__('messages.back')); ?>

        </a>
        <div>
            <h3 class="mb-1">
                <?php if($customer): ?>
                    <i class="fas fa-edit me-2"></i><?php echo e(__('messages.edit_button')); ?>: <?php echo e($customer->full_name); ?>

                <?php else: ?>
                    <i class="fas fa-user-plus me-2"></i><?php echo e(__('messages.add_customer')); ?>

                <?php endif; ?>
            </h3>
            <p class="mb-0 opacity-75">
                <?php echo e($customer ? __('messages.update_customer_details') : __('messages.fill_customer_details')); ?>

            </p>
        </div>
    </div>
</div>

<div class="dashboard-card p-4">
    
    <?php if($errors->any()): ?>
        <div class="alert alert-danger border-0 rounded-3 mb-4">
            <ul class="mb-0"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
        </div>
    <?php endif; ?>

    <form id="customerForm" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php if($customer): ?>
            <?php echo method_field('PUT'); ?>
        <?php endif; ?>

        
        <div class="text-center mb-4">
            <div class="preview-wrap mx-auto" onclick="$('#imageInput').click()">
                <?php if($customer?->image): ?>
                    <img src="<?php echo e(asset('storage/'.$customer->image)); ?>" id="imgPreview">
                <?php else: ?>
                    <img src="" id="imgPreview" style="display:none;">
                    <i class="fas fa-camera fa-2x text-muted" id="cameraIcon"></i>
                <?php endif; ?>
            </div>
            <small class="text-muted d-block mt-2"><?php echo e(__('messages.customer_photo')); ?></small>
            <input type="file" id="imageInput" name="image" accept="image/*" class="d-none">
        </div>

        <div class="row g-3">
            
            <div class="col-md-4">
                <label class="form-label fw-semibold"><?php echo e(__('messages.first_name')); ?> <span class="text-danger">*</span></label>
                <input type="text" name="first_name" class="form-control" required maxlength="100"
                       value="<?php echo e(old('first_name', $customer?->first_name)); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold"><?php echo e(__('messages.last_name')); ?> <span class="text-danger">*</span></label>
                <input type="text" name="last_name" class="form-control" required maxlength="100"
                       value="<?php echo e(old('last_name', $customer?->last_name)); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold"><?php echo e(__('messages.father_name')); ?></label>
                <input type="text" name="father_name" class="form-control" maxlength="100"
                       value="<?php echo e(old('father_name', $customer?->father_name)); ?>">
            </div>

            
            <div class="col-md-6">
                <label class="form-label fw-semibold"><?php echo e(__('messages.email')); ?></label>
                <input type="email" name="email" class="form-control" maxlength="255"
                       value="<?php echo e(old('email', $customer?->email)); ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold"><?php echo e(__('messages.phone')); ?></label>
                <input type="text" name="phone" class="form-control" maxlength="20"
                       placeholder="+963 9XX XXX XXX"
                       value="<?php echo e(old('phone', $customer?->phone)); ?>">
            </div>

            
            <div class="col-md-4">
                <label class="form-label fw-semibold"><?php echo e(__('messages.national_id')); ?> <span class="text-danger">*</span></label>
                <input type="text" name="national_id" class="form-control" required maxlength="20"
                       value="<?php echo e(old('national_id', $customer?->national_id)); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold"><?php echo e(__('messages.birth_date')); ?></label>
                <input type="date" name="birth_date" class="form-control" id="birthDateInput"
                       value="<?php echo e(old('birth_date', $customer?->birth_date?->format('Y-m-d'))); ?>">
                <small class="field-error" id="dobError"></small>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold"><?php echo e(__('messages.gender')); ?></label>
                <select name="gender" class="form-select">
                    <option value="">—</option>
                    <option value="Male"   <?php echo e(old('gender', $customer?->gender) === 'Male'   ? 'selected' : ''); ?>><?php echo e(__('messages.male')); ?></option>
                    <option value="Female" <?php echo e(old('gender', $customer?->gender) === 'Female' ? 'selected' : ''); ?>><?php echo e(__('messages.female')); ?></option>
                </select>
            </div>

            
            <div class="col-md-4">
                <label class="form-label fw-semibold"><?php echo e(__('messages.customer_type')); ?> <span class="text-danger">*</span></label>
                <select name="customer_type_id" class="form-select" required>
                    <option value=""><?php echo e(__('messages.select_customer_type')); ?></option>
                    <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($t->id); ?>" <?php echo e(old('customer_type_id', $customer?->customer_type_id) == $t->id ? 'selected' : ''); ?>>
                            <?php echo e($t->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold"><?php echo e(__('messages.customer_status')); ?> <span class="text-danger">*</span></label>
                <select name="customer_status_id" class="form-select" required>
                    <option value=""><?php echo e(__('messages.select_customer_status')); ?></option>
                    <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s->id); ?>" <?php echo e(old('customer_status_id', $customer?->customer_status_id) == $s->id ? 'selected' : ''); ?>>
                            <?php echo e($s->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold"><?php echo e(__('messages.address')); ?></label>
                <input type="text" name="address" class="form-control" maxlength="255"
                       value="<?php echo e(old('address', $customer?->address)); ?>">
            </div>
        </div>

        <div class="d-flex justify-content-end gap-3 mt-4 pt-3 border-top">
            <a href="<?php echo e(route('customers.index')); ?>" class="btn btn-outline-secondary px-4"><?php echo e(__('messages.back')); ?></a>
            <button type="submit" class="btn btn-brand px-5" id="submitBtn">
                <span id="submitSpinner" class="spinner-border spinner-border-sm me-2 d-none"></span>
                <i class="fas fa-save me-2"></i><?php echo e($customer ? __('messages.update') : __('messages.save')); ?>

            </button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
const IS_EDIT     = <?php echo e($customer ? 'true' : 'false'); ?>;
const STORE_URL   = "<?php echo e(route('customers.store')); ?>";
const UPDATE_URL  = "<?php echo e($customer ? route('customers.update', $customer->id) : ''); ?>";
const CSRF        = "<?php echo e(csrf_token()); ?>";

/* Photo preview */
$('#imageInput').on('change', function() {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        $('#imgPreview').attr('src', e.target.result).show();
        $('#cameraIcon').hide();
    };
    reader.readAsDataURL(file);
});

/* Age validation (must be 18+) */
$('#birthDateInput').on('change', function() {
    const dob  = new Date(this.value);
    const age  = (Date.now() - dob) / (365.25 * 24 * 3600 * 1000);
    if (age < 18) {
        $('#dobError').text('Customer must be at least 18 years old.');
        this.value = '';
    } else {
        $('#dobError').text('');
    }
});

/* Submit via AJAX */
$('#customerForm').on('submit', function(e) {
    e.preventDefault();

    $('#submitSpinner').removeClass('d-none');
    $('#submitBtn').prop('disabled', true);

    const formData = new FormData(this);
    const url      = IS_EDIT ? UPDATE_URL : STORE_URL;
    const method   = IS_EDIT ? 'POST' : 'POST'; // Laravel _method spoofing handles PUT

    $.ajax({
        url, type: method,
        data: formData,
        processData: false,
        contentType: false,
        success: function() {
            window.location.href = "<?php echo e(route('customers.index')); ?>";
        },
        error: function(xhr) {
            $('#submitSpinner').addClass('d-none');
            $('#submitBtn').prop('disabled', false);
            const errs = xhr.responseJSON?.errors || {};
            // Show first error
            const first = Object.values(errs)[0]?.[0] || xhr.responseJSON?.message || 'Validation error.';
            alert(first);
        }
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Firas\Desktop\AIU-WP2-PROJECT-hr-product-store\resources\views/customers/create.blade.php ENDPATH**/ ?>