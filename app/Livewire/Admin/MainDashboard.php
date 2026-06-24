<?php

namespace App\Livewire\Admin;

use App\Models\Media;
use App\Models\PageSection;
use App\Models\PageVisit;
use App\Models\Post;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class MainDashboard extends Component
{
    public function render()
    {
        $totalMedia = Media::count();
        $totalSections = PageSection::count();
        $totalPages = PageSection::select('page')->distinct()->count();
        $storageUsed = Media::sum('size');
        $recentMedia = Media::latest()->take(6)->get();
        $pages = PageSection::PAGES;
        $pageCounts = [];
        foreach ($pages as $p) {
            $pageCounts[$p] = PageSection::where('page', $p)->count();
        }
        $recentSections = PageSection::latest()->take(5)->get();

        $totalVisits = PageVisit::count();
        $uniqueVisitors = PageVisit::distinct('ip_address')->count('ip_address');
        $todayVisits = PageVisit::whereDate('visited_at', today())->count();
        $totalPosts = Post::count();
        $publishedPosts = Post::where('is_published', true)->count();
        $latestPosts = Post::latest()->take(5)->get();

        $topPages = PageVisit::selectRaw('page, count(*) as visits')
            ->groupBy('page')
            ->orderByDesc('visits')
            ->limit(5)
            ->get();

        return view('livewire.admin.main-dashboard', [
            'totalMedia' => $totalMedia,
            'totalSections' => $totalSections,
            'totalPages' => $totalPages,
            'storageUsed' => $storageUsed,
            'recentMedia' => $recentMedia,
            'pages' => $pages,
            'pageCounts' => $pageCounts,
            'recentSections' => $recentSections,
            'totalVisits' => $totalVisits,
            'uniqueVisitors' => $uniqueVisitors,
            'todayVisits' => $todayVisits,
            'totalPosts' => $totalPosts,
            'publishedPosts' => $publishedPosts,
            'latestPosts' => $latestPosts,
            'topPages' => $topPages,
        ])->layout('layouts.app', ['title' => 'CMS Dashboard']);
    }
}
