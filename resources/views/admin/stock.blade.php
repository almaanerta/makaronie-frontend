
@extends('admin.layout')

@section('page-title', 'Harga dan Stok Produk')

@push('styles')
<style>
    .stock-card {
        background: #fff;
        border: 1px solid #f0e4dc;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 3px 12px rgba(67, 41, 31, 0.06);
    }

    .stock-header {
        margin-bottom: 22px;
    }

    .stock-header h2 {
        color: #43291f;
        font-size: 21px;
        margin-bottom: 5px;
    }

    .stock-header p {
        color: #8b756b;
        font-size: 14px;
    }

    .stock-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .stock-table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
        text-align: left;
    }

    .stock-table th {
        background: #fff3e9;
        color: #704638;
        padding: 16px 20px;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
    }

    .stock-table td {
        padding: 17px 20px;
        border-bottom: 1px solid #f1e8e2;
        color: #59443b;
        font-size: 14px;
    }

    .stock-table tbody tr:hover {
        background: #fffaf6;
    }

    .stock-table th:first-child,
    .stock-table td:first-child {
        width: 65px;
        text-align: center;
    }

    .stock-table .number-column {
        text-align: right;
    }

    .stock-product-name {
        color: #43291f !important;
        font-weight: 600;
        white-space: nowrap;
    }

    .stock-badge {
        display: inline-block;
        padding: 6px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .stock-available {
        background: #e5f5e9;
        color: #278344;
    }

    .stock-warning {
        background: #fff1d6;
        color: #a66b00;
    }

    .stock-empty {
        background: #fde8e5;
        color: #c0392b;
    }

    .stock-empty-message {
        padding: 35px;
        text-align: center;
        color: #8b756b;
    }

    @media (max-width: 600px) {
        .stock-card {
            padding: 16px;
        }

        .stock-header h2 {
            font-size: 19px;
        }
    }
</style>
@endpush

@section('content')
<div class="stock-card">
    <div class="stock-header">
        <h2>Harga dan Stok Produk</h2>
        <p>Pantau harga dan persediaan produk Makaronie.</p>
    </div>

    @if(isset($products['data']) && count($products['data']) > 0)
        <div class="stock-table-wrapper">
            <table class="stock-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Produk</th>
                        <th class="number-column">Harga</th>
                        <th class="number-column">Total Stok</th>
                        <th>Status Stok</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($products['data'] as $index => $product)
                        @php
                            $stock = (int) ($product['total_stock'] ?? 0);
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td class="stock-product-name">
                                {{ $product['name'] ?? '-' }}
                            </td>

                            <td class="number-column">
                                Rp{{ number_format($product['price'] ?? 0, 0, ',', '.') }}
                            </td>

                            <td class="number-column">
                                {{ $stock }}
                            </td>

                            <td>
                                @if($stock <= 0)
                                    <span class="stock-badge stock-empty">
                                        Habis
                                    </span>
                                @elseif($stock < 10)
                                    <span class="stock-badge stock-warning">
                                        Stok Menipis
                                    </span>
                                @else
                                    <span class="stock-badge stock-available">
                                        Tersedia
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="stock-empty-message">
            Belum ada data produk.
        </div>
    @endif
</div>
@endsection
