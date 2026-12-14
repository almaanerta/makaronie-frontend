
@extends('admin.layout')

@section('title', 'Dashboard Admin - Makaronie')
@section('page-title', 'Dashboard Admin')

@push('styles')
<style>
    .dashboard-container {
        width: 100%;
    }

    .welcome-section {
        margin-bottom: 25px;
    }

    .welcome-section h1 {
        font-size: 25px;
        color: #43291f;
        margin-bottom: 6px;
    }

    .welcome-section p {
        color: #8a7568;
        font-size: 14px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        padding: 23px;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(67, 41, 31, .05);
        border-left: 5px solid #D94D27;
    }

    .stat-card:nth-child(2) {
        border-left-color: #E99A3C;
    }

    .stat-card:nth-child(3) {
        border-left-color: #d9a441;
    }

    .stat-card:nth-child(4) {
        border-left-color: #5b9b70;
    }

    .stat-card p {
        color: #8a7568;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .stat-card h2 {
        color: #43291f;
        font-size: 29px;
        font-weight: bold;
    }

    .dashboard-section {
        background: white;
        padding: 23px;
        border-radius: 15px;
        margin-bottom: 25px;
        box-shadow: 0 4px 15px rgba(67, 41, 31, .05);
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .section-header h2 {
        font-size: 18px;
        color: #43291f;
    }

    .section-header span {
        font-size: 12px;
        color: #D94D27;
        background: #fff0e8;
        padding: 7px 12px;
        border-radius: 20px;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .dashboard-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 550px;
    }

    .dashboard-table thead {
        background: #fff0e8;
    }

    .dashboard-table th {
        color: #D94D27;
        font-size: 13px;
        font-weight: bold;
        text-align: left;
        padding: 15px;
        white-space: nowrap;
    }

    .dashboard-table td {
        padding: 15px;
        font-size: 13px;
        color: #5e4a40;
        border-bottom: 1px solid #f2e8df;
    }

    .dashboard-table tbody tr:hover {
        background: #fffaf6;
    }

    .dashboard-table tbody tr:last-child td {
        border-bottom: none;
    }

    .product-name {
        font-weight: bold;
        color: #43291f;
    }

    .price {
        font-weight: bold;
        color: #D94D27;
        white-space: nowrap;
    }

    .status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
        background: #fff0d9;
        color: #a66a13;
    }

    .status.completed,
    .status.delivered {
        background: #e2f4e7;
        color: #39834f;
    }

    .status.cancelled,
    .status.failed {
        background: #ffe5e2;
        color: #bd4337;
    }

    .empty-data {
        text-align: center;
        color: #999;
        padding: 30px !important;
    }

    @media (max-width: 1100px) {
        .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .stats-grid {
            gap: 12px;
        }

        .stat-card {
            padding: 16px;
        }

        .stat-card h2 {
            font-size: 23px;
        }

        .dashboard-section {
            padding: 15px;
        }

        .welcome-section h1 {
            font-size: 21px;
        }
    }
</style>
@endpush

@section('content')
<div class="dashboard-container">

    <div class="welcome-section">
        <h1>Selamat Datang, Admin!</h1>
        <p>Berikut ringkasan aktivitas toko Makaronie hari ini.</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <p>Total Produk</p>
            <h2>{{ $products->count() }}</h2>
        </div>

        <div class="stat-card">
            <p>Total Pesanan</p>
            <h2>{{ $orders->count() }}</h2>
        </div>

        <div class="stat-card">
            <p>Pesanan Pending</p>
            <h2>{{ $orders->where('status', 'pending')->count() }}</h2>
        </div>

        <div class="stat-card">
            <p>Pesanan Selesai</p>
            <h2>{{ $orders->where('status', 'completed')->count() }}</h2>
        </div>
    </div>

    <div class="dashboard-section">
        <div class="section-header">
            <h2>Daftar Produk</h2>
            <span>{{ $products->count() }} Produk</span>
        </div>

        <div class="table-responsive">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td class="product-name">
                                {{ data_get($product, 'name', '-') }}
                            </td>
                            <td>
                                {{ data_get($product, 'category.name', data_get($product, 'category', '-')) }}
                            </td>
                            <td class="price">
                                Rp{{ number_format((float) data_get($product, 'price', 0), 0, ',', '.') }}
                            </td>
                            <td>{{ data_get($product, 'stock', '-') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-data">Belum ada produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="dashboard-section">
        <div class="section-header">
            <h2>Pesanan Terbaru</h2>
            <span>{{ $orders->count() }} Pesanan</span>
        </div>

        <div class="table-responsive">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders->sortByDesc('id')->take(6) as $order)
                        @php
                            $status = data_get($order, 'status', 'pending');
                        @endphp
                        <tr>
                            <td class="product-name">
                                #{{ data_get($order, 'id', '-') }}
                            </td>
                            <td>{{ data_get($order, 'user.name', '-') }}</td>
                            <td class="price">
                                Rp{{ number_format((float) data_get($order, 'total_price', 0), 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="status {{ $status }}">
                                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-data">Belum ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
