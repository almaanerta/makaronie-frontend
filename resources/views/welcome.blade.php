<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Makaronié!! | Camilan Lezat</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body data-authenticated="{{ auth()->check() ? 'true' : 'false' }}">
    
<header class="sidebar" id="sidebar">

    <div class="sidebar-header">
        <div class="logo">Makaronie!!</div>

        <button type="button"
                class="sidebar-toggle"
                id="sidebarToggle"
                aria-label="Tutup sidebar"
                aria-expanded="true">
            ☰
        </button>
    </div>

    <nav class="sidebar-nav">

        <a href="#home" class="sidebar-link">
            <span class="sidebar-icon">⌂</span>
            <span class="sidebar-text">Dashboard</span>
        </a>

        <a href="#menu" class="sidebar-link">
            <span class="sidebar-icon">☷</span>
            <span class="sidebar-text">Menu</span>
        </a>

        <a href="#tentang" class="sidebar-link">
            <span class="sidebar-icon">ⓘ</span>
            <span class="sidebar-text">Tentang Kami</span>
        </a>

        @auth

            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link">
                    <span class="sidebar-icon">▦</span>
                    <span class="sidebar-text">Dashboard Admin</span>
                </a>
            @else
                <a href="{{ route('orders.index') }}" class="sidebar-link">
                    <span class="sidebar-icon">▤</span>
                    <span class="sidebar-text">Riwayat Pesanan</span>
                </a>
            @endif

            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="sidebar-link">
                    <span class="sidebar-icon">↪</span>
                    <span class="sidebar-text">Logout</span>
                </button>
            </form>

       @else

    <a href="#" class="sidebar-link nav-login">
        <span class="sidebar-icon">♙</span>
        <span class="sidebar-text">Login</span>
    </a>

    @endauth

        <a href="#keranjang" class="sidebar-link">
            <span class="sidebar-icon">🛒</span>
            <span class="sidebar-text">
                Keranjang (<span id="cart-count">0</span>)
            </span>
        </a>

    </nav>
</header>

<main class="page-content">

<!-- HERO -->
<section class="hero" id="home">
    <div class="hero-text">
        <h1>
            Temukan Camilan <span>Lezat</span> di Setiap Gigitan!
        </h1>

        <p>
            Nikmati makaroni renyah dengan berbagai pilihan rasa,
            gurih, pedas, dan bikin ketagihan. Teman terbaik untuk
            setiap suasana bersama Makaronie.
        </p>

        <a href="#menu" class="btn">Lihat Menu</a>
    </div>

    <img src="{{ asset('images/3makaronie.png') }}" alt="Makaronie">
</section>


<!-- MENU PRODUK -->
<section class="section" id="menu">

    <h2>Menu Favorit Kami</h2>

    <p class="subtitle">
        Pilih makaroni favoritmu dan nikmati kelezatannya!
    </p>

    <div class="category-tabs">
        <button class="category-tab active" onclick="showCategory('Bantet', this)">
            Makaroni Bantet
        </button>

        <button class="category-tab" onclick="showCategory('Cikruh', this)">
            Makaroni Cikruh
        </button>

        <button class="category-tab" onclick="showCategory('Spiral', this)">
            Makaroni Spiral
        </button>
    </div>

    @php
        $productImages = [
            'Bantet' => [
                'Original (Gurih)' => 'images/bantet/bantet ori.png',
                'Pedas' => 'images/bantet/bantet pedas-daunjeruk.png',
                'Extra Pedas' => 'images/bantet/bantet extra pedas.png',
            ],

            'Cikruh' => [
                'Asin Gurih' => 'images/cikruh/Cikruh Original.png',
                'Pedas' => 'images/cikruh/cikruh Pedas Daun Jeruk.png',
                'Extra Pedas' => 'images/cikruh/Cikruh Extra Pedas Daun Jeruk.png',
            ],

            'Spiral' => [
                'Asin Gurih' => 'images/spiral/Asin Gurih spiral.png',
                'Pedas' => 'images/spiral/pedas spiral.png',
                'Extra Pedas' => 'images/spiral/spiarl extra.png',
                'Jagung Bakar' => 'images/spiral/spiral jagugbakar.png',
                'BBQ' => 'images/spiral/bbq spiral.png',
                'Rumput Laut' => 'images/spiral/rumputlaut spri.png',
            ],
        ];

        $productDescriptions = [
            'Bantet' => [
                'Original (Gurih)' => 'Makaroni bantet dengan cita rasa gurih klasik, renyah, dan nikmat untuk teman ngemil kapan saja.',
                'Pedas' => 'Makaroni bantet renyah dengan balutan bumbu pedas yang menggugah selera.',
                'Extra Pedas' => 'Sensasi makaroni bantet dengan rasa pedas ekstra untuk pencinta camilan pedas.',
            ],

            'Cikruh' => [
                'Asin Gurih' => 'Makaroni cikruh renyah dengan perpaduan rasa asin dan gurih yang pas di setiap gigitan.',
                'Pedas' => 'Makaroni cikruh dengan bumbu pedas yang lezat dan bikin ketagihan.',
                'Extra Pedas' => 'Makaroni cikruh dengan sensasi pedas lebih kuat untuk kamu yang suka tantangan.',
            ],

            'Spiral' => [
                'Asin Gurih' => 'Makaroni spiral renyah dengan rasa asin gurih yang cocok menemani waktu santai.',
                'Pedas' => 'Makaroni spiral dengan balutan bumbu pedas yang nikmat.',
                'Extra Pedas' => 'Makaroni spiral renyah dengan sensasi pedas ekstra.',
                'Jagung Bakar' => 'Makaroni spiral dengan cita rasa jagung bakar yang gurih dan khas.',
                'BBQ' => 'Makaroni spiral dengan bumbu BBQ yang gurih dan menggugah selera.',
                'Rumput Laut' => 'Makaroni spiral dengan perpaduan rasa rumput laut yang gurih dan lezat.',
            ],
        ];
    @endphp

    <div class="products">

        @forelse ($products as $product)

            @php
                $image = $productImages[$product->category][$product->variant] ?? null;

                $description = $productDescriptions[$product->category][$product->variant]
                    ?? 'Makaroni renyah dengan rasa yang lezat untuk menemani waktu santaimu.';
            @endphp

            <div class="product-card" data-category="{{ $product->category }}">

                @if ($image)
                    <img
                        class="product-image"
                        src="{{ asset($image) }}"
                        alt="{{ $product->name }} {{ $product->variant }}"
                    >
                @endif

                <div class="product-info">

                   <h3>{{ $product->category }} {{ $product->variant }}</h3>

                    <p>Varian: {{ $product->variant }}</p>

                    <p>{{ $description }}</p>

                    <div class="price">
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </div>

                    <p>Stok tersedia: {{ $product->stock }} buah</p>

                    @if ($product->category === 'Bantet' || $product->category === 'Cikruh')
                        <label class="addon-option">
                            <input
                                type="checkbox"
                                id="daun-jeruk-{{ $product->id }}"
                            >
                            Tambahan Daun Jeruk (+Rp1.000)
                        </label>
                    @endif

                    @if ($product->stock > 0)

                        <button
                            class="small-btn"
                            onclick="addProductToCart(
                                @js($product->name . ' - ' . $product->variant),
                                {{ $product->price }},
                                {{ $product->id }},
                                {{ $product->category === 'Bantet' || $product->category === 'Cikruh' ? 'true' : 'false' }}
                            )"
                        >
                            Tambah ke Keranjang
                        </button>

                    @else

                        <button class="small-btn" disabled>
                            Stok Habis
                        </button>

                    @endif

                    <button
                        class="detail-btn"
                        onclick="showDetail(
                            @js($product->name . ' - ' . $product->variant),
                            {{ $product->price }},
                            @js($description)
                        )"
                    >
                        Lihat Detail
                    </button>

                </div>
            </div>

        @empty

            <p>Belum ada produk tersedia.</p>

        @endforelse

    </div>
</section>

<!-- KERANJANG -->
<section class="section" id="keranjang">

    <h2>Keranjang Belanja 🛒</h2>

    <p class="subtitle">
        Periksa pesananmu sebelum checkout.
    </p>

    <div id="cart-items">
        <p>Keranjang masih kosong.</p>
    </div>

    <h3 id="total-harga">Total: Rp0</h3>

    <br>

    <button class="btn" onclick="checkout()">
        Checkout
    </button>

    <!-- FORM CHECKOUT -->
    <div class="checkout-box" id="checkout-form">

        <h2>Form Checkout</h2>

        <form id="form-pesanan">

            <label>Nama Lengkap</label>

            <input
                type="text"
                id="nama-pelanggan"
                placeholder="Masukkan nama lengkap"
                required
            >

            <small id="error-nama" class="error-message"></small>

            <label>Nomor HP</label>

            <input
                type="tel"
                id="nomor-hp"
                placeholder="Masukkan nomor HP"
                required
            >

            <small id="error-hp" class="error-message"></small>

<label>Provinsi</label>
<select id="provinsi-pelanggan" required>
    <option value="">Pilih Provinsi</option>
</select>
<small id="error-provinsi" class="error-message"></small>

<label>Kota / Kabupaten</label>
<select id="kota-pelanggan" required disabled>
    <option value="">Pilih Kota / Kabupaten</option>
</select>
<small id="error-kota" class="error-message"></small>

<label>Kode Pos (Opsional)</label>
<input
    type="text"
    id="kode-pos-pelanggan"
    placeholder="Masukkan kode pos (opsional)"
    maxlength="10"
>
<small id="error-kode-pos" class="error-message"></small>

<label>Pilih Kurir Pengiriman</label>
<select id="kurir-pelanggan" required>
    <option value="">Pilih kurir</option>
</select>
<small id="error-kurir" class="error-message"></small>


<div id="info-ongkir"></div>

<div class="checkout-summary">
    <h3>Rincian Pembayaran</h3>

    <div class="summary-row">
        <span>Subtotal Belanja</span>
        <span id="checkout-subtotal">Rp0</span>
    </div>

    <div class="summary-row">
        <span>Ongkos Kirim</span>
        <span id="checkout-ongkir">Rp0</span>
    </div>

    <div class="summary-row summary-total">
        <strong>Total Pembayaran</strong>
        <strong id="checkout-total">Rp0</strong>
    </div>
</div>



            <label>Alamat Lengkap</label>

            <textarea
                id="alamat-pelanggan"
                placeholder="Masukkan alamat pengiriman"
                required
            ></textarea>

            <small id="error-alamat" class="error-message"></small>

            <label>Metode Pembayaran</label>

            <div class="payment-online">

                <input
                    type="hidden"
                    id="metode-pembayaran"
                    value="Midtrans"
                >

                <div class="payment-info">

                    <strong>💳 Pembayaran Online</strong>

                    <p>
                        Pembayaran melalui Midtrans.
                    </p>

                    <span>
                        Bank Transfer • QRIS • E-Wallet
                    </span>

                </div>

            </div>

            <small id="error-pembayaran" class="error-message"></small>

                       <button
                type="button"
                id="buat-pesanan-btn"
                class="btn"
                onclick="placeOrder()"
            >
                Buat Pesanan
            </button>

        </form>

    </div>

    <div id="pesan-sukses" class="success-message"></div>

</section>

<!-- POPUP PILIHAN PEMBAYARAN MAKARONIÉ -->
<div id="payment-method-modal" class="payment-method-overlay">

    <div class="payment-method-box">

        <button type="button"
                class="payment-close"
                onclick="closePaymentModal()">
            &times;
        </button>

        <h2 class="payment-logo">Makaronié!!</h2>

        <h3>Pilih Pembayaran</h3>

        <p class="payment-subtitle">
            Pilih metode pembayaran yang paling nyaman untukmu.
        </p>

        <div class="payment-method-list">

            <button type="button" class="payment-method-option"
                    onclick="selectPaymentMethod('gopay')">
                <strong class="pay-gopay">GoPay</strong>
                <span class="payment-arrow">›</span>
            </button>

            <button type="button" class="payment-method-option"
                    onclick="selectPaymentMethod('dana')">
                <strong class="pay-dana">DANA</strong>
                <span class="payment-arrow">›</span>
            </button>

            <button type="button" class="payment-method-option"
                    onclick="selectPaymentMethod('ovo')">
                <strong class="pay-ovo">OVO</strong>
                <span class="payment-arrow">›</span>
            </button>

            <button type="button" class="payment-method-option"
                    onclick="selectPaymentMethod('qris')">
                <strong class="pay-qris">QRIS</strong>
                <span class="payment-arrow">›</span>
            </button>

            <button type="button" class="payment-method-option"
                    onclick="selectPaymentMethod('bank')">
                <strong class="pay-bank">Kartu & Transfer Bank</strong>
                <span class="payment-arrow">›</span>
            </button>

        </div>

        <p class="payment-note">
            Pembayaran diproses dengan aman melalui Midtrans.
        </p>

        <button type="button"
                class="payment-other-button"
                onclick="selectPaymentMethod('all')">
            Lihat Metode Pembayaran Lain
        </button>

    </div>

</div>

<!-- TENTANG KAMI -->
<section class="section about" id="tentang">

    <h2>Tentang Makaronie</h2>

    <p>
        Makaronie hadir sebagai teman camilan di setiap momen.
        Kami menyediakan pilihan makaroni dengan rasa yang lezat,
        harga terjangkau, dan kualitas yang selalu kami jaga.
        Yuk, temukan rasa favoritmu bersama Makaronie!
    </p>

</section>

<!-- FOOTER -->
<footer>

    <p>© 2026 Makaronie. Semua Hak Dilindungi.</p>

    <p>Camilan Lezat, Teman Setiap Saat ❤️</p>

</footer>

</main>

<!-- POPUP DETAIL PRODUK -->
<div class="detail-overlay" id="detail-popup">

    <div class="detail-box">

        <h2 id="detail-name">Nama Produk</h2>

        <p id="detail-price">Harga Produk</p>

        <p id="detail-description">
            Deskripsi Produk
        </p>

        <button class="close-detail" onclick="closeDetail()">
            Tutup
        </button>

    </div>

</div>

<!-- NOTIFIKASI KERANJANG -->
<div id="cart-notification" class="cart-notification">

    <span class="notification-icon">✓</span>

    <div>
        <strong>Berhasil ditambahkan!</strong>

        <p id="notification-message"></p>
    </div>

</div>

<!-- Custom Toast Notification Makaronié -->
<div id="app-toast" class="app-toast" role="alert" aria-live="polite">
    <div class="toast-icon">🍝</div>

    <div class="toast-content">
        <h4 id="toast-title">Yuk, login dulu!</h4>
        <p id="toast-message">
            Login ke akun Makaronié untuk menambahkan produk ke keranjang.
        </p>
    </div>

    <button class="toast-close" onclick="hideToast()">
        &times;
    </button>
</div>

<!-- MODAL LOGIN DAN REGISTER MAKARONIÉ -->
<div id="auth-modal" class="auth-overlay">

    <div class="auth-box">

        <button type="button"
                class="auth-close"
                onclick="closeAuthModal()">
            &times;
        </button>

        <h2 class="auth-logo">Makaronié!!</h2>

        <!-- LOGIN -->
        <div id="login-panel">
            <h3>Masuk</h3>
            <p class="auth-subtitle">
                Camilan lezat, teman setiap saat ❤️
            </p>

            <label>Email</label>
            <input type="email"
                   id="login-email"
                   placeholder="nama@email.com">

            <label>Password</label>
            <div class="auth-password">
                <input type="password"
                       id="login-password"
                       placeholder="Minimal 8 karakter">
                <button type="button"
                        onclick="toggleAuthPassword('login-password')">
                    Lihat
                </button>
            </div>

            <a href="{{ route('password.request') }}"
               class="auth-forgot">
                Lupa password?
            </a>

            <button type="button" class="auth-submit">
                Masuk
            </button>

            <p class="auth-switch">
                Belum punya akun?
                <a href="#" onclick="showRegister(); return false;">
                    Daftar
                </a>
            </p>
        </div>


<!-- REGISTER -->
<div id="register-panel" style="display:none;">
    <h3>Daftar Akun</h3>

    <p class="auth-subtitle">
        Camilan lezat, teman setiap saat ❤️
    </p>

    <label>Nama lengkap</label>
    <input
        type="text"
        id="register-name"
        placeholder="Masukkan nama lengkap"
    >

    <label>Nomor HP</label>
    <input
        type="tel"
        id="register-phone"
        placeholder="08xxxxxxxxxx"
    >

    <label>Email</label>
    <input
        type="email"
        id="register-email"
        placeholder="nama@email.com"
    >

    <label>Password</label>
    <div class="auth-password">
        <input
            type="password"
            id="register-password"
            placeholder="Minimal 8 karakter"
        >
        <button
            type="button"
            onclick="toggleAuthPassword('register-password')"
        >
            Lihat
        </button>
    </div>

    <label>Konfirmasi Password</label>
    <div class="auth-password">
        <input
            type="password"
            id="register-password-confirmation"
            placeholder="Ulangi password"
        >
        <button
            type="button"
            onclick="toggleAuthPassword('register-password-confirmation')"
        >
            Lihat
        </button>
    </div>

    <button type="button" class="auth-submit">
        Daftar
    </button>

    <p class="auth-switch">
        Sudah punya akun?
        <a href="#" onclick="showLogin(); return false;">
            Masuk
        </a>
    </p>
</div>

<!-- MIDTRANS SNAP -->
<script
    src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="{{ config('midtrans.client_key') }}">
</script>

<!-- JAVASCRIPT -->
<script src="{{ asset('js/app.js') }}"></script>

</body>
</html>