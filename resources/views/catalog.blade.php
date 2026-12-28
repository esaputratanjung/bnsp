<x-layout title="Katalog Koleksi">
    <search>
        <form action="{{ route('catalog') }}" method="GET" class="toolbar">
            <label for="q">Cari judul atau pembuat</label>
            <input type="search" id="q" name="q" value="{{ $keyword }}" maxlength="100" enterkeyhint="search">
            <button type="submit">Cari</button>
        </form>
    </search>

    <div class="table-wrapper" role="region" aria-label="Tabel koleksi" tabindex="0">
        <table>
            <thead>
                <tr>
                    <th scope="col">Judul</th>
                    <th scope="col">Jenis</th>
                    <th scope="col">Keterangan</th>
                    <th scope="col">Stok</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $item->title }}</td>
                        <td>{{ $item->typeLabel() }}</td>
                        <td>{{ $item->description() }}</td>
                        <td>{{ $item->isAvailable() ? $item->stock : 'Habis' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Koleksi tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $items->links('pagination::bootstrap-4') }}
</x-layout>
