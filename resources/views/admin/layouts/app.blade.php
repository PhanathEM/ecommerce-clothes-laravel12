<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Panel')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --admin-primary: #f97316;
            /* orange-500 */
            --admin-primary-dark: #ea580c;
            /* orange-600 */
            --admin-bg: #fff7ed;
            /* light orange background */
        }

        body {
            background: var(--admin-bg);
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: var(--admin-primary);
        }

        .sidebar a {
            color: #fff;
            padding: 12px 20px;
            display: block;
            text-decoration: none;
            transition: 0.2s ease;
        }

        .sidebar a:hover {
            background: var(--admin-primary-dark);
            color: #fff;
        }

        .sidebar .active {
            background: #fff;
            color: var(--admin-primary);
            font-weight: 600;
        }

        .topbar {
            background: #fff;
            padding: 15px 25px;
            border-bottom: 3px solid var(--admin-primary);
        }

        .btn-dark {
            background: var(--admin-primary);
            border: none;
        }

        .btn-dark:hover {
            background: var(--admin-primary-dark);
        }
    </style>
</head>

<body>

    <div class="d-flex">

        {{-- SIDEBAR --}}
        <div class="sidebar">
            <h4 class="text-white text-center py-3">Fashion Store</h4>

            <a href="{{ route('admin.dashboard') }}"
                class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>

            <a href="{{ route('admin.products.index') }}"
                class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <i class="bi bi-box me-2"></i>Products
            </a>

            <a href="{{ route('admin.categories.index') }}"
                class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags me-2"></i>Categories
            </a>

            <a href="{{ route('admin.brands.index') }}"
                class="{{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">
                <i class="bi bi-award me-2"></i>Brands
            </a>

            <a href="{{ route('admin.orders.index') }}"
                class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <i class="bi bi-bag-check me-2"></i>Orders
            </a>

            <a href="{{ route('admin.customers.index') }}"
                class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                <i class="bi bi-people me-2"></i>Customers
            </a>

            <a href="{{ route('admin.settings.index') }}"
                class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="bi bi-gear me-2"></i>Settings
            </a>
        </div>

        {{-- MAIN CONTENT --}}
        <div class="flex-grow-1 d-flex flex-column">

            {{-- TOPBAR --}}
            <div class="topbar d-flex justify-content-between align-items-center">

                <h6 class="mb-0">@yield('title')</h6>

                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle"
                        data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle fs-5 me-2"></i>
                        {{ auth()->user()->name }}
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end shadow">

                        <li>
                            <a class="dropdown-item" href="{{ route('admin.profile') }}">
                                <i class="bi bi-person me-2"></i>Profile
                            </a>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </button>
                            </form>
                        </li>

                    </ul>
                </div>
            </div>

            {{-- PAGE CONTENT --}}
            <div class="p-4">
                @yield('content')
            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>