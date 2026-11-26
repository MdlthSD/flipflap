<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    protected $table = 'media';

    protected $fillable = [
        'title', 'type', 'genre', 'aura', 'episodes', 'release_year', 'rating', 'synopsis',
    ];

    protected $casts = [
        'episodes' => 'integer',
        'release_year' => 'integer',
        'rating' => 'float',
    ];

    /**
     * Relasi many-to-many: satu Media bisa dikoleksi banyak User.
     */
    public function users()
    {
        return $this->belongsToMany(User::class)
            ->withPivot('status')
            ->withTimestamps();
    }

    /**
     * Query scope: cari media berdasarkan judul.
     * Pemakaian: Media::search('naruto')->get();
     */
    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        return $query->when($keyword, fn ($q) => $q->where('title', 'like', "%{$keyword}%"));
    }

    /**
     * Query scope: filter berdasarkan jenis media (anime/manga/movie/series).
     */
    public function scopeOfType(Builder $query, ?string $type): Builder
    {
        return $query->when($type, fn ($q) => $q->where('type', $type));
    }
}
