<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $categories = [
            'Campus Events',
            'Clubs & Societies',
            'Academic & Research',
            'Global Partnerships',
            'Sports & Achievements',
            'Community & CSR',
        ];

        $query = News::where('is_published', true);

        // 1. Keyword Search (Title, Excerpt, Content, Organizer)
        if ($search = trim($request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'ILIKE', "%{$search}%")
                  ->orWhere('excerpt', 'ILIKE', "%{$search}%")
                  ->orWhere('content', 'ILIKE', "%{$search}%")
                  ->orWhere('organizer', 'ILIKE', "%{$search}%");
            });
        }

        // 2. Category Filter
        if ($category = $request->input('category')) {
            if ($category !== 'all') {
                $query->where('category', $category);
            }
        }

        // 3. Year Filter
        if ($year = $request->input('year')) {
            if ($year !== 'all') {
                $query->whereYear('published_date', (int) $year);
            }
        }

        // 4. Proper Ordering
        $sort = $request->input('sort', 'latest');
        match ($sort) {
            'oldest'  => $query->orderBy('published_date', 'asc')->orderBy('id', 'asc'),
            'popular' => $query->orderBy('views_count', 'desc')->orderBy('published_date', 'desc'),
            default   => $query->orderBy('published_date', 'desc')->orderBy('id', 'desc'),
        };

        // Featured story (only shown on first page when no active search/filter)
        $hasFilters = $request->filled('search') || ($request->filled('category') && $request->category !== 'all') || ($request->filled('year') && $request->year !== 'all');
        $featuredNews = null;

        if (!$hasFilters && $request->input('page', 1) == 1 && $sort === 'latest') {
            $featuredNews = News::where('is_published', true)
                ->orderBy('published_date', 'desc')
                ->orderBy('id', 'desc')
                ->first();

            if ($featuredNews) {
                $query->where('id', '!=', $featuredNews->id);
            }
        }

        $newsList = $query->paginate(9)->withQueryString();

        // Available years for dropdown
        $years = News::where('is_published', true)
            ->selectRaw('EXTRACT(YEAR FROM published_date) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        return view('news.index', compact(
            'newsList',
            'featuredNews',
            'categories',
            'years'
        ));
    }

    public function show(string $slug)
    {
        $article = News::with('images')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $article->increment('views_count');

        // Related news from the same category (or latest fallback)
        $relatedNews = News::where('is_published', true)
            ->where('id', '!=', $article->id)
            ->where('category', $article->category)
            ->orderBy('published_date', 'desc')
            ->take(3)
            ->get();

        if ($relatedNews->count() < 3) {
            $more = News::where('is_published', true)
                ->where('id', '!=', $article->id)
                ->whereNotIn('id', $relatedNews->pluck('id'))
                ->orderBy('published_date', 'desc')
                ->take(3 - $relatedNews->count())
                ->get();
            $relatedNews = $relatedNews->concat($more);
        }

        return view('news.show', compact('article', 'relatedNews'));
    }
}