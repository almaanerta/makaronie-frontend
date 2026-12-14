
@extends('admin.layout')

@section('page-title', 'Manajemen Pembayaran')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h2>Daftar Pembayaran</h2>
            <p>Pantau transaksi pembayaran pelanggan.</p>
        </div>
    </div>

    @if(isset($payments['data']) && count($payments['data']) > 0)
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Pembayaran</th>
                        <th>ID Pesanan</th>
                        <th>Metode</th>
                        <th>Jumlah</th>
                        <th>Status Transaksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments['data'] as $index => $payment)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $payment['id'] ?? '-' }}</td>
                            <td>{{ $payment['order_id'] ?? '-' }}</td>
                            <td>{{ $payment['payment_type'] ?? $payment['method'] ?? '-' }}</td>
                            <td>
                                Rp{{ number_format($payment['gross_amount'] ?? $payment['amount'] ?? 0, 0, ',', '.') }}
                            </td>
                            <td>
                                {{ $payment['transaction_status'] ?? '-' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p>Belum ada data pembayaran.</p>
    @endif
</div>
@endsection
