<?php $__env->startSection('title', __('messages.products_list')); ?>

<?php $__env->startSection('content'); ?>
    <style>
        :root {
            --primary-blue: #003366;
            --accent-blue: #4e73df;
            --light-bg: #f4f7f6;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--accent-blue) 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .hero-section h2 {
            margin: 0;
            font-weight: 700;
        }

        .hero-section p {
            margin: 5px 0 0 0;
            opacity: 0.75;
        }

        /* Dashboard Card */
        .dashboard-card {
            border: none;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid #e3e6f0;
            padding: 10px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            box-shadow: 0 12px 20px -1px rgba(0, 0, 0, 0.1);
            transform: translateY(-5px);
        }

        .product-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .product-card-content {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .product-card h3 {
            margin: 0 0 12px 0;
            color: var(--primary-blue);
            font-weight: 700;
            font-size: 1.1rem;
        }

        .product-card p {
            margin: 8px 0;
            color: #6c757d;
            font-size: 0.95rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .product-card strong {
            color: var(--primary-blue);
        }

        .product-card-actions {
            display: flex;
            gap: 8px;
            margin-top: auto;
            padding-top: 15px;
            border-top: 1px solid #e3e6f0;
        }

        .btn-brand {
            background-color: var(--accent-blue);
            color: white;
            border-radius: 8px;
            transition: 0.3s;
            padding: 10px 15px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
        }

        .btn-brand:hover {
            background-color: var(--primary-blue);
            color: white;
            transform: translateY(-2px);
        }

        .btn-outline-secondary {
            background: transparent;
            border: 1px solid #6c757d;
            color: #6c757d;
            border-radius: 8px;
            padding: 10px 15px;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 600;
        }

        .btn-outline-secondary:hover {
            background: #6c757d;
            color: white;
        }

        .btn-sm-danger {
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 8px 12px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
            width: 100%;
            margin-top: 8px;
        }

        .btn-sm-danger:hover {
            background: #c82333;
        }

        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
        }

        .empty-state p {
            color: #6c757d;
            font-size: 1.1rem;
            margin-bottom: 20px;
        }

        .empty-state .btn-primary {
            display: inline-block;
            padding: 12px 30px;
        }

        #noResults {
            grid-column: 1 / -1;
        }

        .alert {
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            border-left: 4px solid;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-color: var(--success-color);
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-color: var(--danger-color);
        }
    </style>

    <div class="container-fluid py-4">
        <?php if($message = Session::get('success')): ?>
            <div class="alert alert-success shadow-sm">
                <i class="fas fa-check-circle me-2"></i><strong><?php echo e($message); ?></strong>
            </div>
        <?php endif; ?>

        <?php if($message = Session::get('error')): ?>
            <div class="alert alert-error shadow-sm">
                <i class="fas fa-exclamation-circle me-2"></i><strong><?php echo e($message); ?></strong>
            </div>
        <?php endif; ?>

        <div class="hero-section shadow-sm d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold mb-1"><?php echo e(__('messages.products_list')); ?></h2>
                <p class="opacity-75 mb-0"><?php echo e(__('messages.manage_products')); ?></p>
            </div>
            <a href="<?php echo e(route('products.create')); ?>" class="btn btn-light btn-lg fw-bold" style="display: inline-block; padding: 12px 30px;">
                <i class="fas fa-plus-circle me-2"></i> <?php echo e(__('messages.add_new_product')); ?>

            </a>
        </div>

        <div class="dashboard-card p-4">
            <div class="row g-3">
                <div class="col-md-8">
                    <input
                        type="text"
                        id="liveSearch"
                        placeholder="<?php echo e(__('messages.search_products')); ?>"
                        class="form-control"
                    >
                </div>
                <div class="col-md-2">
                    <a href="<?php echo e(route('products.index')); ?>" class="btn btn-outline-secondary w-100">
                        <?php echo e(__('messages.clear')); ?>

                    </a>
                </div>
                <div class="col-md-2 text-center">
                    <span class="badge bg-primary p-2 w-100 d-block"><span id="product-count"><?php echo e(count($products)); ?></span> <?php echo e(__('messages.products')); ?></span>
                </div>
            </div>
        </div>

    <div class="grid" id="productGrid">
        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="product-card" data-name="<?php echo e(strtolower($product->name)); ?>">
                <?php if($product->image): ?>
                    <img
                        src="<?php echo e(asset($product->image)); ?>"
                        alt="<?php echo e($product->name); ?>"
                        onerror="this.onerror=null; this.src='https://via.placeholder.com/300x200?text=No+Image';"
                    >
                <?php else: ?>
                    <img
                        src="https://via.placeholder.com/300x200?text=No+Image"
                        alt="No image"
                    >
                <?php endif; ?>

                <div class="product-card-content">
                    <h3><?php echo e($product->name); ?></h3>
                    <p><strong><?php echo e(__('messages.price')); ?>:</strong> $<?php echo e(number_format($product->price, 2)); ?></p>
                    <p><strong><?php echo e(__('messages.warehouse')); ?>:</strong> 
                        <span><?php echo e(optional($product->warehouses->first())->name ?: __('messages.none')); ?></span>
                    </p>
                    <p><strong><?php echo e(__('messages.store')); ?>:</strong> 
                        <span><?php echo e(optional($product->stores->first())->name ?: __('messages.none')); ?></span>
                    </p>

                    <div class="product-card-actions">
                        <a href="<?php echo e(route('products.edit', $product)); ?>" class="btn btn-brand" style="flex: 1;">
                            <?php echo e(__('messages.edit')); ?>

                        </a>
                        <a href="<?php echo e(route('products.show', $product)); ?>" class="btn btn-outline-secondary" style="flex: 1;">
                            <?php echo e(__('messages.details')); ?>

                        </a>
                    </div>

                    <form action="<?php echo e(route('products.destroy', $product)); ?>" method="POST" style="width:100%;">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button
                            type="submit"
                            class="btn btn-sm-danger"
                            onclick="return confirm('<?php echo e(__('messages.confirm_delete')); ?>')"
                        >
                            <?php echo e(__('messages.delete')); ?>

                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty-state">
                <p><?php echo e(__('messages.no_products_available')); ?></p>
                <a href="<?php echo e(route('products.create')); ?>" class="btn btn-primary">
                    <?php echo e(__('messages.add_first_product')); ?>

                </a>
            </div>
        <?php endif; ?>
        </div>

        <div id="noResults" class="empty-state" style="display:none;">
            <p><?php echo e(__('messages.no_products_found')); ?></p>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('liveSearch');
        const productCards = document.querySelectorAll('.product-card');
        const noResults = document.getElementById('noResults');

        searchInput?.addEventListener('input', function () {
            const searchValue = this.value.toLowerCase().trim();
            let visibleCount = 0;

            productCards.forEach(card => {
                const productName = card.getAttribute('data-name');

                if (productName.includes(searchValue)) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            noResults.style.display = visibleCount === 0 && searchValue !== '' ? 'block' : 'none';
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Firas\Desktop\AIU\AIU-WP2-PROJECT-hr-product-store\resources\views/products/index.blade.php ENDPATH**/ ?>