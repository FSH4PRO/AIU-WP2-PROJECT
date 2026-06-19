<?php $__env->startSection('title', __('messages.login_title')); ?>

<?php $__env->startSection('content'); ?>
    <style>
        /* ستايل خاص بصفحة تسجيل الدخول */
        body {
            background: linear-gradient(135deg, #003366 0%, #4e73df 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            font-family: 'Cairo', sans-serif;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            width: 100%;
            max-width: 450px;
            padding: 40px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h1 {
            color: #003366;
            font-weight: 800;
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .login-header p {
            color: #6c757d;
            font-size: 0.9rem;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #ddd;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.1);
        }

        .btn-login {
            background: linear-gradient(to right, #003366, #4e73df);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 10px;
            font-weight: 700;
            width: 100%;
            margin-top: 15px;
            transition: 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(78, 115, 223, 0.4);
            color: white;
        }

        .brand-logo {
            width: 80px;
            height: 80px;
            background: #f8f9fc;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: #003366;
            font-size: 2rem;
            border: 2px solid #4e73df;
        }
    </style>

    <div class="login-container">
        <div class="login-header">
            <div class="brand-logo shadow-sm">
                <i class="fas fa-store-alt"></i>
            </div>
            <h1><?php echo e(__('messages.login_heading')); ?></h1>
            <p><?php echo e(__('messages.login_subtitle')); ?></p>
        </div>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger border-0 small py-2 mb-3">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('login.post')); ?>">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label class="form-label fw-bold small text-dark"><?php echo e(__('messages.username_label')); ?></label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                    <input name="username" type="text" class="form-control border-start-0" value="<?php echo e(old('username')); ?>"
                        placeholder="<?php echo e(__('messages.username_placeholder')); ?>" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold small text-dark"><?php echo e(__('messages.password_label')); ?></label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                    <input name="password" type="password" class="form-control border-start-0"
                        placeholder="<?php echo e(__('messages.password_placeholder')); ?>" required>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember">
                    <label class="form-check-label small" for="remember"><?php echo e(__('messages.remember_me')); ?></label>
                </div>
                <a href="#" class="small text-decoration-none text-primary"><?php echo e(__('messages.forgot_password')); ?></a>
            </div>

            <button type="submit" class="btn btn-login shadow-sm">
                <?php echo e(__('messages.login_button')); ?> <i class="fas fa-arrow-left ms-2"></i>
            </button>
        </form>

        <div class="mt-4 text-center">
            <p class="small text-muted"><?php echo e(__('messages.login_footer')); ?></p>
            <div class="mt-3">
                <a href="<?php echo e(route('locale.switch', 'en')); ?>"
                    class="btn btn-outline-primary btn-sm me-2"><?php echo e(__('messages.english')); ?></a>
                <a href="<?php echo e(route('locale.switch', 'ar')); ?>"
                    class="btn btn-outline-secondary btn-sm"><?php echo e(__('messages.arabic')); ?></a>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Firas\Desktop\AIU\AIU-WP2-PROJECT-hr-product-store\resources\views/auth/login.blade.php ENDPATH**/ ?>