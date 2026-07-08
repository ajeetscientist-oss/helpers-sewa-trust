<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use App\Http\Resources\GalleryAlbumResource;
use Inertia\Inertia;

class GalleryController extends Controller
{
    public function index()
    {
        $albums = GalleryAlbum::with('media')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return Inertia::render('Gallery/Index', [
            'albums' => GalleryAlbumResource::collection($albums),
        ]);
    }

    public function show(string $slug)
    {
        $album = GalleryAlbum::where('slug', $slug)
            ->with(['media' => function ($query) {
                $query->orderBy('sort_order', 'asc');
            }])
            ->firstOrFail();

        return Inertia::render('Gallery/Show', [
            'album' => new GalleryAlbumResource($album),
        ]);
    }
}
