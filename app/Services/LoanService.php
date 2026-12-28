<?php

namespace App\Services;

use App\Exceptions\ItemUnavailableException;
use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Aturan bisnis peminjaman dan pengembalian koleksi.
 */
class LoanService
{
    /**
     * Catat peminjaman baru dan kurangi stok koleksinya.
     *
     * Semua langkah berada dalam satu transaksi: jika satu koleksi habis,
     * tidak ada data yang berubah.
     *
     * @param  User  $officer  Petugas yang mencatat
     * @param  int  $memberId  Anggota yang meminjam
     * @param  list<int>  $itemIds  Koleksi yang dipinjam
     * @param  string  $loanDate  Tanggal pinjam (Y-m-d)
     *
     * @throws ItemUnavailableException Jika stok salah satu koleksi habis
     */
    public function borrow(User $officer, int $memberId, array $itemIds, string $loanDate): Loan
    {
        return DB::transaction(function () use ($officer, $memberId, $itemIds, $loanDate): Loan {
            $items = $this->takeFromShelf($itemIds);

            $loan = Loan::create([
                'member_id' => $memberId,
                'officer_id' => $officer->id,
                'loan_date' => $loanDate,
                'due_date' => Loan::dueDateFrom($loanDate),
            ]);
            $loan->items()->attach($items);

            return $loan;
        });
    }

    /**
     * Tandai peminjaman sudah kembali dan tambah lagi stok koleksinya.
     */
    public function giveBack(Loan $loan): void
    {
        DB::transaction(function () use ($loan): void {
            // Baca ulang dengan kunci, supaya klik ganda tidak menambah stok dua kali.
            $loan = Loan::lockForUpdate()->findOrFail($loan->id);

            if ($loan->isReturned()) {
                return;
            }

            $loan->update(['returned_at' => now()]);
            Item::whereKey($loan->items()->pluck('items.id'))->increment('stock');
        });
    }

    /**
     * Kurangi stok setiap koleksi sebanyak satu.
     *
     * Baris dikunci agar dua petugas tidak bisa mengambil stok terakhir yang sama.
     *
     * @param  list<int>  $itemIds
     * @return Collection<int, Item>
     *
     * @throws ItemUnavailableException
     */
    private function takeFromShelf(array $itemIds): Collection
    {
        $items = Item::whereKey($itemIds)->orderBy('id')->lockForUpdate()->get();

        foreach ($items as $item) {
            if (! $item->isAvailable()) {
                throw new ItemUnavailableException($item);
            }

            $item->decrement('stock');
        }

        return $items;
    }
}
