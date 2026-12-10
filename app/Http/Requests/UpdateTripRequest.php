<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTripRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'mountain_id'    => ['required', 'exists:mountains,id'],
            'title'          => ['required', 'string', 'max:150'],
            'departure_date' => ['required', 'date'],
            'return_date'    => ['required', 'date', 'after_or_equal:departure_date'],
            'meeting_point'  => ['required', 'string', 'max:150'],
            'price'          => ['required', 'integer', 'min:0'],
            'quota'          => ['required', 'integer', 'max:100', 'gte:' . ($this->route('trip')?->booked_count ?? 0)],
            'difficulty'     => ['required', 'in:pemula,menengah,sulit'],
            'description'    => ['nullable', 'string'],
            'status'         => ['required', 'in:buka,ditutup,selesai'],
        ];
    }

    public function messages(): array
    {
        return [
            'quota.gte' => 'Kuota tidak boleh di bawah jumlah peserta yang sudah booking.',
        ];
    }
}
