@props(['title'])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} – {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>
    @auth
        <header class="topbar">
            <strong>{{ config('app.name') }}</strong>
            <nav aria-label="Menu utama">
                <a href="{{ route('catalog') }}" @if (request()->routeIs('catalog')) aria-current="page" @endif>Katalog</a>
                @can('manage-loans')
                    <a href="{{ route('loans.index') }}" @if (request()->routeIs('loans.*')) aria-current="page" @endif>Peminjaman</a>
                @endcan
            </nav>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <span>{{ auth()->user()->name }} ({{ auth()->user()->role->label() }})</span>
                <button type="submit" class="button-secondary">Keluar</button>
            </form>
        </header>
    @endauth

    <main>
        <h1>{{ $title }}</h1>

        @if (session('success'))
            <p class="notice" role="status">{{ session('success') }}</p>
        @endif

        {{ $slot }}
    </main>
</body>
</html>
