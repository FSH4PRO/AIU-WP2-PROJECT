<?php $__env->startSection('title', $warehouse ? __('messages.edit_warehouse') : __('messages.add_warehouse')); ?>

<?php $__env->startSection('content'); ?>
    <style>
        .hero-section {
            background: linear-gradient(135deg, #0f766e 0%, #0369a1 100%);
            color: #fff;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .dashboard-card {
            border: none;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .06);
        }

        .btn-brand {
            background: #0f766e;
            color: #fff;
            border-radius: 8px;
            transition: .3s;
        }

        .btn-brand:hover {
            background: #0c4a6e;
            color: #fff;
            transform: translateY(-2px);
        }

        .field-error {
            color: #dc3545;
            font-size: .8rem;
            margin-top: 3px;
        }

        .file-zone {
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 28px;
            text-align: center;
            cursor: pointer;
            transition: .3s;
        }

        .file-zone:hover {
            border-color: #0f766e;
            background: #f0fdfa;
        }
    </style>

    <div class="hero-section">
        <div class="d-flex align-items-center gap-3">
            <a href="<?php echo e(route('warehouses.index')); ?>" class="btn btn-light btn-sm rounded-pill px-3">
                <i class="fas fa-arrow-left me-1"></i> <?php echo e(__('messages.back')); ?>

            </a>
            <div>
                <h3 class="mb-1">
                    <?php if($warehouse): ?>
                        <i class="fas fa-edit me-2"></i><?php echo e(__('messages.edit_warehouse')); ?>: <?php echo e($warehouse->name); ?>

                    <?php else: ?>
                        <i class="fas fa-plus me-2"></i><?php echo e(__('messages.add_warehouse')); ?>

                    <?php endif; ?>
                </h3>
                <p class="mb-0 opacity-75">
                    <?php echo e($warehouse ? __('messages.update_warehouse_details') : __('messages.fill_warehouse_details')); ?>

                </p>
            </div>
        </div>
    </div>

    <div class="dashboard-card p-4">
        <?php if($errors->any()): ?>
            <div class="alert alert-danger border-0 rounded-3 mb-4">
                <ul class="mb-0">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($e); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form id="warehouseForm" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php if($warehouse): ?>
                <?php echo method_field('PUT'); ?>
            <?php endif; ?>

            <div class="row g-3">
                
                <div class="col-md-6">
                    <label class="form-label fw-semibold"><?php echo e(__('messages.warehouse_name')); ?> <span
                            class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required maxlength="100"
                        value="<?php echo e(old('name', $warehouse?->name)); ?>">
                </div>

                
                <div class="col-md-6">
                    <label class="form-label fw-semibold"><?php echo e(__('messages.city')); ?></label>
                    <select name="city" class="form-select">
                        <option value="">— <?php echo e(__('messages.select_city')); ?> —</option>
                        <?php $__currentLoopData = $cities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($c); ?>"
                                <?php echo e(old('city', $warehouse?->city) === $c ? 'selected' : ''); ?>><?php echo e($c); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                
                <div class="col-md-6">
                    <label class="form-label fw-semibold"><?php echo e(__('messages.phone')); ?></label>
                    <input type="text" name="phone" class="form-control" maxlength="20" placeholder="+963 1X XXXXXXX"
                        value="<?php echo e(old('phone', $warehouse?->phone)); ?>">
                </div>

                
                <div class="col-md-6">
                    <label class="form-label fw-semibold"><?php echo e(__('messages.select_manager')); ?></label>
                    <select name="manager_id" class="form-select">
                        <option value="">— <?php echo e(__('messages.none')); ?> —</option>
                        <?php $__currentLoopData = $managers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($m->id); ?>"
                                <?php echo e(old('manager_id', $warehouse?->manager_id) == $m->id ? 'selected' : ''); ?>>
                                <?php echo e($m->full_name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                
                <div class="col-12">
                    <label class="form-label fw-semibold"><?php echo e(__('messages.address')); ?></label>
                    <input type="text" name="address" class="form-control" maxlength="255"
                        value="<?php echo e(old('address', $warehouse?->address)); ?>">
                </div>

                
                <div class="col-12">
                    <label class="form-label fw-semibold"><?php echo e(__('messages.stores')); ?></label>
                    <select name="store_ids[]" class="form-select" multiple style="height:110px;">
                        <?php $__currentLoopData = $stores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($s->id); ?>"
                                <?php echo e(in_array($s->id, (array) old('store_ids', $warehouse?->stores->pluck('id')->toArray() ?? [])) ? 'selected' : ''); ?>>
                                <?php echo e($s->name); ?> <?php if($s->city): ?>
                                    (<?php echo e($s->city); ?>)
                                <?php endif; ?>
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <small class="text-muted"><?php echo e(__('messages.multi_select_hint')); ?></small>
                </div>

                
                <div class="col-12">
                    <label class="form-label fw-semibold"><?php echo e(__('messages.brochure')); ?></label>
                    <div class="file-zone" onclick="$('#brochureInput').click()">
                        <i class="fas fa-file-pdf fa-2x text-muted mb-2 d-block"></i>
                        <span id="fileLabel" class="text-muted small">
                            <?php if($warehouse?->brochure): ?>
                                <i class="fas fa-check-circle text-success me-1"></i>
                                <?php echo e(__('messages.current_brochure')); ?>: <?php echo e(basename($warehouse->brochure)); ?>

                                — <?php echo e(__('messages.click_to_replace')); ?>

                            <?php else: ?>
                                <?php echo e(__('messages.click_to_upload')); ?> (PDF, DOC — max 5 MB)
                            <?php endif; ?>
                        </span>
                    </div>
                    <input type="file" id="brochureInput" name="brochure" accept=".pdf,.doc,.docx" class="d-none">
                </div>
            </div>

            <div class="d-flex justify-content-end gap-3 mt-4 pt-3 border-top">
                <a href="<?php echo e(route('warehouses.index')); ?>"
                    class="btn btn-outline-secondary px-4"><?php echo e(__('messages.back')); ?></a>
                <button type="submit" class="btn btn-brand px-5" id="submitBtn">
                    <span id="submitSpinner" class="spinner-border spinner-border-sm me-2 d-none"></span>
                    <i class="fas fa-save me-2"></i><?php echo e($warehouse ? __('messages.update') : __('messages.save')); ?>

                </button>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        const IS_EDIT = <?php echo e($warehouse ? 'true' : 'false'); ?>;
        const STORE_URL = "<?php echo e(route('warehouses.store')); ?>";
        const UPDATE_URL = "<?php echo e($warehouse ? route('warehouses.update', $warehouse->id) : ''); ?>";
        const CSRF = "<?php echo e(csrf_token()); ?>";

        $('#brochureInput').on('change', function() {
            const name = this.files[0]?.name || '';
            if (name) $('#fileLabel').html(`<i class="fas fa-check-circle text-success me-1"></i>${name}`);
        });

        $('#warehouseForm').on('submit', function(e) {
            e.preventDefault();
            $('#submitSpinner').removeClass('d-none');
            $('#submitBtn').prop('disabled', true);

            const fd = new FormData(this);
            $.ajax({
                url: IS_EDIT ? UPDATE_URL : STORE_URL,
                type: 'POST',
                data: fd,
                processData: false,
                contentType: false,
                success: () => {
                    window.location.href = "<?php echo e(route('warehouses.index')); ?>";
                },
                error: xhr => {
                    $('#submitSpinner').addClass('d-none');
                    $('#submitBtn').prop('disabled', false);
                    const errs = xhr.responseJSON?.errors || {};
                    const first = Object.values(errs)[0]?.[0] || xhr.responseJSON?.message ||
                        'Validation error.';
                    alert(first);
                }
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Firas\Desktop\AIU-WP2-PROJECT-hr-product-store\resources\views/warehouses/create.blade.php ENDPATH**/ ?>