<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi form peminjaman. Hak akses dicek di route (`can:manage-loans`).
 */
class StoreLoanRequest extends FormRequest
{
    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'member_id' => ['bail', 'required', 'integer', Rule::exists('users', 'id')->where('role', UserRole::Member->value)],
            'loan_date' => ['bail', 'required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'item_ids' => ['bail', 'required', 'array'],
            'item_ids.*' => ['bail', 'integer', 'distinct', 'exists:items,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'member_id.*' => 'Pilih anggota yang terdaftar.',
            'loan_date.before_or_equal' => 'Tanggal pinjam tidak boleh setelah hari ini.',
            'loan_date.*' => 'Isi tanggal pinjam yang valid.',
            'item_ids.required' => 'Pilih minimal satu koleksi.',
            'item_ids.*' => 'Koleksi yang dipilih tidak valid.',
        ];
    }
}
