<?php

namespace App\Http\Requests;

use Carbon\CarbonImmutable;
use Illuminate\Foundation\Http\FormRequest;

class StoreRentalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => [
                'required',
                'date',
                'after_or_equal:start_date',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $startValue = $this->input('start_date');

                    if (
                        ! is_string($startValue)
                        || strtotime($startValue) === false
                        || ! is_string($value)
                        || strtotime($value) === false
                    ) {
                        return;
                    }

                    $start = CarbonImmutable::parse($startValue);
                    $end = CarbonImmutable::parse($value);

                    if ($start->diffInDays($end, false) > 13) {
                        $fail('Lama sewa maksimal 14 hari.');
                    }
                },
            ],
            'items' => ['required', 'array', 'min:1'],
            'items.*.gear_id' => ['required', 'exists:gears,id', 'distinct'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'start_date.after_or_equal' => 'Tanggal mulai tidak boleh di masa lalu.',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'items.required' => 'Pilih minimal satu alat.',
            'items.*.gear_id.distinct' => 'Alat yang sama hanya boleh dipilih satu kali.',
            'items.*.qty.min' => 'Jumlah setiap alat minimal satu.',
        ];
    }
}
