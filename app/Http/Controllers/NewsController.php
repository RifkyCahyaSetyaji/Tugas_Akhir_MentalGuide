<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Display a listing of the published news.
     */
    public function index(Request $request)
    {
        $query = News::where('status', 'published')->latest();

        // Search filter
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Tag filter
        if ($request->filled('tag')) {
            $query->where('tags', 'like', '%' . $request->tag . '%');
        }

        // Get highlighted news (for the hero/featured section)
        $featuredNews = News::where('status', 'published')
            ->where('is_highlight', true)
            ->latest()
            ->first();

        // If no highlight news, get the latest published news as featured
        if (!$featuredNews) {
            $featuredNews = News::where('status', 'published')->latest()->first();
        }

        // Exclude featured news from the main listing to avoid duplication
        if ($featuredNews) {
            $query->where('id', '!=', $featuredNews->id);
        }

        $news = $query->paginate(6)->withQueryString();

        // Get categories with count
        $categories = News::where('status', 'published')
            ->select('category')
            ->selectRaw('count(*) as count')
            ->groupBy('category')
            ->get();

        return view('news.index', compact('news', 'featuredNews', 'categories'));
    }

    /**
     * Display the specified news article.
     */
    public function show($id)
    {
        $article = News::where('status', 'published')->findOrFail($id);

        // Get related articles (same category, excluding current)
        $relatedArticles = News::where('status', 'published')
            ->where('category', $article->category)
            ->where('id', '!=', $article->id)
            ->latest()
            ->take(3)
            ->get();

        // If not enough related articles, pad with latest news
        if ($relatedArticles->count() < 3) {
            $excludeIds = $relatedArticles->pluck('id')->push($article->id)->toArray();
            $latestNews = News::where('status', 'published')
                ->whereNotIn('id', $excludeIds)
                ->latest()
                ->take(3 - $relatedArticles->count())
                ->get();
            $relatedArticles = $relatedArticles->concat($latestNews);
        }

        return view('news.show', compact('article', 'relatedArticles'));
    }
}
