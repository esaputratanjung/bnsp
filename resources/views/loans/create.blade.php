<x-layout title="Catat Peminjaman">
    <form action="{{ route('loans.store') }}" method="POST" class="card">
        @csrf

        <div class="field">
            <label for="member_id">Anggota</label>
            <select id="member_id" name="member_id" required
                @error('member_id') aria-invalid="true" aria-describedby="member-error" @enderror>
                <option value="">Pilih anggota</option>
                @foreach ($members as $member)
                    <option value="{{ $member->id }}" @selected(old('member_id') == $member->id)>
                        {{ $member->name }} ({{ $member->email }})
                    </option>
                @endforeach
            </select>
            @error('member_id')
                <p class="error" id="member-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="loan_date">Tanggal pinjam</label>
            <input type="date" id="loan_date" name="loan_date" required max="{{ today()->toDateString() }}"
                value="{{ old('loan_date', today()->toDateString()) }}" aria-describedby="loan-date-help loan-date-error"
                @error('loan_date') aria-invalid="true" @enderror>
            <p class="hint" id="loan-date-help">
                Tanggal harus kembali dihitung otomatis: {{ \App\Models\Loan::LOAN_DAYS }} hari setelah tanggal pinjam.
            </p>
            @error('loan_date')
                <p class="error" id="loan-date-error">{{ $message }}</p>
            @enderror
        </div>

        <fieldset aria-describedby="items-error">
            <legend>Koleksi yang dipinjam</legend>
            <div class="choices">
                @foreach ($items as $item)
                    <label class="choice">
                        <input type="checkbox" name="item_ids[]" value="{{ $item->id }}"
                            @checked(in_array($item->id, (array) old('item_ids', []))) @disabled(! $item->isAvailable())>
                        <img src="{{ asset($item->coverPath()) }}" alt="" width="40" height="60">
                        <span>
                            {{ $item->title }}
                            <span class="hint">{{ $item->typeLabel() }}, {{ $item->isAvailable() ? "stok {$item->stock}" : 'habis' }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
        </fieldset>
        @if ($errors->hasAny(['item_ids', 'item_ids.*']))
            <p class="error" id="items-error">{{ $errors->first('item_ids') ?: $errors->first('item_ids.*') }}</p>
        @endif

        <button type="submit">Simpan peminjaman</button>
        <a href="{{ route('loans.index') }}" class="button button-secondary">Batal</a>
    </form>
</x-layout>
