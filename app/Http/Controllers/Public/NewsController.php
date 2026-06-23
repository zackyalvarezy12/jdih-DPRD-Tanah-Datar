<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Support\Facades\Cache;

class NewsController extends Controller
{
    public function index()
    {
        $type = request('type');
        $newsQuery = News::published();

        if ($type) {
            $newsQuery->where('type', $type);
        }

        $news = (clone $newsQuery)->latest('published_at')->paginate(9);
        $latestNews = Cache::remember('public.news.latest', 300, function () use ($newsQuery) {
            return (clone $newsQuery)->latest('published_at')->limit(3)->get();
        });

        return view('public.news.index', compact('news', 'latestNews'));
    }

    public function show(string $slug)
    {
        $news = News::published()->where('slug', $slug)->firstOrFail();
        $news->increment('view_count');
        
        // Get related news (same category or recent news)
        $relatedNews = News::published()
            ->where('id', '!=', $news->id)
            ->latest('published_at')
            ->limit(4)
            ->get();
        
        $latestNews = Cache::remember('public.news.latest', 300, function () use ($news) {
            return News::published()->where('id', '!=', $news->id)->latest('published_at')->limit(3)->get();
        });

        return view('public.news.show', compact('news', 'relatedNews', 'latestNews'));
    }
}