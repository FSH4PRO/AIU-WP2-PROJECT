<?php $__env->startSection('title', __('messages.structure_title')); ?>

<?php $__env->startSection('content'); ?>
    <style>
        /* توحيد الستايل مع صفحة الموظفين */
        :root {
            --primary-blue: #003366;
            --accent-blue: #4e73df;
            --light-bg: #f8f9fc;
        }

        body {
            background-color: var(--light-bg);
            font-family: 'Cairo', sans-serif;
        }

        .header-card {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--accent-blue) 100%);
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .structure-card {
            border: none;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            border-top: 5px solid var(--accent-blue);
            height: 100%;
        }

        .form-label {
            font-weight: 700;
            color: var(--primary-blue);
            font-size: 0.9rem;
        }

        .table thead th {
            background-color: #f8f9fc;
            color: var(--primary-blue);
            border: none;
            font-weight: 800;
            text-transform: uppercase;
            font-size: 0.8rem;
        }

        .btn-brand {
            background: var(--accent-blue);
            color: white;
            border-radius: 8px;
            font-weight: 600;
            padding: 8px 20px;
            border: none;
        }

        .btn-brand:hover {
            background: var(--primary-blue);
            color: white;
            transform: translateY(-2px);
            transition: 0.3s;
        }

        .badge-stat {
            font-size: 0.9rem;
            padding: 8px 15px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>

    <div class="container-fluid py-4">
        <div class="header-card shadow-sm">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="fw-bold mb-1"><i class="fas fa-sitemap me-2"></i> <?php echo e(__('messages.structure_title')); ?></h2>
                    <p class="mb-0 opacity-75"><?php echo e(__('messages.structure_subtitle')); ?></p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                        <span class="badge-stat text-white"><?php echo e(__('messages.departments')); ?>:
                            <?php echo e($departments->count()); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger border-0 shadow-sm mb-4" style="border-right: 5px solid #e74a3b !important;">
                <ul class="mb-0">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><i class="fas fa-exclamation-triangle me-2"></i> <?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if(session('status')): ?>
            <div class="alert alert-success border-0 shadow-sm mb-4" style="border-right: 5px solid #1cc88a !important;">
                <i class="fas fa-check-circle me-2"></i> <?php echo e(session('status')); ?>

            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="structure-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0 text-primary"><i class="fas fa-building me-2"></i>
                            <?php echo e(__('messages.add_department')); ?></h5>
                    </div>

                    <form method="POST" action="<?php echo e(route('hr.structure.departments.store')); ?>" class="mb-4">
                        <?php echo csrf_field(); ?>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label"><?php echo e(__('messages.department_name')); ?></label>
                                <input name="name" class="form-control"
                                    placeholder="<?php echo e(__('messages.department_name_placeholder')); ?>" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label"><?php echo e(__('messages.department_description')); ?></label>
                                <textarea name="description" class="form-control" rows="2"
                                    placeholder="<?php echo e(__('messages.department_description_placeholder')); ?>"></textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-brand w-100 mt-2">
                            <i class="fas fa-plus me-1"></i> <?php echo e(__('messages.save_department')); ?>

                        </button>
                    </form>

                    <div class="table-responsive shadow-sm rounded border">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th><?php echo e(__('messages.department_table_name')); ?></th>
                                    <th><?php echo e(__('messages.department_table_description')); ?></th>
                                    <th class="text-center"><?php echo e(__('messages.actions')); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="fw-bold text-dark"><?php echo e($department->name); ?></td>
                                        <td class="small text-muted"><?php echo e(Str::limit($department->description, 40)); ?></td>
                                        <td class="text-center">
                                            <form method="POST"
                                                action="<?php echo e(route('hr.structure.departments.destroy', $department)); ?>"
                                                onsubmit="return confirm('<?php echo e(__('messages.delete_department_confirm')); ?>');">
                                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                                <button class="btn btn-outline-danger btn-sm border-0"><i
                                                        class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted small">
                                            <?php echo e(__('messages.no_departments')); ?>

                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="structure-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0 text-primary"><i class="fas fa-user-tag me-2"></i>
                            <?php echo e(__('messages.add_position')); ?></h5>
                    </div>

                    <form method="POST" action="<?php echo e(route('hr.structure.roles.store')); ?>" class="mb-4">
                        <?php echo csrf_field(); ?>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label"><?php echo e(__('messages.position_name')); ?></label>
                                <input name="name" class="form-control"
                                    placeholder="<?php echo e(__('messages.position_name_placeholder')); ?>" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label"><?php echo e(__('messages.position_description')); ?></label>
                                <textarea name="description" class="form-control" rows="2"
                                    placeholder="<?php echo e(__('messages.position_description_placeholder')); ?>"></textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-brand w-100 mt-2">
                            <i class="fas fa-plus me-1"></i> <?php echo e(__('messages.save_position')); ?>

                        </button>
                    </form>

                    <div class="table-responsive shadow-sm rounded border">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th><?php echo e(__('messages.position_table_name')); ?></th>
                                    <th><?php echo e(__('messages.position_table_description')); ?></th>
                                    <th class="text-center"><?php echo e(__('messages.actions')); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="fw-bold text-dark"><?php echo e($role->name); ?></td>
                                        <td class="small text-muted"><?php echo e(Str::limit($role->description, 40)); ?></td>
                                        <td class="text-center">
                                            <form method="POST" action="<?php echo e(route('hr.structure.roles.destroy', $role)); ?>"
                                                onsubmit="return confirm('<?php echo e(__('messages.delete_position_confirm')); ?>');">
                                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                                <button class="btn btn-outline-danger btn-sm border-0"><i
                                                        class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted small">
                                            <?php echo e(__('messages.no_positions')); ?>

                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Firas\Desktop\AIU-WP2-PROJECT-hr-product-store\resources\views/hr/structure.blade.php ENDPATH**/ ?>