<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'    => $this->id,
            'name'  => $this->name,
            'email' => $this->email,
            'collection_count' => $this->whenCounted('media'),
            'collection' => $this->whenLoaded('media', function () {
                return $this->media->map(fn ($media) => [
                    'id'       => $media->id,
                    'title'    => $media->title,
                    'type'     => $media->type,
                    'genre'    => $media->genre,
                    'status'   => $media->pivot->status,
                    'added_at' => $media->pivot->created_at?->toDateTimeString(),
                ]);
            }),
        ];
    }
}
