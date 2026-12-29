<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Katalog koleksi untuk anggota dan petugas.
 */
class CatalogController extends Controller
{
    /**
     * Tampilkan seluruh koleksi urut judul, bisa dicari.
     */
    public function __invoke(Request $request): View
    {
        $keyword = $request->validate(['q' => ['nullable', 'string', 'max:100']])['q'] ?? null;

        return view('catalog', [
            'keyword' => $keyword,
            'items' => Item::search($keyword)->orderBy('title')->paginate(12)->withQueryString(),
        ]);
    }
}
