<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTripRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'mountain_id'    => ['required', 'exists:mountains,id'],
            'title'          => ['required', 'string', 'max:150'],
            'departure_date' => ['required', 'date', 'after_or_equal:today'],
            'return_date'    => ['required', 'date', 'after_or_equal:departure_date'],
            'meeting_point'  => ['required', 'string', 'max:150'],
            'price'          => ['required', 'integer', 'min:0'],
            'quota'          => ['required', 'integer', 'min:1', 'max:100'],
            'difficulty'     => ['required', 'in:pemula,menengah,sulit'],
            'description'    => ['nullable', 'string'],
            'status'         => ['required', 'in:buka,ditutup'],
        ];
    }

    public function messages(): array
    {
        return [
            'mountain_id.required'    => 'Gunung wajib dipilih.',
            'mountain_id.exists'      => 'Gunung tidak ditemukan.',
            'departure_date.after_or_equal' => 'Tanggal berangkat tidak boleh di masa lalu.',
            'return_date.after_or_equal'    => 'Tanggal kembali tidak boleh sebelum tanggal berangkat.',
            'quota.min'               => 'Kuota minimal 1 peserta.',
            'quota.max'               => 'Kuota maksimal 100 peserta.',
            'difficulty.in'           => 'Kesulitan harus pemula, menengah, atau sulit.',
        ];
    }
}
