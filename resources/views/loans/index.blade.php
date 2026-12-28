<x-layout title="Daftar Peminjaman">
    <p><a href="{{ route('loans.create') }}" class="button">Catat peminjaman</a></p>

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
                @forelse ($loans as $loan)
                    <tr>
                        <td>{{ $loan->member->name }}</td>
                        <td>{{ $loan->items->pluck('title')->join(', ') }}</td>
                        <td>{{ $loan->loan_date->translatedFormat('d M Y') }}</td>
                        <td>{{ $loan->due_date->translatedFormat('d M Y') }}</td>
                        <td>{{ $loan->officer->name }}</td>
                        <td>
                            @if ($loan->isReturned())
                                Kembali {{ $loan->returned_at->translatedFormat('d M Y') }}
                            @else
                                @if ($loan->isOverdue())
                                    <strong class="error">Terlambat</strong>
                                @else
                                    Dipinjam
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
                @empty
                    <tr>
                        <td colspan="6">Belum ada peminjaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $loans->links('pagination::bootstrap-4') }}
</x-layout>
