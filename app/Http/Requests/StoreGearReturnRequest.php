<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGearReturnRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'returned_at' => ['required', 'date', 'before_or_equal:today'],
            'condition' => ['required', 'in:baik,rusak_ringan,rusak_berat'],
            'damage_fee' => ['nullable', 'integer', 'min:0'],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'returned_at.before_or_equal' => 'Tanggal pengembalian tidak boleh di masa depan.',
            'condition.in' => 'Pilih kondisi alat yang tersedia.',
            'damage_fee.min' => 'Biaya kerusakan tidak boleh kurang dari nol.',
        ];
    }
}
