<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Database\Factories\LoanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Satu transaksi peminjaman: siapa meminjam koleksi apa saja, dan kapan harus kembali.
 *
 * @property int $id
 * @property int $member_id
 * @property int $officer_id
 * @property CarbonImmutable $loan_date
 * @property CarbonImmutable $due_date
 * @property CarbonImmutable|null $returned_at
 */
#[Fillable(['member_id', 'officer_id', 'loan_date', 'due_date', 'returned_at'])]
class Loan extends Model
{
    /** @use HasFactory<LoanFactory> */
    use HasFactory;

    /** Lama peminjaman dalam hari, sesuai spesifikasi. */
    public const int LOAN_DAYS = 7;

    /**
     * Hitung tanggal harus kembali.
     *
     * PHP tidak punya overloading seperti Java (nama method sama, parameter beda).
     * Padanannya: tipe gabungan dan parameter opsional, sehingga method ini bisa dipanggil
     * dengan teks atau objek tanggal, dengan atau tanpa jumlah hari.
     */
    public static function dueDateFrom(CarbonInterface|string $loanDate, int $days = self::LOAN_DAYS): CarbonImmutable
    {
        return CarbonImmutable::parse($loanDate)->addDays($days);
    }

    /**
     * Anggota yang meminjam.
     *
     * @return BelongsTo<User, $this>
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(User::class, 'member_id');
    }

    /**
     * Petugas yang mencatat.
     *
     * @return BelongsTo<User, $this>
     */
    public function officer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'officer_id');
    }

    /**
     * Koleksi-koleksi yang dipinjam.
     *
     * @return BelongsToMany<Item, $this>
     */
    public function items(): BelongsToMany
    {
        return $this->belongsToMany(Item::class);
    }

    public function isReturned(): bool
    {
        return $this->returned_at !== null;
    }

    /**
     * Terlambat = belum kembali dan sudah melewati tanggal harus kembali.
     */
    public function isOverdue(): bool
    {
        return ! $this->isReturned() && $this->due_date->isBefore(today());
    }

    protected function casts(): array
    {
        return [
            'loan_date' => 'immutable_date',
            'due_date' => 'immutable_date',
            'returned_at' => 'immutable_datetime',
        ];
    }
}
