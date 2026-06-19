<?php $__env->startSection('title', __('messages.stores_list')); ?>

<?php $__env->startSection('content'); ?>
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
    <div class="dashboard-card p-4 shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2><?php echo e(__('messages.stores_list')); ?></h2>
                <p class="text-muted mb-0"><?php echo e(__('messages.manage_stores_desc')); ?></p>
            </div>
            <a href="<?php echo e(route('stores.create')); ?>" class="btn btn-brand">
                <i class="fas fa-plus"></i> <?php echo e(__('messages.add_store')); ?>

            </a>
        </div>

        <form method="GET" class="row gx-3 gy-3 mb-4">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="<?php echo e(__('messages.search_stores')); ?>"
                    value="<?php echo e(request('search')); ?>">
            </div>
            <div class="col-md-4">
                <select name="governorate" class="form-select">
                    <option value=""><?php echo e(__('messages.select_governorate')); ?></option>
                    <?php $__currentLoopData = $governorates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $governorate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($governorate); ?>" <?php echo e(request('governorate') === $governorate ? 'selected' : ''); ?>>
                            <?php echo e($governorate); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-brand w-100"><?php echo e(__('messages.search')); ?></button>
                <a href="<?php echo e(route('stores.index')); ?>"
                    class="btn btn-outline-secondary w-100"><?php echo e(__('messages.clear')); ?></a>
            </div>
        </form>

        <?php if($stores->isEmpty()): ?>
            <div class="alert alert-warning"><?php echo e(__('messages.no_stores_found')); ?></div>
        <?php else: ?>
            <div class="table-responsive custom-table-container">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th><?php echo e(__('messages.store_name')); ?></th>
                            <th><?php echo e(__('messages.governorate')); ?></th>
                            <th><?php echo e(__('messages.contact_info')); ?></th>
                            <th><?php echo e(__('messages.brochure')); ?></th>
                            <th><?php echo e(__('messages.manager')); ?></th>
                            <th><?php echo e(__('messages.products')); ?></th>
                            <th><?php echo e(__('messages.actions')); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $stores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $store): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($store->name); ?></td>
                                <td><?php echo e($store->city ?: __('messages.none')); ?></td>
                                <td>
                                    <div><?php echo e($store->address ?: __('messages.none')); ?></div>
                                    <div><?php echo e($store->phone ?: __('messages.none')); ?></div>
                                </td>
                                <td>
                                    <?php if($store->brochure): ?>
                                        <a href="<?php echo e(asset($store->brochure)); ?>" target="_blank"
                                            class="btn btn-sm btn-outline-secondary">
                                            <i class="fas fa-download"></i> <?php echo e(__('messages.download')); ?>

                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted"><?php echo e(__('messages.none')); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e(optional($store->manager)->full_name ?: __('messages.none')); ?></td>
                                <td><?php echo e($store->products->count()); ?></td>
                                <td class="d-flex gap-2">
                                    <a href="<?php echo e(route('stores.show', $store)); ?>"
                                        class="btn btn-outline-secondary btn-sm"><?php echo e(__('messages.view_button')); ?></a>
                                    <a href="<?php echo e(route('stores.edit', $store)); ?>"
                                        class="btn btn-brand btn-sm"><?php echo e(__('messages.edit')); ?></a>
                                    <?php if(session('role_name') === 'manager'): ?>
                                        <form action="<?php echo e(route('stores.destroy', $store)); ?>" method="POST" class="m-0">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('<?php echo e(__('messages.confirm_delete_store')); ?>');">
                                                <?php echo e(__('messages.delete')); ?>

                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Firas\Desktop\AIU\AIU-WP2-PROJECT-hr-product-store\resources\views/stores/index.blade.php ENDPATH**/ ?>