@props(['title'])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} – {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('images/logo.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body @guest class="guest" @endguest>
    <header class="topbar">
        <p class="brand">
            <img src="{{ asset('images/logo.svg') }}" alt="" width="36" height="36">
            {{ config('app.name') }}
        </p>
        @auth
            <nav aria-label="Menu utama">
                <a href="{{ route('catalog') }}" @if (request()->routeIs('catalog')) aria-current="page" @endif>Katalog</a>
                @can('manage-loans')
                    <a href="{{ route('loans.index') }}" @if (request()->routeIs('loans.*')) aria-current="page" @endif>Peminjaman</a>
                @endcan
            </nav>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <span>{{ auth()->user()->name }} ({{ auth()->user()->role->label() }})</span>
                <button type="submit">Keluar</button>
            </form>
        @endauth
    </header>

    <main>
        <h1>{{ $title }}</h1>

        @if (session('success'))
            <p class="notice" role="status">{{ session('success') }}</p>
        @endif

        {{ $slot }}
    </main>
</body>
</html>
