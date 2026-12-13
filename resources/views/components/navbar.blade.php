<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <!-- Website Name -->
        <a class="navbar-brand fw-bold"
           href="{{ route('dashboard') }}">
            StockFlow
        </a>

        <!-- Mobile Menu Button -->
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Links -->
        <div class="collapse navbar-collapse"
             id="mainNavbar">

            <div class="navbar-nav ms-auto align-items-lg-center">

                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold' : '' }}"
                href="{{ route('dashboard') }}"
                @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                    Dashboard
                </a>

                <a class="nav-link {{ request()->routeIs('products.*') ? 'active fw-bold' : '' }}"
                href="{{ route('products.index') }}"
                @if(request()->routeIs('products.*')) aria-current="page" @endif>
                    Products
                </a>

                <a class="nav-link {{ request()->routeIs('stock.create') ? 'active fw-bold' : '' }}"
                href="{{ route('stock.create') }}"
                @if(request()->routeIs('stock.create')) aria-current="page" @endif>
                    Stock In / Out
                </a>

                <a class="nav-link {{ request()->routeIs('stock.history') ? 'active fw-bold' : '' }}"
                href="{{ route('stock.history') }}"
                @if(request()->routeIs('stock.history')) aria-current="page" @endif>
                    History
                </a>

                <!-- Logout Button -->
                <form action="{{ route('logout') }}"
                      method="POST"
                      class="d-flex align-items-center ms-lg-3">

                    @csrf

                    <button type="submit"
                            class="btn btn-outline-light btn-sm">
                        Logout
                    </button>

                </form>

            </div>
        </div>

    </div>
</nav>