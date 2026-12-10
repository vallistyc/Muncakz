<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateGearRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'         => ['required', 'string', 'max:100', Rule::unique('gears', 'name')->ignore($this->route('gear'))],
            'category'     => ['required', 'string', 'max:50'],
            'price_per_day' => ['required', 'integer', 'min:0'],
            'stock'        => ['required', 'integer', 'min:0'],
            'description'  => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'Nama alat sudah dipakai alat lain.',
            'stock.min'   => 'Stok tidak boleh negatif.',
        ];
    }
}
