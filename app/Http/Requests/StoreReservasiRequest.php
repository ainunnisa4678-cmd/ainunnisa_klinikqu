<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPasien() ?? false;
    }

    public function rules(): array
    {
        return [
            'jadwal_dokter_id' => ['required', 'integer', 'exists:jadwal_dokters,id'],
            'keluhan' => ['nullable', 'string', 'max:2000'],
            'surat_rujukan' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'jadwal_dokter_id.required' => 'Jadwal dokter wajib dipilih.',
            'jadwal_dokter_id.integer' => 'Format jadwal dokter tidak valid.',
            'jadwal_dokter_id.exists' => 'Jadwal dokter tidak ditemukan.',
            'keluhan.max' => 'Keluhan maksimal 2000 karakter.',
            'surat_rujukan.file' => 'Surat rujukan harus berupa berkas yang valid.',
            'surat_rujukan.mimes' => 'Surat rujukan harus berformat PDF, JPG, atau JPEG.',
            'surat_rujukan.max' => 'Ukuran surat rujukan maksimal 2 MB.',
        ];
    }
}
