<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    /**
     * GET /api/media
     * Query opsional: ?search=judul &type=anime &per_page=10
     */
    public function index(Request $request)
    {
        $media = Media::search($request->query('search'))
            ->ofType($request->query('type'))
            ->withCount('users')
            ->latest()
            ->paginate($request->integer('per_page', 10))
            ->withQueryString();

        return MediaResource::collection($media);
    }

    /**
     * GET /api/media/{media}
     * Detail media beserta pengguna yang mengoleksinya.
     */
    public function show(Media $media)
    {
        return new MediaResource($media->load('users')->loadCount('users'));
    }

    /**
     * POST /api/media
     */
    public function store(StoreMediaRequest $request)
    {
        $media = Media::create($request->validated());

        return (new MediaResource($media))
            ->additional(['message' => 'Media berhasil ditambahkan'])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * PATCH /api/media/{media}
     */
    public function update(StoreMediaRequest $request, Media $media)
    {
        $media->update($request->validated());

        return (new MediaResource($media))
            ->additional(['message' => 'Media berhasil diperbarui']);
    }

    /**
     * DELETE /api/media/{media}
     * Baris di pivot ikut terhapus karena cascadeOnDelete.
     */
    public function destroy(Media $media)
    {
        $media->delete();

        return response()->json(['message' => 'Media berhasil dihapus']);
    }
}
