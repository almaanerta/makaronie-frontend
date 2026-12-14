
@extends('admin.layout')

@section('page-title', 'Manajemen Pesanan')

@push('styles')
<style>
    .orders-card {
        background: #fff;
        border: 1px solid #f0e2d7;
        border-radius: 18px;
        padding: 25px;
        box-shadow: 0 4px 15px rgba(67, 41, 31, 0.05);
    }

    .orders-header {
        margin-bottom: 24px;
    }

    .orders-header h2 {
        color: #43291f;
        font-size: 22px;
        margin-bottom: 5px;
    }

    .orders-header p {
        color: #927c70;
        font-size: 14px;
    }

    .orders-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .orders-table {
        width: 100%;
        min-width: 950px;
        border-collapse: collapse;
    }

    .orders-table th {
        background: #fff7f0;
        color: #765344;
        font-size: 13px;
        font-weight: 700;
        text-align: left;
        padding: 16px 14px;
        border-bottom: 1px solid #eadbd0;
        white-space: nowrap;
    }

    .orders-table td {
        color: #51392e;
        font-size: 14px;
        padding: 17px 14px;
        border-bottom: 1px solid #f1e8e1;
        vertical-align: middle;
    }

    .orders-table tbody tr:hover {
        background: #fffaf6;
    }

    .order-code {
        color: #d64e25;
        font-weight: 700;
        white-space: nowrap;
    }

    .order-total {
        font-weight: 700;
        white-space: nowrap;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-pending {
        background: #fff2d9;
        color: #a66a08;
    }

    .status-paid {
        background: #e2f5e8;
        color: #258044;
    }

    .status-cancelled,
    .status-failed {
        background: #fde7e5;
        color: #bb3930;
    }

    .status-not-shipped {
        background: #fff0e4;
        color: #c15b24;
    }

    .status-packed {
        background: #e9e7ff;
        color: #6554b5;
    }

    .status-shipped {
        background: #e3f0ff;
        color: #2871b5;
    }

    .status-delivered {
        background: #e2f5e8;
        color: #258044;
    }

    .detail-link {
        display: inline-block;
        background: #d64e25;
        color: #fff !important;
        text-decoration: none;
        padding: 8px 15px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        transition: .2s;
        white-space: nowrap;
    }

    .detail-link:hover {
        background: #a93c1d;
    }

    .empty-orders {
        padding: 35px;
        text-align: center;
        color: #927c70;
    }

    @media (max-width: 768px) {
        .orders-card {
            padding: 16px;
        }
    }
</style>
@endpush

@section('content')
<div class="orders-card">

    <div class="orders-header">
        <h2>Daftar Pesanan</h2>
        <p>Pantau pesanan pelanggan Makaronie.</p>
    </div>

    @if(isset($orders['data']) && count($orders['data']) > 0)

        <div class="orders-table-wrapper">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status Pembayaran</th>
                        <th>Status Pengiriman</th>
                        <th>Detail</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($orders['data'] as $index => $order)
                        @php
                            $paymentStatus = $order['status'] ?? 'pending';
                            $shippingStatus = $order['shipping_status'] ?? 'not_shipped';

                            $paymentLabels = [
                                'pending' => 'Menunggu Pembayaran',
                                'paid' => 'Sudah Dibayar',
                                'cancelled' => 'Dibatalkan',
                                'failed' => 'Gagal',
                            ];

                            $shippingLabels = [
                                'not_shipped' => 'Belum Dikirim',
                                'packed' => 'Sedang Dikemas',
                                'shipped' => 'Sedang Dikirim',
                                'delivered' => 'Diterima',
                            ];
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td class="order-code">
                                {{ $order['order_number'] ?? '#'.($order['id'] ?? '-') }}
                            </td>

                            <td>
                                {{ $order['user']['name'] ?? $order['recipient_name'] ?? '-' }}
                            </td>

                            <td class="order-total">
                                Rp{{ number_format($order['total'] ?? 0, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="status-badge status-{{ $paymentStatus }}">
                                    {{ $paymentLabels[$paymentStatus] ?? ucfirst(str_replace('_', ' ', $paymentStatus)) }}
                                </span>
                            </td>

                            <td>
                                <span class="status-badge status-{{ str_replace('_', '-', $shippingStatus) }}">
                                    {{ $shippingLabels[$shippingStatus] ?? ucfirst(str_replace('_', ' ', $shippingStatus)) }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('admin.orders.show', $order['id']) }}"
                                   class="detail-link">
                                    Lihat
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @else
        <div class="empty-orders">
            Belum ada data pesanan.
        </div>
    @endif

</div>
@endsection