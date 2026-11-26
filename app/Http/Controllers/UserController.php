<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCollectionRequest;
use App\Http\Resources\MediaResource;
use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;

class UserController extends Controller
{
    /**
     * GET /api/users
     */
    public function index()
    {
        return UserResource::collection(User::withCount('media')->paginate(10));
    }

    /**
     * GET /api/users/{user}
     * Detail pengguna beserta koleksi medianya (eager loading).
     */
    public function show(User $user)
    {
        return new UserResource($user->load('media')->loadCount('media'));
    }

    /**
     * GET /api/users/{user}/collection
     * Daftar media di koleksi pengguna (ada status dari pivot).
     */
    public function collection(User $user)
    {
        return MediaResource::collection($user->media()->latest('media_user.created_at')->get());
    }

    /**
     * POST /api/users/{user}/collection
     * Body: { "media_id": 1, "status": "watching" }
     * Custom action: attach() ke pivot table.
     */
    public function addToCollection(AddToCollectionRequest $request, User $user)
    {
        $mediaId = $request->validated('media_id');

        // Cegah duplikat -> 409 Conflict
        if ($user->media()->where('media_id', $mediaId)->exists()) {
            return response()->json([
                'message' => 'Media sudah ada di koleksi pengguna ini',
            ], 409);
        }

        try {
            $user->media()->attach($mediaId, [
                'status' => $request->validated('status', 'plan_to_watch'),
            ]);
        } catch (UniqueConstraintViolationException $e) {
            // Lapis kedua: dua request bersamaan bisa sama-sama lolos cek exists() di atas.
            // Constraint unique(media_id, user_id) di database tetap menolak salah satunya,
            // dan kita ubah error-nya menjadi 409, bukan 500.
            return response()->json([
                'message' => 'Media sudah ada di koleksi pengguna ini',
            ], 409);
        }

        return (new UserResource($user->load('media')->loadCount('media')))
            ->additional(['message' => 'Media berhasil ditambahkan ke koleksi'])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * DELETE /api/users/{user}/collection/{media}
     * Custom action: detach() dari pivot table.
     */
    public function removeFromCollection(User $user, Media $media)
    {
        if (! $user->media()->where('media_id', $media->id)->exists()) {
            return response()->json([
                'message' => 'Media tidak ada di koleksi pengguna ini',
            ], 404);
        }

        $user->media()->detach($media->id);

        return response()->json([
            'message' => 'Media berhasil dihapus dari koleksi',
        ]);
    }
}
