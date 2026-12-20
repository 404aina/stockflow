<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title') · StockFlow</title>
<link rel="stylesheet" href="{{ asset('css/stockflow.css') }}">
</head>
<body>
@auth
<aside>
    <div class="brand"><x-sf-icon name="box"/> StockFlow</div>
    <button class="menu" aria-label="Toggle navigation" aria-controls="links" aria-expanded="false"><x-sf-icon name="menu"/></button>
    <nav id="links">
        <small>Workspace</small>
        <a href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif><x-sf-icon name="home"/>Dashboard</a>
        <a href="{{ route('products.index') }}" @if(request()->routeIs('products.*')) aria-current="page" @endif><x-sf-icon name="box"/>Products</a>
        @can('manage-inventory')
        <a href="{{ route('stock.create') }}" @if(request()->routeIs('stock.create')) aria-current="page" @endif><x-sf-icon name="stock"/>Stock In / Out</a>
        @endcan
        <a href="{{ route('stock.history') }}" @if(request()->routeIs('stock.history')) aria-current="page" @endif><x-sf-icon name="history"/>Transaction History</a>
        <footer>
            <strong>{{ auth()->user()->name }}</strong>
            <div>@can('manage-inventory') Administrator @else Demo · Read only @endcan</div>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="exit"><x-sf-icon name="exit"/>Log out</button>
            </form>
        </footer>
    </nav>
</aside>
<script>
const menu = document.querySelector('.menu');
menu.onclick = () => menu.setAttribute('aria-expanded', String(document.querySelector('aside').classList.toggle('open')));
</script>
@endauth
<main class="@guest login @endguest">
    <header>
        <div><h1>@yield('title')</h1><p>@yield('subtitle')</p></div>
        <div class="actions">@yield('actions')</div>
    </header>
    @auth
        @cannot('manage-inventory')
            <p class="notice">Demo mode · You have read-only access to the inventory.</p>
        @endcannot
    @endauth
    @if(session('success'))
        <p class="notice" role="status">{{ session('success') }}</p>
    @endif
    @if($errors->any())
        <div class="notice error" role="alert">
            @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif
    @yield('content')
</main>
</body>
</html>
