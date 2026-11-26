<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Satu Form Request dipakai untuk POST (required) dan PATCH (sometimes).

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isPatch = $this->isMethod('PATCH') || $this->isMethod('PUT');
        $req = $isPatch ? 'sometimes' : 'required';

        // Saat update, judul milik media itu sendiri tidak dianggap duplikat
        $mediaId = $this->route('media')?->id;

        return [
            'title'        => [$req, 'string', 'max:255', Rule::unique('media', 'title')->ignore($mediaId)],
            'type'         => [$req, Rule::in(['anime', 'manga', 'movie', 'series'])],
            'genre'        => [$req, 'string', 'max:100'],
            'aura'         => ['nullable', 'string', 'max:50'],
            'episodes'     => ['nullable', 'integer', 'min:1'],
            'release_year' => ['nullable', 'integer', 'min:1900', 'max:' . (date('Y') + 2)],
            'rating'       => ['nullable', 'numeric', 'between:0,10'],
            'synopsis'     => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'   => 'Judul media wajib diisi',
            'title.unique'     => 'Judul media sudah terdaftar di FlipPlay',
            'type.required'    => 'Jenis media wajib diisi',
            'type.in'          => 'Jenis media harus salah satu dari: anime, manga, movie, series',
            'genre.required'   => 'Genre wajib diisi',
            'episodes.integer' => 'Jumlah episode harus berupa angka',
            'rating.between'   => 'Rating harus di antara 0 sampai 10',
        ];
    }
}
