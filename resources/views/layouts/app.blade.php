<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kedai Kopi Senja')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #fff;
            color: #000;
            font-size: 14px;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 240px;
            height: 100vh;
            border: 1px solid #777;
            background: #fff;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 24px 23px 15px;
            border-bottom: 1px solid #777;
        }

        .sidebar-brand h2 {
            margin: 0 0 5px;
            font-size: 18px;
            font-weight: 700;
        }

        .sidebar-brand p {
            margin: 0;
            color: #777;
            font-size: 12px;
        }

        .sidebar-menu {
            padding: 16px 10px;
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .sidebar-menu a {
            display: block;
            padding: 13px 16px;
            border-radius: 7px;
            color: #111;
            text-decoration: none;
            font-size: 14px;
        }

        .sidebar-menu a:hover {
            background: #eee;
        }

        .sidebar-menu a.active {
            background: #000;
            color: #fff;
            font-weight: 700;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 11px;
        }

        .logout-btn {
            width: 100%;
            padding: 12px;
            background: #fff;
            color: #000;
            border: 1px solid #333;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        .logout-btn:hover {
            background: #000;
            color: #fff;
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 240px;
            min-height: 100vh;
        }

        .topbar {
            height: 64px;
            padding: 0 30px;
            border: 1px solid #777;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fff;
        }

        .topbar h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 9px;
            font-weight: 700;
        }

        .user-avatar {
            width: 34px;
            height: 34px;
            border: 1px solid #000;
            border-radius: 50%;
            background: #f5f5f5;
        }

        .page-content {
            padding: 30px;
        }

        /* GENERAL COMPONENTS */
        .card {
            background: #fff;
            padding: 0;
            border: none;
            border-radius: 0;
            box-shadow: none;
        }

        .card h1 {
            font-size: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border: 1px solid #000;
            border-radius: 7px;
            background: #000;
            color: #fff;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn:hover {
            background: #333;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: 700;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #888;
            border-radius: 6px;
            background: #fff;
            color: #000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
        }

        th, td {
            padding: 13px;
            border: 1px solid #ccc;
            text-align: left;
        }

        th {
            background: #f1f1f1;
            color: #000;
            font-weight: 700;
        }

        .success {
            padding: 12px;
            margin-bottom: 20px;
            background: #eee;
            color: #111;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .error {
            color: #b42318;
            font-size: 14px;
            margin-top: 5px;
        }

        /* RESPONSIVE */
        @media (max-width: 700px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .sidebar-menu {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .sidebar-bottom {
                margin-top: 0;
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                padding: 0 16px;
            }

            .page-content {
                padding: 18px;
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

    @auth
        <aside class="sidebar">
            <div class="sidebar-brand">
                <h2>Kedai Kopi Senja</h2>

                <p>
                    Panel
                    {{ auth()->user()->role === 'manajer' ? 'Manajer' : 'Kasir' }}
                </p>
            </div>

            <nav class="sidebar-menu">

                @if (auth()->user()->role === 'manajer')
                    <a href="{{ route('dashboard') }}"
                       class="{{ request()->routeIs('dashboard') || request()->routeIs('manajer.dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>

                    <a href="{{ route('ingredients.index') }}"
                       class="{{ request()->routeIs('ingredients.*') ? 'active' : '' }}">
                        Bahan Baku
                    </a>

                    <a href="{{ route('menus.index') }}"
                       class="{{ request()->routeIs('menus.*') ? 'active' : '' }}">
                        Menu
                    </a>

                    <a href="{{ route('recipes.index') }}"
                       class="{{ request()->routeIs('recipes.*') ? 'active' : '' }}">
                        Resep
                    </a>

                    <a href="{{ route('stock-entries.index') }}"
                       class="{{ request()->routeIs('stock-entries.*') ? 'active' : '' }}">
                        Stok Masuk
                    </a>

                    <a href="{{ route('stock-adjustments.index') }}"
                       class="{{ request()->routeIs('stock-adjustments.*') ? 'active' : '' }}">
                        Penyesuaian Stok
                    </a>

                    <a href="{{ route('reports.index') }}"
                       class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        Laporan Penjualan
                    </a>

                @elseif (auth()->user()->role === 'kasir')
                    <a href="{{ route('dashboard') }}"
                       class="{{ request()->routeIs('dashboard') || request()->routeIs('kasir.dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>

                    <a href="{{ route('kasir.menus.index') }}"
                       class="{{ request()->routeIs('kasir.menus.*') ? 'active' : '' }}">
                        Daftar Menu
                    </a>

                    <a href="{{ route('orders.create') }}"
                       class="{{ request()->routeIs('orders.create') ? 'active' : '' }}">
                        Buat Pesanan
                    </a>

                    <a href="{{ route('orders.index') }}"
                       class="{{ request()->routeIs('orders.index') ? 'active' : '' }}">
                        Daftar Pesanan
                    </a>
                @endif

            </nav>

            <div class="sidebar-bottom">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>
    @endauth

    <div class="main">
        @auth
            <header class="topbar">
                <h1>@yield('title', 'Dashboard')</h1>

                <div class="user-info">
                    <div class="user-avatar"></div>
                    <span>
                        {{ auth()->user()->name }}
                        ({{ ucfirst(auth()->user()->role) }})
                    </span>
                </div>
            </header>
        @endauth

        <main class="page-content">

            @if (session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')

        </main>
    </div>

</body>
</html>