<x-layout title="Daftar Peminjaman">
    <p><a href="{{ route('loans.create') }}" class="button">Catat peminjaman</a></p>

    @if ($loans->isEmpty())
        <div class="empty">
            <img src="{{ asset('images/covers/default.svg') }}" alt="" width="80" height="120">
            <p>Belum ada peminjaman.</p>
        </div>
    @else
        <div class="table-wrapper" role="region" aria-label="Tabel peminjaman" tabindex="0">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Anggota</th>
                        <th scope="col">Koleksi</th>
                        <th scope="col">Tanggal pinjam</th>
                        <th scope="col">Harus kembali</th>
                        <th scope="col">Petugas</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($loans as $loan)
                        <tr>
                            <th scope="row">{{ $loan->member->name }}</th>
                            <td data-label="Koleksi">{{ $loan->items->pluck('title')->join(', ') }}</td>
                            <td data-label="Tanggal pinjam">{{ $loan->loan_date->translatedFormat('d M Y') }}</td>
                            <td data-label="Harus kembali">{{ $loan->due_date->translatedFormat('d M Y') }}</td>
                            <td data-label="Petugas">{{ $loan->officer->name }}</td>
                            <td data-label="Status">
                                @if ($loan->isReturned())
                                    <span class="badge badge-ok">Kembali {{ $loan->returned_at->translatedFormat('d M Y') }}</span>
                                @else
                                    @if ($loan->isOverdue())
                                        <span class="badge badge-late">Terlambat</span>
                                    @else
                                        <span class="badge badge-active">Dipinjam</span>
                                    @endif
                                    <form action="{{ route('loans.give-back', $loan) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="button-secondary"
                                            aria-label="Kembalikan pinjaman {{ $loan->member->name }}">Kembalikan</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    {{ $loans->links('pagination::bootstrap-4') }}
</x-layout>
