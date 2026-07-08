<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Http\Resources\NewsResource;
use Illuminate\Http\Request;
use Inertia\Inertia;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::where('status', 'published')
            ->where('published_at', '<=', now())
            ->with('author')
            ->latest('published_at');

        if ($request->has('category') && $request->category !== '') {
            $query->where('category', $request->category);
        }

        $news = $query->paginate(9)->withQueryString();

        return Inertia::render('News/Index', [
            'news' => NewsResource::collection($news),
            'filters' => $request->only(['category']),
        ]);
    }

    public function show(string $slug)
    {
        $newsItem = News::where('slug', $slug)
            ->where('status', 'published')
            ->where('published_at', '<=', now())
            ->with('author')
            ->firstOrFail();

        // Get related news
        $relatedNews = News::where('status', 'published')
            ->where('id', '!=', $newsItem->id)
            ->where('category', $newsItem->category)
            ->latest('published_at')
            ->take(3)
            ->get();

        return Inertia::render('News/Show', [
            'newsItem' => new NewsResource($newsItem),
            'relatedNews' => NewsResource::collection($relatedNews),
        ]);
    }
}
