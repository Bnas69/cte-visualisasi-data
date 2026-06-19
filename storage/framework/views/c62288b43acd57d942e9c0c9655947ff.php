<?php $__env->startSection('title', 'Dashboard CTE Visualisasi Data'); ?>
<?php $__env->startSection('page_title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $summary = $dashboard['summary'];
?>

<div class="page-heading mb-4">
    <div>
        <span class="badge text-bg-primary-subtle text-primary border border-primary-subtle mb-2">Common Table Expression</span>
        <h1 class="h3 fw-bold mb-1">Implementasi CTE untuk Visualisasi Data Penjualan Berbasis Web</h1>
        <p class="text-muted mb-0">Data dari MySQL diolah dengan query <code>WITH</code>, lalu divisualisasikan menggunakan Chart.js.</p>
    </div>
</div>

<?php if($dbError): ?>
    <div class="alert alert-warning border-warning-subtle">
        <strong>Database belum siap.</strong> Jalankan <code>php artisan migrate --seed</code> setelah mengatur file <code>.env</code>.
        <div class="small mt-2">Detail teknis: <?php echo e($dbError); ?></div>
    </div>
<?php endif; ?>

<div class="info-panel mb-4">
    <div class="row g-3">
        <div class="col-md-6 col-xl-3">
            <div class="small text-muted">Mata Kuliah</div>
            <div class="fw-semibold">Grafik dan Visualisasi Data</div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="small text-muted">Dosen Pengampu</div>
            <div class="fw-semibold">Irfan Nurdiansyah, S.Kom., M.Kom.</div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="small text-muted">Anggota 1</div>
            <div class="fw-semibold">Mohammad Ardiansyah Rizki Dermawan</div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="small text-muted">Anggota 2</div>
            <div class="fw-semibold">Andi Pratama Kurniawan</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="metric-card metric-blue">
            <div class="metric-label">Total Transaksi</div>
            <div class="metric-value"><?php echo e(number_format($summary['total_transactions'], 0, ',', '.')); ?></div>
            <div class="metric-caption">Invoice penjualan</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="metric-card metric-navy">
            <div class="metric-label">Total Pendapatan</div>
            <div class="metric-value">Rp<?php echo e(number_format($summary['total_revenue'], 0, ',', '.')); ?></div>
            <div class="metric-caption">Hasil CTE summary</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="metric-card metric-slate">
            <div class="metric-label">Produk Terjual</div>
            <div class="metric-value"><?php echo e(number_format($summary['total_items_sold'], 0, ',', '.')); ?></div>
            <div class="metric-caption">Akumulasi quantity</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="metric-card metric-gray">
            <div class="metric-label">Rata-rata Transaksi</div>
            <div class="metric-value">Rp<?php echo e(number_format($summary['average_transaction'], 0, ',', '.')); ?></div>
            <div class="metric-caption">Rata-rata invoice</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-6">
        <div class="chart-card">
            <div class="card-title-row">
                <div>
                    <h2 class="h6 fw-bold mb-1">Tren Penjualan Bulanan</h2>
                    <p class="small text-muted mb-0">Total pendapatan per bulan.</p>
                </div>
                <span class="badge text-bg-light">Line</span>
            </div>
            <canvas id="monthlyTrendChart" height="145"></canvas>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="chart-card">
            <div class="card-title-row">
                <div>
                    <h2 class="h6 fw-bold mb-1">Penjualan Berdasarkan Kategori</h2>
                    <p class="small text-muted mb-0">Total pendapatan tiap kategori.</p>
                </div>
                <span class="badge text-bg-light">Bar</span>
            </div>
            <canvas id="categorySalesChart" height="145"></canvas>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="chart-card">
            <div class="card-title-row">
                <div>
                    <h2 class="h6 fw-bold mb-1">Distribusi Metode Pembayaran</h2>
                    <p class="small text-muted mb-0">Jumlah transaksi berdasarkan metode pembayaran.</p>
                </div>
                <span class="badge text-bg-light">Doughnut</span>
            </div>
            <canvas id="paymentMethodChart" height="165"></canvas>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="chart-card">
            <div class="card-title-row">
                <div>
                    <h2 class="h6 fw-bold mb-1">Top Produk Terlaris</h2>
                    <p class="small text-muted mb-0">Ranking produk berdasarkan quantity.</p>
                </div>
                <span class="badge text-bg-light">Horizontal bar</span>
            </div>
            <canvas id="topProductsChart" height="165"></canvas>
        </div>
    </div>
</div>

<div class="row g-4 mt-1">
    <div class="col-xl-7">
        <div class="chart-card">
            <h2 class="h6 fw-bold mb-3">Tabel Ringkasan Kategori</h2>
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th class="text-end">Qty</th>
                            <th class="text-end">Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $dashboard['category_sales']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($row['category_name']); ?></td>
                                <td class="text-end"><?php echo e(number_format($row['total_quantity'], 0, ',', '.')); ?></td>
                                <td class="text-end">Rp<?php echo e(number_format($row['total_revenue'], 0, ',', '.')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted">Data belum tersedia.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="chart-card h-100">
            <h2 class="h6 fw-bold mb-2">CTE yang Digunakan</h2>
            <p class="small text-muted">Dashboard memakai CTE untuk merangkum transaksi terlebih dahulu, lalu hasilnya dipakai oleh KPI dan grafik.</p>
            <pre class="code-block mb-0"><code>WITH sales_summary AS (
    SELECT s.id AS sale_id,
           SUM(sd.subtotal) AS transaction_total,
           SUM(sd.quantity) AS total_items
    FROM sales s
    JOIN sale_details sd ON sd.sale_id = s.id
    GROUP BY s.id
)
SELECT COUNT(sale_id),
       SUM(transaction_total),
       AVG(transaction_total)
FROM sales_summary;</code></pre>
        </div>
    </div>
</div>

<script>
    window.dashboardData = <?php echo json_encode($dashboard, 15, 512) ?>;
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/shilvayasmine/Downloads/Paket_Tugas_Besar_CTE_Lengkap/cte-visualisasi-data/resources/views/dashboard/index.blade.php ENDPATH**/ ?>