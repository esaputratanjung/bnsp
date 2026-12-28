<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Exceptions\ItemUnavailableException;
use App\Http\Requests\StoreLoanRequest;
use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use App\Services\LoanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

/**
 * Pencatatan peminjaman oleh petugas.
 */
class LoanController extends Controller
{
    public function __construct(private readonly LoanService $loanService) {}

    /**
     * Daftar peminjaman, terbaru di atas.
     */
    public function index(): View
    {
        return view('loans.index', [
            'loans' => Loan::with(['member', 'officer', 'items'])->latest('id')->paginate(10),
        ]);
    }

    /**
     * Form peminjaman baru.
     */
    public function create(): View
    {
        return view('loans.create', [
            'members' => User::where('role', UserRole::Member)->orderBy('name')->get(),
            'items' => Item::orderBy('title')->get(),
        ]);
    }

    /**
     * Simpan peminjaman baru.
     */
    public function store(StoreLoanRequest $request): RedirectResponse
    {
        try {
            $loan = $this->loanService->borrow(
                $request->user(),
                $request->integer('member_id'),
                $request->validated('item_ids'),
                $request->validated('loan_date'),
            );
        } catch (ItemUnavailableException $exception) {
            Log::warning('Peminjaman gagal: '.$exception->getMessage());

            return back()->withInput()->withErrors(['item_ids' => $exception->getMessage()]);
        }

        return redirect()->route('loans.index')->with(
            'success',
            "Peminjaman dicatat. Harus kembali {$loan->due_date->translatedFormat('d F Y')}.",
        );
    }

    /**
     * Catat pengembalian.
     */
    public function giveBack(Loan $loan): RedirectResponse
    {
        $this->loanService->giveBack($loan);

        return redirect()->route('loans.index')->with('success', 'Koleksi sudah dikembalikan.');
    }
}
