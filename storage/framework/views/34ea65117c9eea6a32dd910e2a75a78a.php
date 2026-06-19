<!DOCTYPE html>
<?php
    $currentLocale = app()->getLocale();
    $direction = $currentLocale === 'ar' ? 'rtl' : 'ltr';
    $bootstrapCdn =
        $currentLocale === 'ar'
            ? 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css'
            : 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css';
?>
<html lang="<?php echo e($currentLocale); ?>" dir="<?php echo e($direction); ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', __('messages.app_name')); ?> | AIU Project</title>

    <link href="<?php echo e($bootstrapCdn); ?>" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #64748b;
            --accent-color: #3b82f6;
            --bg-light: #f8fafc;
            --sidebar-width: 260px;
            --glass-bg: rgba(255, 255, 255, 0.95);
        }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: var(--bg-light);
            color: #1e293b;
            overflow-x: hidden;
        }

        /* Navbar Style */
        .navbar {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            z-index: 1030;
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Sidebar Style */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            right: 0;
            padding-top: 70px;
            background: #ffffff;
            border-left: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            z-index: 1020;
        }

        .nav-link {
            color: var(--secondary-color);
            padding: 12px 20px;
            margin: 4px 15px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            transition: 0.3s;
        }

        .nav-link:hover {
            background: rgba(37, 99, 235, 0.05);
            color: var(--primary-color);
            transform: translateX(-5px);
        }

        .nav-link.active {
            background: var(--primary-color);
            color: #fff !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
        }

        /* Main Content */
        .main-wrapper {
            margin-right: var(--sidebar-width);
            padding: 90px 25px 30px;
            transition: all 0.3s ease;
        }

        /* Cards & Components */
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        /* Table Style */
        .custom-table-container {
            background: white;
            border-radius: 16px;
            overflow: hidden;
        }

        .table thead {
            background: #f1f5f9;
        }

        .table thead th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.025em;
            padding: 15px;
            border: none;
        }

        /* Mobile Responsive [cite: 118, 120] */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-right: 0;
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body>

    <nav class="navbar navbar-expand-lg fixed-top shadow-sm">
        <div class="container-fluid">
            <button class="btn d-lg-none me-2" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <a class="navbar-brand me-3" href="<?php echo e(route('dashboard')); ?>">
                <i class="fas fa-store-alt fa-lg"></i>
                <span><?php echo e(__('messages.app_name')); ?></span>
            </a>

            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="fas fa-globe"></i> <?php echo e(__('messages.language')); ?>

                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li><a class="dropdown-item <?php echo e(app()->getLocale() === 'en' ? 'active' : ''); ?>"
                                    href="<?php echo e(route('locale.switch', 'en')); ?>"><?php echo e(__('messages.english')); ?></a></li>
                            <li><a class="dropdown-item <?php echo e(app()->getLocale() === 'ar' ? 'active' : ''); ?>"
                                    href="<?php echo e(route('locale.switch', 'ar')); ?>"><?php echo e(__('messages.arabic')); ?></a></li>
                        </ul>
                    </li>
                    <?php if(session('user_name')): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#"
                                data-bs-toggle="dropdown">
                                <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 35px; height: 35px;">
                                    <?php echo e(substr(session('user_name'), 0, 1)); ?>

                                </div>
                                <span><?php echo e(session('user_name')); ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                <li><a class="dropdown-item" href="#"><i
                                            class="fas fa-user-cog me-2 text-muted"></i><?php echo e(__('messages.profile')); ?></a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i><?php echo e(__('messages.logout')); ?>

                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <aside class="sidebar" id="mainSidebar">
        <div class="px-4 mb-4">
            <small class="text-uppercase fw-bold text-muted"
                style="font-size: 0.7rem;"><?php echo e(__('messages.main_menu')); ?></small>
        </div>
        <nav class="nav flex-column">
            <a href="<?php echo e(route('dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                <i class="fas fa-th-large"></i> <?php echo e(__('messages.dashboard')); ?>

            </a>

            <div class="mt-4 px-4">
                <small class="text-uppercase fw-bold text-muted"
                    style="font-size: 0.7rem;"><?php echo e(__('messages.human_resources')); ?></small>
            </div>
            <a href="<?php echo e(route('hr.index')); ?>" class="nav-link <?php echo e(request()->routeIs('hr.index*') ? 'active' : ''); ?>">
                <i class="fas fa-users"></i> <?php echo e(__('messages.manage_employees')); ?>

            </a>
            <a href="<?php echo e(route('hr.structure')); ?>"
                class="nav-link <?php echo e(request()->routeIs('hr.structure*') ? 'active' : ''); ?>">
                <i class="fas fa-sitemap"></i> <?php echo e(__('messages.org_structure')); ?>

            </a>

            <div class="mt-4 px-4">
                <small class="text-uppercase fw-bold text-muted"
                    style="font-size: 0.7rem;"><?php echo e(__('messages.inventory')); ?></small>
            </div>
            <a href="<?php echo e(route('products.index')); ?>"
                class="nav-link <?php echo e(request()->routeIs('products.*') ? 'active' : ''); ?>">
                <i class="fas fa-boxes"></i> <?php echo e(__('messages.products')); ?>

            </a>
            <a href="<?php echo e(route('stores.index')); ?>"
                class="nav-link <?php echo e(request()->routeIs('stores.*') ? 'active' : ''); ?>">
                <i class="fas fa-store"></i> <?php echo e(__('messages.stores')); ?>

            </a>
            <a href="<?php echo e(route('warehouses.index')); ?>"
                class="nav-link <?php echo e(request()->routeIs('warehouses.*') ? 'active' : ''); ?>">
                <i class="fas fa-warehouse"></i> <?php echo e(__('messages.warehouses')); ?>

            </a>
            <a href="<?php echo e(route('customers.index')); ?>"
                class="nav-link <?php echo e(request()->routeIs('customers.*') ? 'active' : ''); ?>">
                <i class="fas fa-user-friends"></i> <?php echo e(__('messages.customers')); ?>

            </a>
            <a href="<?php echo e(route('marketing.index')); ?>"
                class="nav-link <?php echo e(request()->routeIs('marketing.*') ? 'active' : ''); ?>">
                <i class="fas fa-bullhorn"></i> <?php echo e(__('messages.marketing')); ?>

            </a>

        </nav>
    </aside>

    <main class="main-wrapper">
       
            <?php if(session('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i> <?php echo e(session('error')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
        <div class="container-fluid">

            <?php if(session('status')): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="fas fa-check-circle me-2"></i> <?php echo e(session('status')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function() {
            // Sidebar Toggle for Mobile
            $('#sidebarToggle').on('click', function() {
                $('#mainSidebar').toggleClass('show');
            });

            // Close sidebar when clicking outside on mobile
            $(document).on('click', function(e) {
                if (!$(e.target).closest('#mainSidebar, #sidebarToggle').length) {
                    $('#mainSidebar').removeClass('show');
                }
            });
        });
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html>
<?php /**PATH C:\Users\Firas\Desktop\AIU\AIU-WP2-PROJECT-hr-product-store\resources\views/layouts/app.blade.php ENDPATH**/ ?>