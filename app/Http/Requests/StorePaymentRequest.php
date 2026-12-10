<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        /** @var \App\Models\Booking $booking */
        $booking = $this->route('booking');

        return [
            'amount'   => ['required', 'integer', 'min:' . $booking->total_price],
            'paid_at'  => ['required', 'date', 'before_or_equal:now'],
            'proof'    => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'amount.min'       => 'Nominal harus minimal sebesar total tagihan.',
            'paid_at.before_or_equal' => 'Tanggal bayar tidak boleh di masa depan.',
            'proof.required'   => 'Bukti transfer wajib diunggah.',
            'proof.mimes'      => 'Bukti harus berupa file JPG, PNG, atau PDF.',
            'proof.max'        => 'Ukuran file maksimal 2 MB.',
        ];
    }
}
