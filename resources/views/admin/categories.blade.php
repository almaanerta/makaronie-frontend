
@extends('admin.layout')

@section('page-title', 'Manajemen Kategori')

@push('styles')
<style>
    .category-card {
        background: #fff;
        border: 1px solid #f0e4dc;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 3px 12px rgba(67, 41, 31, 0.06);
    }

    .category-header {
        margin-bottom: 22px;
    }

    .category-header h2 {
        color: #43291f;
        font-size: 21px;
        margin-bottom: 5px;
    }

    .category-header p {
        color: #8b756b;
        font-size: 14px;
    }

    .category-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .category-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .category-table th {
        background: #fff3e9;
        color: #704638;
        padding: 16px 20px;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
    }

    .category-table td {
        padding: 17px 20px;
        border-bottom: 1px solid #f1e8e2;
        color: #59443b;
        font-size: 14px;
    }

    .category-table tbody tr:hover {
        background: #fffaf6;
    }

    .category-table th:first-child,
    .category-table td:first-child {
        width: 70px;
        text-align: center;
    }

    .category-name {
        font-weight: 600;
        color: #43291f !important;
    }

    .product-count {
        display: inline-block;
        min-width: 35px;
        padding: 5px 10px;
        border-radius: 20px;
        background: #fff0e4;
        color: #c4512c;
        font-weight: 600;
        text-align: center;
    }

    .empty-category {
        padding: 35px;
        text-align: center;
        color: #8b756b;
    }

    @media (max-width: 600px) {
        .category-card {
            padding: 16px;
        }

        .category-header h2 {
            font-size: 19px;
        }
    }
</style>
@endpush

@section('content')
<div class="category-card">
    <div class="category-header">
        <h2>Daftar Kategori</h2>
        <p>Kelola kategori produk Makaronie.</p>
    </div>

    @if(isset($categories) && count($categories) > 0)
        <div class="category-table-wrapper">
            <table class="category-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kategori</th>
                        <th>Jumlah Produk</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($categories as $index => $category)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td class="category-name">
                                {{ $category['name'] ?? '-' }}
                            </td>

                            <td>
                                <span class="product-count">
                                    {{ $category['products_count'] ?? 0 }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty-category">
            Belum ada data kategori.
        </div>
    @endif
</div>
@endsection
