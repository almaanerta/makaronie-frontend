
@extends('admin.layout')

@section('page-title', 'Detail Pesanan')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h2>Detail Pesanan #{{ $order['id'] ?? '-' }}</h2>
            <p>Informasi lengkap pesanan pelanggan.</p>
        </div>

        <a href="{{ route('admin.orders.index') }}" class="small-btn">
            Kembali
        </a>
    </div>

    <div class="order-detail-grid">
        <div>
            <h3>Informasi Pelanggan</h3>
            <p><strong>Nama:</strong> {{ $order['user']['name'] ?? '-' }}</p>
            <p><strong>Email:</strong> {{ $order['user']['email'] ?? '-' }}</p>
        </div>

        <div>
            <h3>Informasi Pesanan</h3>
            <p><strong>Tanggal:</strong> {{ $order['created_at'] ?? '-' }}</p>
            <p><strong>Status:</strong> {{ $order['status'] ?? '-' }}</p>
            <p><strong>Pengiriman:</strong> {{ $order['shipping_status'] ?? '-' }}</p>
            <p><strong>Total:</strong>
               Rp{{ number_format($order['total'] ?? 0, 0, ',', '.') }}
            </p>
        </div>
    </div>

    <hr>

    <h3>Daftar Produk yang Dipesan</h3>

    @if(!empty($order['items']))
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order['items'] as $item)
                        <tr>
                            <td>{{ $item['product_name'] ?? $item['product']['name'] ?? '-' }}</td>
                            <td>{{ $item['quantity'] ?? 0 }}</td>
                            <td>
                                Rp{{ number_format($item['price'] ?? 0, 0, ',', '.') }}
                            </td>
                            <td>
                                Rp{{ number_format($item['subtotal'] ?? (($item['price'] ?? 0) * ($item['quantity'] ?? 0)), 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p>Tidak ada detail produk.</p>
    @endif

    <hr>

    <h3>Informasi Pengiriman</h3>

    <form action="{{ route('admin.orders.updateShipping', $order['id']) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Status Pengiriman</label>
            <select name="shipping_status" required>
                @foreach([
                    'not_shipped' => 'Belum Diproses',
                    'packed' => 'Dikemas',
                    'shipped' => 'Dikirim',
                    'delivered' => 'Diterima'
                ] as $value => $label)
                    <option value="{{ $value }}"
                        {{ ($order['shipping_status'] ?? '') === $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Nomor Resi</label>
            <input type="text"
                   name="tracking_number"
                   value="{{ $order['tracking_number'] ?? '' }}"
                   placeholder="Masukkan nomor resi">
        </div>

        <button type="submit" class="primary-btn">
            Simpan Perubahan
        </button>
    </form>
</div>
@endsection
