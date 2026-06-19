<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - CTE Visualisasi Data</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/app.js']); ?>
</head>
<body class="login-page">
    <main class="login-wrapper">
        <div class="login-card">
            <div class="mb-4 text-center">
                <div class="login-badge mx-auto mb-3">CTE</div>
                <h1 class="h4 fw-bold mb-1">Login Dashboard</h1>
                <p class="text-muted mb-0">Masuk untuk melihat visualisasi data penjualan.</p>
            </div>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger py-2">
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="<?php echo e(old('email')); ?>"
                        class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        placeholder="admin@cte.test"
                        required
                        autofocus
                    >
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        placeholder="password"
                        required
                    >
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>

            <div class="login-help mt-4">
                <div class="small text-muted">Akun default</div>
                <div class="small"><strong>Email:</strong> admin@cte.test</div>
                <div class="small"><strong>Password:</strong> password</div>
            </div>
        </div>
    </main>
</body>
</html>
<?php /**PATH /Users/shilvayasmine/Downloads/Paket_Tugas_Besar_CTE_Lengkap/cte-visualisasi-data/resources/views/auth/login.blade.php ENDPATH**/ ?>