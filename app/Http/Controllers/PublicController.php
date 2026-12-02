<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Service;
use App\Models\VillageProfile;
use App\Models\WebsiteSetting;
use App\Models\Resident;
use App\Models\Family;
use App\Models\VillageOfficial;

class PublicController extends Controller
{
    public function home()
    {
        $settings = WebsiteSetting::first();
        $profile = VillageProfile::first();
        $services = Service::where('is_active', true)->latest()->take(6)->get();
        $news = News::with('category')->where('status', 'published')->whereNotNull('published_at')->latest('published_at')->take(6)->get();
        $galleries = Gallery::where('is_published', true)->latest()->take(8)->get();

        return view('public.home', [
            'settings' => $settings,
            'profile' => $profile,
            'services' => $services,
            'news' => $news,
            'galleries' => $galleries,
            'statistics' => [
                'residents' => Resident::count(),
                'families' => Family::count(),
                'rt' => Resident::whereNotNull('rt')->distinct()->count('rt'),
                'rw' => Resident::whereNotNull('rw')->distinct()->count('rw'),
            ],
        ]);
    }

    public function profile()
    {
        return view('public.profile', [
            'settings' => WebsiteSetting::first(),
            'profile' => VillageProfile::first(),
            'officials' => VillageOfficial::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function services()
    {
        return view('public.services', [
            'settings' => WebsiteSetting::first(),
            'services' => Service::where('is_active', true)->latest()->get(),
        ]);
    }

    public function news()
    {
        return view('public.news.index', [
            'settings' => WebsiteSetting::first(),
            'news' => News::with('category')->where('status', 'published')->whereNotNull('published_at')->latest('published_at')->paginate(9),
        ]);
    }

    public function newsShow(News $news)
    {
        abort_unless($news->status === 'published', 404);

        return view('public.news.show', [
            'settings' => WebsiteSetting::first(),
            'news' => $news->load('category', 'author'),
        ]);
    }

    public function gallery()
    {
        return view('public.gallery', [
            'settings' => WebsiteSetting::first(),
            'galleries' => Gallery::where('is_published', true)->latest()->paginate(12),
        ]);
    }
}
