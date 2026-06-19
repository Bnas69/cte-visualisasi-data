<?php $__env->startSection('title', 'Tentang Project'); ?>
<?php $__env->startSection('page_title', 'Tentang Project'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-heading mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Tentang Project</h1>
        <p class="text-muted mb-0">Ringkasan project tugas besar dan alasan penggunaan CTE pada visualisasi data.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-7">
        <div class="chart-card">
            <h2 class="h5 fw-bold mb-3">Implementasi Common Table Expression (CTE) untuk Visualisasi Data Penjualan Berbasis Web</h2>
            <dl class="info-list mb-0">
                <dt>Mata Kuliah</dt>
                <dd>Grafik dan Visualisasi Data</dd>
                <dt>Dosen Pengampu</dt>
                <dd>Irfan Nurdiansyah, S.Kom., M.Kom.</dd>
                <dt>Anggota Kelompok</dt>
                <dd>Mohammad Ardiansyah Rizki Dermawan - 411232037</dd>
                <dd>Andi Pratama Kurniawan - 411232015</dd>
            </dl>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="chart-card h-100">
            <h2 class="h6 fw-bold mb-3">Tech Stack</h2>
            <div class="stack-list">
                <span>Laravel 13</span>
                <span>PHP 8.4</span>
                <span>MySQL</span>
                <span>Blade</span>
                <span>Bootstrap 5</span>
                <span>Chart.js</span>
                <span>Vite</span>
                <span>Session Auth</span>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="chart-card h-100">
            <h2 class="h6 fw-bold mb-2">Penjelasan Singkat CTE</h2>
            <p class="text-muted mb-0">Common Table Expression adalah query sementara yang dibuat dengan keyword <code>WITH</code>. Pada project ini, CTE dipakai untuk merapikan proses agregasi transaksi sebelum hasilnya dikirim ke dashboard.</p>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="chart-card h-100">
            <h2 class="h6 fw-bold mb-2">Manfaat Visualisasi Data</h2>
            <p class="text-muted mb-0">Visualisasi membantu membaca pola penjualan, kategori yang paling banyak menghasilkan pendapatan, produk terlaris, dan kebiasaan metode pembayaran dengan lebih cepat dibanding membaca tabel mentah.</p>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/shilvayasmine/Downloads/Paket_Tugas_Besar_CTE_Lengkap/cte-visualisasi-data/resources/views/about/index.blade.php ENDPATH**/ ?>