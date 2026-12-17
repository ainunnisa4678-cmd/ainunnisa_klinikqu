<?php

namespace App\Http\Requests;

use App\Models\Reservasi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateReservasiStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(Reservasi::STATUSES)],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status reservasi wajib dipilih.',
            'status.in' => 'Status reservasi tidak valid.',
        ];
    }
}
