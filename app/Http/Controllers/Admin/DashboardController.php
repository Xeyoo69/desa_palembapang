<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Family;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Resident;
use App\Models\ServiceRequest;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'residents' => Resident::count(),
                'families' => Family::count(),
                'news' => News::count(),
                'requests' => ServiceRequest::count(),
                'galleries' => Gallery::count(),
            ],
            'latestNews' => News::with('category')->latest()->take(5)->get(),
            'activities' => ActivityLog::with('user')->latest()->take(8)->get(),
            'genderStats' => Resident::selectRaw('gender, count(*) as total')->groupBy('gender')->pluck('total', 'gender'),
        ]);
    }
}
