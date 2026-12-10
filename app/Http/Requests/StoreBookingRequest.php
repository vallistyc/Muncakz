<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'trip_id'                            => ['required', 'exists:trips,id'],
            'contact_phone'                      => ['required', 'string', 'max:20'],
            'notes'                              => ['nullable', 'string', 'max:500'],
            'participants'                       => ['required', 'array', 'min:1', 'max:10'],
            'participants.*.name'                => ['required', 'string', 'max:100'],
            'participants.*.gender'              => ['required', 'in:L,P'],
            'participants.*.birth_date'          => ['required', 'date', 'before:' . today()->subYears(15)->format('Y-m-d')],
            'participants.*.phone'               => ['required', 'string', 'max:20'],
            'participants.*.emergency_contact'   => ['required', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'participants.required'              => 'Minimal satu peserta harus diisi.',
            'participants.max'                   => 'Maksimal 10 peserta per booking.',
            'participants.*.name.required'       => 'Nama peserta wajib diisi.',
            'participants.*.birth_date.before'   => 'Peserta harus berusia minimal 15 tahun.',
            'participants.*.gender.in'           => 'Jenis kelamin tidak valid.',
            'participants.*.phone.required'      => 'Nomor HP peserta wajib diisi.',
            'participants.*.emergency_contact.required' => 'Kontak darurat wajib diisi.',
        ];
    }
}
