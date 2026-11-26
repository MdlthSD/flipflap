<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'title'        => $this->title,
            'type'         => $this->type,
            'genre'        => $this->genre,
            'aura'         => $this->aura,
            'episodes'     => $this->episodes,
            'release_year' => $this->release_year,
            'rating'       => $this->rating,
            'synopsis'     => $this->synopsis,

            // Muncul hanya jika dipanggil dengan withCount('users')
            'collected_by_count' => $this->whenCounted('users'),

            // Muncul hanya jika relasi users di-load (eager loading)
            'collected_by' => $this->whenLoaded('users', function () {
                return $this->users->map(fn ($user) => [
                    'id'       => $user->id,
                    'name'     => $user->name,
                    'status'   => $user->pivot->status,
                    'added_at' => $user->pivot->created_at?->toDateTimeString(),
                ]);
            }),

            // Muncul saat media diambil dari sisi koleksi pengguna
            'collection_status' => $this->whenPivotLoaded('media_user', fn () => $this->pivot->status),

            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}
