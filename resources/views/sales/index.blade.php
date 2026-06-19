@extends('layouts.app')

@section('title', 'Data Penjualan')
@section('page_title', 'Data Penjualan')

@section('content')
<div class="page-heading mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Data Penjualan</h1>
        <p class="text-muted mb-0">Daftar transaksi dari database MySQL. Data ini menjadi sumber query CTE pada dashboard.</p>
    </div>
</div>

<div class="filter-card mb-4">
    <form method="GET" action="{{ route('sales.index') }}" class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Dari Tanggal</label>
            <input type="date" name="date_from" class="form-control" value="{{ $filters['date_from'] ?? '' }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Sampai Tanggal</label>
            <input type="date" name="date_to" class="form-control" value="{{ $filters['date_to'] ?? '' }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Kategori</label>
            <select name="category_id" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill">Filter</button>
            <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary flex-fill">Reset</a>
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
                @forelse ($sales as $sale)
                    @php
                        $totalQuantity = $sale->details->sum('quantity');
                        $totalRevenue = $sale->details->sum('subtotal');
                        $productNames = $sale->details
                            ->map(fn ($detail) => $detail->product?->name)
                            ->filter()
                            ->unique()
                            ->take(3)
                            ->implode(', ');
                    @endphp
                    <tr>
                        <td class="fw-semibold">{{ $sale->invoice_number }}</td>
                        <td>{{ $sale->sale_date->format('d M Y') }}</td>
                        <td>{{ $sale->customer_name }}</td>
                        <td>{{ $productNames }}</td>
                        <td><span class="badge text-bg-light">{{ $sale->payment_method }}</span></td>
                        <td class="text-end">{{ number_format($totalQuantity, 0, ',', '.') }}</td>
                        <td class="text-end">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Data penjualan tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $sales->links() }}
    </div>
</div>
@endsection
