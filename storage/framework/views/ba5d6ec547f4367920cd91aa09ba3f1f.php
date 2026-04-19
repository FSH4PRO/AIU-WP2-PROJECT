<?php $__env->startSection('title', __('messages.store_details')); ?>

<?php $__env->startSection('content'); ?>
    <div class="dashboard-card p-4 shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2><?php echo e(__('messages.store_details')); ?></h2>
                <p class="text-muted mb-0"><?php echo e(__('messages.store_detail_subtitle')); ?></p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?php echo e(route('stores.edit', $store)); ?>" class="btn btn-brand"><?php echo e(__('messages.edit')); ?></a>
                <a href="<?php echo e(route('stores.index')); ?>" class="btn btn-outline-secondary"><?php echo e(__('messages.back')); ?></a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card p-4">
                    <h4><?php echo e($store->name); ?></h4>
                    <p class="text-muted mb-3"><?php echo e(__('messages.governorate')); ?>: <?php echo e($store->city ?: __('messages.none')); ?></p>
                    <p><strong><?php echo e(__('messages.address')); ?>:</strong> <?php echo e($store->address ?: __('messages.none')); ?></p>
                    <p><strong><?php echo e(__('messages.phone')); ?>:</strong> <?php echo e($store->phone ?: __('messages.none')); ?></p>
                    <p><strong><?php echo e(__('messages.brochure')); ?>:</strong>
                        <?php if($store->brochure): ?>
                            <a href="<?php echo e(asset($store->brochure)); ?>" target="_blank"><?php echo e(__('messages.download')); ?></a>
                        <?php else: ?>
                            <?php echo e(__('messages.none')); ?>

                        <?php endif; ?>
                    </p>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card p-4">
                    <h5><?php echo e(__('messages.store_assignments')); ?></h5>
                    <p><strong><?php echo e(__('messages.manager')); ?>:</strong> <?php echo e(optional($store->manager)->full_name ?: __('messages.none')); ?></p>
                    <p><strong><?php echo e(__('messages.staff_members')); ?>:</strong></p>
                    <?php if($store->staff->isEmpty()): ?>
                        <p class="text-muted"><?php echo e(__('messages.no_staff_assigned')); ?></p>
                    <?php else: ?>
                        <ul>
                            <?php $__currentLoopData = $store->staff; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($employee->full_name); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-12">
                <div class="card p-4">
                    <h5><?php echo e(__('messages.products')); ?></h5>
                    <?php if($store->products->isEmpty()): ?>
                        <p class="text-muted"><?php echo e(__('messages.no_products_available')); ?></p>
                    <?php else: ?>
                        <ul>
                            <?php $__currentLoopData = $store->products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($product->name); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-12">
                <div class="card p-4">
                    <h5><?php echo e(__('messages.warehouses')); ?></h5>
                    <?php if($store->warehouses->isEmpty()): ?>
                        <p class="text-muted"><?php echo e(__('messages.none')); ?></p>
                    <?php else: ?>
                        <ul>
                            <?php $__currentLoopData = $store->warehouses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $warehouse): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($warehouse->name); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Firas\Desktop\AIU-WP2-PROJECT-hr-product-store\resources\views/stores/show.blade.php ENDPATH**/ ?>