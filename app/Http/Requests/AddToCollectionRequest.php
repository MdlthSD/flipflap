<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddToCollectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'media_id' => ['required', 'integer', 'exists:media,id'],
            'status'   => ['sometimes', Rule::in(['plan_to_watch', 'watching', 'completed'])],
        ];
    }

    public function messages(): array
    {
        return [
            'media_id.required' => 'media_id wajib diisi',
            'media_id.exists'   => 'Media dengan ID tersebut tidak ditemukan',
            'status.in'         => 'Status harus salah satu dari: plan_to_watch, watching, completed',
        ];
    }
}
