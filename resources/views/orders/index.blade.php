
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - Makaronié</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/orders.css') }}">

</head>

<body>
    <div class="container">

        <div class="header">
            <div class="logo">Makaronié!!</div>
            <h1>Riwayat Pesanan Saya</h1>
            <p class="subtitle">
                Terima kasih sudah berbelanja bersama kami ❤️
            </p>
        </div>

        <a href="/" class="back-button">← Kembali ke Beranda</a>
        
        @forelse ($orders as $order)
    <div class="order-card">

        <div class="order-header">
            <h3>Pesanan #{{ $order['order_number'] }}</h3>

            <span class="status status-{{ $order['status'] }}">
                {{ ucfirst($order['status']) }}
            </span>
        </div>

        <div class="order-info">
            <p>
                <strong>Tanggal:</strong>
                {{ \Carbon\Carbon::parse($order['created_at'])->format('d-m-Y H:i') }}
            </p>

            <p>
                <strong>Nama:</strong>
                {{ $order['recipient_name'] }}
            </p>

            <p>
                <strong>Nomor HP:</strong>
                {{ $order['phone'] }}
            </p>

            <p>
                <strong>Alamat:</strong>
                {{ $order['address'] }},
                {{ $order['city'] }},
                {{ $order['province'] }}
            </p>
        </div>

        <div class="product-list">
            <h4>🛒 Detail Produk</h4>

            @foreach ($order['items'] as $item)
                <p>
                    {{ $item['product_name'] }}
                    ({{ $item['flavor'] }})
                    — {{ $item['quantity'] }} buah
                </p>
            @endforeach
        </div>

        <div class="order-info">
            <p>
                <strong>Metode Pembayaran:</strong>
                {{ $order['payment']['payment_type'] ?? 'Belum dipilih' }}
            </p>

            <p>
                <strong>Status Pembayaran:</strong>
                {{ $order['payment']['transaction_status'] ?? 'Menunggu pembayaran' }}
            </p>
        </div>
        
        <div style="margin-top: 15px;">
    <button
        type="button"
        class="back-button"
        data-sync-url="{{ route('orders.sync', $order['id']) }}"
        data-order-id="{{ $order['id'] }}"
        onclick="syncPayment(this)"
        style="border: none; cursor: pointer;"
    >
        ↻ Perbarui Status Pembayaran
    </button>
</div>

        <p class="total">
            Total: Rp{{ number_format($order['total'], 0, ',', '.') }}
        </p>

    </div>
@empty
    <div class="empty">
        <h2>Belum Ada Pesanan 🛍️</h2>
        <p>Yuk, pilih camilan favoritmu di Makaronié!</p>
        <a href="/" class="back-button">Lihat Menu</a>
    </div>
@endforelse

        <footer>
            © 2026 Makaronié. Camilan Lezat, Teman Setiap Saat ❤️
        </footer>

    </div>

    <script>
async function syncPayment(button) {
    const url = button.dataset.syncUrl;

    button.disabled = true;
    button.innerText = 'Memperbarui...';

    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Gagal memperbarui pembayaran.');
        }

        showPaymentNotification(
    'success',
    'Pembayaran Diperbarui!',
    'Status pembayaran berhasil diperbarui.'
);
        window.location.reload();

    } catch (error) {
        showPaymentNotification(
    'warning',
    'Informasi Pembayaran',
    error.message
);
        button.disabled = false;
        button.innerText = '↻ Perbarui Status Pembayaran';
    }
}

</script>


<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
