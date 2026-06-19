<?php $__env->startSection('title', 'Data Penjualan'); ?>
<?php $__env->startSection('page_title', 'Data Penjualan'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-heading mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Data Penjualan</h1>
        <p class="text-muted mb-0">Daftar transaksi dari database MySQL. Data ini menjadi sumber query CTE pada dashboard.</p>
    </div>
</div>

<div class="filter-card mb-4">
    <form method="GET" action="<?php echo e(route('sales.index')); ?>" class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Dari Tanggal</label>
            <input type="date" name="date_from" class="form-control" value="<?php echo e($filters['date_from'] ?? ''); ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Sampai Tanggal</label>
            <input type="date" name="date_to" class="form-control" value="<?php echo e($filters['date_to'] ?? ''); ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Kategori</label>
            <select name="category_id" class="form-select">
                <option value="">Semua Kategori</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($category->id); ?>" <?php if((string) ($filters['category_id'] ?? '') === (string) $category->id): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill">Filter</button>
            <a href="<?php echo e(route('sales.index')); ?>" class="btn btn-outline-secondary flex-fill">Reset</a>
        </div>
    </form>
</div>

<div class="chart-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Customer</th>
                    <th>Produk</th>
                    <th>Metode</th>
                    <th class="text-end">Qty</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $totalQuantity = $sale->details->sum('quantity');
                        $totalRevenue = $sale->details->sum('subtotal');
                        $productNames = $sale->details
                            ->map(fn ($detail) => $detail->product?->name)
                            ->filter()
                            ->unique()
                            ->take(3)
                            ->implode(', ');
                    ?>
                    <tr>
                        <td class="fw-semibold"><?php echo e($sale->invoice_number); ?></td>
                        <td><?php echo e($sale->sale_date->format('d M Y')); ?></td>
                        <td><?php echo e($sale->customer_name); ?></td>
                        <td><?php echo e($productNames); ?></td>
                        <td><span class="badge text-bg-light"><?php echo e($sale->payment_method); ?></span></td>
                        <td class="text-end"><?php echo e(number_format($totalQuantity, 0, ',', '.')); ?></td>
                        <td class="text-end">Rp<?php echo e(number_format($totalRevenue, 0, ',', '.')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Data penjualan tidak ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        <?php echo e($sales->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/shilvayasmine/Downloads/Paket_Tugas_Besar_CTE_Lengkap/cte-visualisasi-data/resources/views/sales/index.blade.php ENDPATH**/ ?>