<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRentalRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'start_date'       => ['required', 'date', 'after_or_equal:today'],
            'end_date'         => ['required', 'date', 'after_or_equal:start_date'],
            'items'            => ['required', 'array', 'min:1'],
            'items.*.gear_id'  => ['required', 'exists:gears,id'],
            'items.*.qty'      => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'start_date.after_or_equal' => 'Tanggal mulai tidak boleh di masa lalu.',
            'end_date.after_or_equal'   => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'items.required'            => 'Pilih minimal satu alat.',
            'items.*.gear_id.exists'    => 'Alat tidak ditemukan.',
            'items.*.qty.min'           => 'Jumlah minimal 1.',
        ];
    }
}
