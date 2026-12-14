
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Makaronie')</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    @stack('styles')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #F5E9DC;
            color: #43291f;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #D94D27;
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,.2);
        }

        .sidebar-header h2 {
            font-size: 25px;
            color: white;
        }

        .sidebar-header p {
            font-size: 12px;
            margin-top: 5px;
            color: #ffe5d6;
        }

        .sidebar-menu {
            padding: 20px 12px;
            flex: 1;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 15px;
            margin-bottom: 7px;
            color: white;
            text-decoration: none;
            border-radius: 9px;
            font-size: 14px;
            transition: .2s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: #E99A3C;
            color: #43291f;
        }

        .sidebar-menu a i {
            width: 20px;
            text-align: center;
        }

        .sidebar-footer {
            padding: 15px 12px;
            border-top: 1px solid rgba(255,255,255,.2);
        }

        .sidebar-footer button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 9px;
            background: #F5E9DC;
            color: #D94D27;
            font-weight: bold;
            cursor: pointer;
        }

        .main-content {
            margin-left: 250px;
            min-height: 100vh;
        }

        .topbar {
            height: 75px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,.05);
        }

        .topbar h2 {
            font-size: 20px;
            color: #43291f;
        }

        .admin-info {
            font-size: 14px;
            color: #8a7568;
        }

        .content {
            padding: 30px;
        }

        .alert {
            padding: 13px 17px;
            border-radius: 9px;
            margin-bottom: 20px;
            background: #e2f4e7;
            color: #39834f;
        }

        .alert-error {
            background: #ffe5e2;
            color: #bd4337;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 210px;
            }

            .main-content {
                margin-left: 210px;
            }

            .content {
                padding: 18px;
            }

            .topbar {
                padding: 0 18px;
            }
        }

        @media (max-width: 550px) {
            .sidebar {
                width: 65px;
            }

            .sidebar-header h2 {
                font-size: 0;
            }

            .sidebar-header h2::first-letter {
                font-size: 22px;
            }

            .sidebar-header p,
            .sidebar-menu a span {
                display: none;
            }

            .sidebar-menu a {
                justify-content: center;
                padding: 14px 5px;
            }

            .sidebar-menu a i {
                font-size: 17px;
            }

            .main-content {
                margin-left: 65px;
            }

            .sidebar-footer button {
                font-size: 0;
            }

            .sidebar-footer button i {
                font-size: 16px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="sidebar-header">
            <h2>Makaronie</h2>
            <p>Admin Panel</p>
        </div>

        <nav class="sidebar-menu">
            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.products.index') }}"
               class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <i class="fas fa-box"></i>
                <span>Produk</span>
            </a>

            <a href="{{ route('admin.categories.index') }}"
               class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="fas fa-list"></i>
                <span>Kategori</span>
            </a>

            <a href="{{ route('admin.stock.index') }}"
               class="{{ request()->routeIs('admin.stock.*') ? 'active' : '' }}">
                <i class="fas fa-warehouse"></i>
                <span>Harga & Stok</span>
            </a>

            <a href="{{ route('admin.orders.index') }}"
               class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <i class="fas fa-shopping-cart"></i>
                <span>Pesanan</span>
            </a>

            <a href="{{ route('admin.payments.index') }}"
               class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                <i class="fas fa-money-bill"></i>
                <span>Pembayaran</span>
            </a>

            <a href="{{ route('admin.couriers.index') }}"
               class="{{ request()->routeIs('admin.couriers.*') ? 'active' : '' }}">
                <i class="fas fa-truck"></i>
                <span>Kurir</span>
            </a>

            <a href="{{ url('/') }}">
                <i class="fas fa-store"></i>
                <span>Kembali ke Toko</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <h2>@yield('page-title', 'Dashboard Admin')</h2>

            <div class="admin-info">
                <i class="fas fa-user-circle"></i>
                {{ auth()->user()->name ?? 'Admin' }}
            </div>
        </header>

        <div class="content">
            @if(session('success'))
                <div class="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    @stack('scripts')

</body>
</html>
