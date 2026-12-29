<x-layout title="Katalog Koleksi">
    <search>
        <form action="{{ route('catalog') }}" method="GET" class="toolbar">
            <label for="q">Cari judul atau pembuat</label>
            <input type="search" id="q" name="q" value="{{ $keyword }}" maxlength="100" enterkeyhint="search">
            <button type="submit">Cari</button>
        </form>
    </search>

    @if ($items->isEmpty())
        <div class="empty">
            <img src="{{ asset('images/covers/default.svg') }}" alt="" width="80" height="120">
            <p>Koleksi tidak ditemukan.</p>
            <a href="{{ route('catalog') }}">Tampilkan semua koleksi</a>
        </div>
    @else
        <p class="hint">{{ $items->total() }} koleksi</p>

        <ul class="catalog">
            @foreach ($items as $item)
                <li>
                    <article class="item">
                        <img src="{{ asset($item->coverPath()) }}" alt="" width="200" height="300">
                        <h2>{{ $item->title }}</h2>
                        <p>{{ $item->description() }}</p>
                        <footer>
                            <span>{{ $item->typeLabel() }}</span>
                            @if ($item->isAvailable())
                                <span class="badge badge-ok">Stok {{ $item->stock }}</span>
                            @else
                                <span class="badge">Habis</span>
                            @endif
                        </footer>
                    </article>
                </li>
            @endforeach
        </ul>
    @endif

    {{ $items->links('pagination::bootstrap-4') }}
</x-layout>
