<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container">

        <!-- Website Name -->
        <a class="navbar-brand fw-bold"
           href="{{ route('dashboard') }}">
            StockFlow
        </a>

        <!-- Mobile Navigation Button -->
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>

        <!-- Navigation Menu -->
        <div class="collapse navbar-collapse" id="mainNavbar">

            <div class="navbar-nav ms-auto align-items-lg-center">

                <!-- Dashboard -->
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold' : '' }}"
                   href="{{ route('dashboard') }}"
                   @if(request()->routeIs('dashboard')) aria-current="page" @endif>

                    Dashboard

                </a>

                <!-- Products -->
                <a class="nav-link {{ request()->routeIs('products.*') ? 'active fw-bold' : '' }}"
                   href="{{ route('products.index') }}"
                   @if(request()->routeIs('products.*')) aria-current="page" @endif>

                    Products

                </a>

                <!-- Administrator Only -->
                @can('manage-inventory')

                    <a class="nav-link {{ request()->routeIs('stock.create') ? 'active fw-bold' : '' }}"
                       href="{{ route('stock.create') }}"
                       @if(request()->routeIs('stock.create')) aria-current="page" @endif>

                        Stock In / Out

                    </a>

                @endcan

                <!-- Transaction History -->
                <a class="nav-link {{ request()->routeIs('stock.history') ? 'active fw-bold' : '' }}"
                   href="{{ route('stock.history') }}"
                   @if(request()->routeIs('stock.history')) aria-current="page" @endif>

                    History

                </a>

                <!-- User Role Badge -->
                <div class="ms-lg-3 my-2 my-lg-0">

                    @can('manage-inventory')

                        <span class="badge bg-success">
                            Admin
                        </span>

                    @else

                        <span class="badge bg-info text-dark">
                            Demo Mode
                        </span>

                    @endcan

                </div>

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