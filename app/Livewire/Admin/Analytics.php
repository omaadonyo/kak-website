<?php

namespace App\Livewire\Admin;

use App\Models\PageVisit;
use Livewire\Component;

class Analytics extends Component
{
    public $period = '7days';
    public $showAllPages = false;

    public function render()
    {
        $query = PageVisit::query();

        $now = now();
        $start = match ($this->period) {
            'today' => $now->copy()->startOfDay(),
            '7days' => $now->copy()->subDays(7),
            '30days' => $now->copy()->subDays(30),
            '90days' => $now->copy()->subDays(90),
            default => $now->copy()->subDays(7),
        };

        $query->where('visited_at', '>=', $start);

        $totalVisits = (clone $query)->count();
        $uniqueVisitors = (clone $query)->distinct('ip_address')->count('ip_address');
        $todayVisits = PageVisit::whereDate('visited_at', today())->count();
        $todayUnique = PageVisit::whereDate('visited_at', today())->distinct('ip_address')->count('ip_address');

        $topPages = (clone $query)
            ->selectRaw('page, count(*) as visits')
            ->groupBy('page')
            ->orderByDesc('visits')
            ->when(!$this->showAllPages, fn($q) => $q->limit(10))
            ->get();

        $byCountry = (clone $query)
            ->whereNotNull('country')
            ->selectRaw('country, count(*) as visits')
            ->groupBy('country')
            ->orderByDesc('visits')
            ->limit(10)
            ->get();

        $hourlyActivity = PageVisit::where('visited_at', '>=', $start)
            ->selectRaw("strftime('%H', visited_at) as hour, count(*) as visits")
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        $recentVisits = PageVisit::latest()->take(10)->get();

        return view('livewire.admin.analytics', [
            'totalVisits' => $totalVisits,
            'uniqueVisitors' => $uniqueVisitors,
            'todayVisits' => $todayVisits,
            'todayUnique' => $todayUnique,
            'topPages' => $topPages,
            'byCountry' => $byCountry,
            'hourlyActivity' => $hourlyActivity,
            'recentVisits' => $recentVisits,
        ])->layout('layouts.app', ['title' => 'Analytics']);
    }
}
