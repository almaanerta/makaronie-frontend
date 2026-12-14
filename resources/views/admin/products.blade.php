
@extends('admin.layout')

@section('page-title', 'Manajemen Produk')

@push('styles')
<style>
    .product-card {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 3px 12px rgba(67, 41, 31, 0.06);
        border: 1px solid #f0e4dc;
    }

    .product-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
    }

    .product-header h2 {
        color: #43291f;
        font-size: 21px;
        margin-bottom: 5px;
    }

    .product-header p {
        color: #8b756b;
        font-size: 14px;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .product-table {
        width: 100%;
        min-width: 750px;
        border-collapse: collapse;
        text-align: left;
    }

    .product-table th {
        background: #fff3e9;
        color: #704638;
        padding: 16px 18px;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
    }

    .product-table td {
        padding: 17px 18px;
        border-bottom: 1px solid #f1e8e2;
        color: #59443b;
        font-size: 14px;
        white-space: nowrap;
    }

    .product-table tbody tr:hover {
        background: #fffaf6;
    }

    .product-table th:first-child,
    .product-table td:first-child {
        text-align: center;
        width: 55px;
    }

    .product-table .number-column {
        text-align: right;
    }

    .product-name {
        color: #43291f;
        font-weight: 600;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-success {
        background: #e5f5e9;
        color: #278344;
    }

    .status-danger {
        background: #fde8e5;
        color: #c0392b;
    }

    .empty-product {
        text-align: center;
        padding: 35px;
        color: #8b756b;
    }

    @media (max-width: 600px) {
        .product-card {
            padding: 16px;
        }

        .product-header h2 {
            font-size: 19px;
        }
    }
</style>
@endpush

@section('content')
<div class="product-card">
    <div class="product-header">
        <div>
            <h2>Daftar Produk</h2>
            <p>Kelola produk Makaronie.</p>
        </div>
    </div>

    @if(isset($products['data']) && count($products['data']) > 0)
        <div class="table-responsive">
            <table class="product-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th class="number-column">Harga</th>
                        <th class="number-column">Berat</th>
                        <th class="number-column">Total Stok</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($products['data'] as $index => $product)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td class="product-name">
                                {{ $product['name'] ?? '-' }}
                            </td>

                            <td>
                                {{ $product['category']['name'] ?? '-' }}
                            </td>

                            <td class="number-column">
                                Rp{{ number_format($product['price'] ?? 0, 0, ',', '.') }}
                            </td>

                            <td class="number-column">
                                {{ $product['weight'] ?? '-' }}
                                @if(isset($product['weight']))
                                    g
                                @endif
                            </td>

                            <td class="number-column">
                                {{ $product['total_stock'] ?? 0 }}
                            </td>

                            <td>
                                @if($product['is_active'] ?? false)
                                    <span class="status-badge status-success">Aktif</span>
                                @else
                                    <span class="status-badge status-danger">Nonaktif</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty-product">
            Belum ada data produk.
        </div>
    @endif
</div>
@endsection
