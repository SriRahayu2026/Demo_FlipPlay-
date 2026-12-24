<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    /**
     * Display a listing of media.
     */
    public function index(): AnonymousResourceCollection
    {
        $media = Media::with('users')
            ->when(request('search'), function ($query, $search) {
                $query->where('title', 'like', "%{$search}%");
            })
            ->orderBy('id', 'asc')
            ->get();

        return MediaResource::collection($media);
    }

    /**
     * Store a newly created media.
     */
    public function store(StoreMediaRequest $request): MediaResource
    {
        $validated = $request->validated();

        // Simpan poster ke storage/app/public/media
        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')->store('media', 'public');
        }

        $media = Media::create($validated);

        return new MediaResource($media);
    }

    /**
     * Display the specified media.
     */
    public function show(string $id): MediaResource
    {
        $media = Media::with('users')->findOrFail($id);

        return new MediaResource($media);
    }

    /**
     * Update the specified media.
     */
    public function update(
        UpdateMediaRequest $request,
        string $id
    ): MediaResource {
        $media = Media::findOrFail($id);

        $validated = $request->validated();

        // Jika ada poster baru, hapus poster lama dari folder media
        if ($request->hasFile('poster')) {
            if (
                $media->poster &&
                str_starts_with($media->poster, 'media/')
            ) {
                Storage::disk('public')->delete($media->poster);
            }

            // Simpan poster baru
            $validated['poster'] = $request->file('poster')->store('media', 'public');
        }

        $media->update($validated);

        return new MediaResource($media);
    }

    /**
     * Remove the specified media.
     */
    public function destroy(string $id): JsonResponse
    {
        $media = Media::findOrFail($id);

        $media->delete();

        return response()->json([
            'message' => 'Media berhasil dihapus.',
        ], 200);
    }
}
