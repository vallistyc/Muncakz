<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGearRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'         => ['required', 'string', 'max:100', 'unique:gears,name'],
            'category'     => ['required', 'string', 'max:50'],
            'price_per_day' => ['required', 'integer', 'min:0'],
            'stock'        => ['required', 'integer', 'min:0'],
            'description'  => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique'  => 'Nama alat sudah terdaftar.',
            'stock.min'    => 'Stok tidak boleh negatif.',
        ];
    }
}
