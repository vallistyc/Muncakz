<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMountainRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'           => ['required', 'string', 'max:100', Rule::unique('mountains', 'name')->ignore($this->route('mountain'))],
            'province'       => ['required', 'string', 'max:100'],
            'regency'        => ['nullable', 'string', 'max:100'],
            'elevation_masl' => ['required', 'integer', 'min:100', 'max:6000'],
            'basecamp'       => ['nullable', 'string', 'max:150'],
            'description'    => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'           => 'Nama gunung wajib diisi.',
            'name.unique'             => 'Nama gunung sudah dipakai gunung lain.',
            'elevation_masl.min'      => 'Ketinggian minimal 100 mdpl.',
            'elevation_masl.max'      => 'Ketinggian maksimal 6000 mdpl.',
        ];
    }
}
