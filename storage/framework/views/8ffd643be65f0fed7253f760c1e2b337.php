<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', config('app.name')); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/app.js']); ?>
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <div class="sidebar-brand">
                <div class="brand-mark">CTE</div>
                <div>
                    <div class="fw-bold">CTE Sales</div>
                    <div class="small text-white-50">Visualisasi Data</div>
                </div>
            </div>

            <nav class="sidebar-menu">
                <a href="<?php echo e(route('dashboard.index')); ?>" class="sidebar-link <?php if(request()->routeIs('dashboard.index')): ?> active <?php endif; ?>">Dashboard</a>
                <a href="<?php echo e(route('sales.index')); ?>" class="sidebar-link <?php if(request()->routeIs('sales.index')): ?> active <?php endif; ?>">Data Penjualan</a>
                <a href="<?php echo e(route('about.index')); ?>" class="sidebar-link <?php if(request()->routeIs('about.index')): ?> active <?php endif; ?>">Tentang Project</a>
                <form method="POST" action="<?php echo e(route('logout')); ?>" class="mt-2">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="sidebar-link sidebar-button">Logout</button>
                </form>
            </nav>
        </aside>

        <div class="main-area">
            <nav class="navbar navbar-expand-lg bg-white border-bottom topbar">
                <div class="container-fluid px-4">
                    <div>
                        <div class="fw-semibold"><?php echo $__env->yieldContent('page_title', 'Dashboard'); ?></div>
                        <div class="small text-muted">Grafik dan Visualisasi Data</div>
                    </div>
                    <div class="ms-auto text-end">
                        <div class="small text-muted">Login sebagai</div>
                        <div class="fw-semibold"><?php echo e(auth()->user()->name ?? 'User'); ?></div>
                    </div>
                </div>
            </nav>

            <main class="content-area">
                <?php echo $__env->yieldContent('content'); ?>
            </main>

            <footer class="footer-note">
                Kelompok: Mohammad Ardiansyah Rizki Dermawan dan Andi Pratama Kurniawan
            </footer>
        </div>
    </div>
</body>
</html>
<?php /**PATH /Users/shilvayasmine/Downloads/Paket_Tugas_Besar_CTE_Lengkap/cte-visualisasi-data/resources/views/layouts/app.blade.php ENDPATH**/ ?>