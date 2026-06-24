@extends('layouts.public')

@section('title', 'Kak Technical Services')
@section('meta_description', 'Expert handyman services in Kampala, Uganda. Professional plumbing, electricals, carpentry, civil works, painting, tiling, roofing & landscaping. 12+ years experience.')
@section('og_title', 'Kak Technical Services - Expert Handyman in Kampala')
@section('og_image', asset('storage/media/hero-home.jpg'))

@section('content')

{{-- Hero Slider --}}
<section class="relative overflow-hidden" data-animate>
    <div class="relative h-screen min-h-[600px]">
@php
    $heroData = $sectionData['hero'] ?? null;
    $heroContent = $heroData?->content ?: [];
    $slides = !empty($heroContent['slides']) ? $heroContent['slides'] : [
        ['title' => 'Expert Handyman Services in Kampala', 'subtitle' => 'Plumbing • Electricals • Carpentry • Civil Works', 'description' => 'Professional solutions for your home and office. Quality workmanship guaranteed.'],
        ['title' => 'Track Your Projects in Real-Time', 'subtitle' => 'From Booking to Completion — Stay Informed', 'description' => 'Use our online tracker to monitor progress, view timelines, and communicate with your assigned team.'],
        ['title' => 'Quality Work, Every Time', 'subtitle' => 'Roofing • Painting • Tiling • Landscaping', 'description' => 'Over a decade of experience serving homes and businesses across Kampala.'],
    ];
    $heroImage = $heroData?->image?->url ?: 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?w=1600&q=80';
@endphp

        @foreach($slides as $index => $slide)
            <div data-slide
                 class="absolute inset-0 transition-all duration-700 ease-in-out {{ $index === 0 ? 'opacity-100 scale-100 z-10' : 'opacity-0 scale-95 z-0' }}"
                 style="transform: translateX(0)">
                <div class="absolute inset-0 bg-cover bg-center animate-kenburns" style="background-image: url('{{ $heroImage }}');"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-navy-950/90 via-navy-900/75 to-navy-950/85 dark:from-black/90 dark:via-navy-950/75 dark:to-black/85"></div>
                <div class="absolute inset-0 flex items-center">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                        <div class="max-w-3xl">
                            <div class="inline-block px-3 py-1 rounded-full bg-fire/20 text-fire text-xs font-semibold tracking-wider uppercase mb-4 border border-fire/30 backdrop-blur-sm">
                                Kak Technical Services Ltd
                            </div>
                            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white leading-tight mb-4">
                                {{ $slide['title'] }}
                            </h1>
                            <p class="text-lg sm:text-xl text-fire-light font-medium mb-3">
                                {{ $slide['subtitle'] ?? '' }}
                            </p>
                            <p class="text-base sm:text-lg text-navy-300 max-w-xl mb-8">
                                {{ $slide['description'] ?? $slide['desc'] ?? '' }}
                            </p>
                            <div class="flex flex-wrap gap-4">
                                <a href="{{ route('contact') }}" class="px-6 py-3 rounded-lg bg-gradient-to-r from-fire to-fire-dark text-white font-semibold hover:from-fire-dark hover:to-fire transition-all shadow-lg shadow-fire/20 hover:shadow-xl hover:shadow-fire/30">
                                    Get a Free Quote
                                </a>
                                <a href="{{ route('services') }}" class="px-6 py-3 rounded-lg border border-navy-400 text-navy-200 font-semibold hover:bg-white/5 transition-all">
                                    Our Services
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="absolute bottom-6 left-0 right-0 z-20">
            <div class="flex items-center justify-center gap-3">
                <button id="slide-prev" class="w-10 h-10 rounded-full bg-white/10 backdrop-blur-sm hover:bg-white/20 transition-colors flex items-center justify-center text-white">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
                </button>
                <div class="flex gap-2">
                    @foreach($slides as $index => $slide)
                        <button data-dot="{{ $index }}" class="w-2.5 h-2.5 rounded-full transition-all duration-300 {{ $index === 0 ? 'bg-fire w-6' : 'bg-navy-300' }}"></button>
                    @endforeach
                </div>
                <button id="slide-next" class="w-10 h-10 rounded-full bg-white/10 backdrop-blur-sm hover:bg-white/20 transition-colors flex items-center justify-center text-white">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                </button>
            </div>
        </div>
    </div>
</section>

{{-- Stats Bar --}}
<section class="relative bg-white dark:bg-navy-950 border-y border-navy-100 dark:border-white/10 shadow-sm" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            @php
                $statsData = $sectionData['stats']?->content ?: [];
                $statsItems = $statsData['items'] ?? [];
                $statIcons = [
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />',
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />',
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />',
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />',
                ];
                $stats = !empty($statsItems) ? $statsItems : [
                    ['number' => '12+', 'label' => 'Years Experience'],
                    ['number' => '500+', 'label' => 'Projects Completed'],
                    ['number' => '98%', 'label' => 'Client Satisfaction'],
                    ['number' => '24/7', 'label' => 'Emergency Support'],
                ];
            @endphp
            @foreach($stats as $i => $stat)
                <div class="text-center" data-animate>
                    <div class="w-11 h-11 rounded-full bg-fire/10 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-5 h-5 text-fire" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">{!! $statIcons[$i] ?? $statIcons[0] !!}</svg>
                    </div>
                    <div class="text-3xl sm:text-4xl font-bold text-fire mb-1">
                        <span data-counter="{{ preg_replace('/[^0-9]/', '', $stat['number']) }}" data-suffix="{{ preg_replace('/[0-9]/', '', $stat['number']) }}">{{ $stat['number'] }}</span>
                    </div>
                    <div class="text-sm text-navy-500 dark:text-white/60 font-medium">{{ $stat['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Clientelle --}}
<section class="relative bg-white dark:bg-navy-950 overflow-hidden py-12 border-b border-navy-100 dark:border-white/10" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-6">
            <span class="inline-block px-3 py-1 rounded-full bg-fire/10 text-fire text-xs font-semibold tracking-wider uppercase border border-fire/20">{{ $sectionData['clientele']?->title ?? 'Trusted By' }}</span>
        </div>
    </div>
    <div class="relative overflow-hidden">
        <div class="flex gap-16 items-center animate-marquee w-max">
            @php
                $clientsData = $sectionData['clientele']?->content['clients'] ?? [];
                $clientIcons = [
                    'M4 6h16M4 12h16m-7 6h7',
                    'M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21',
                    'M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z',
                    'M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.455 2.456L21.75 6l-1.036.259a3.375 3.375 0 0 0-2.455 2.456ZM16.894 20.567 16.5 21.75l-.394-1.183a2.25 2.25 0 0 0-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 0 0 1.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 0 0 1.423 1.423l1.183.394-1.183.394a2.25 2.25 0 0 0-1.423 1.423Z',
                    'M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21',
                    'M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z',
                    'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
                    'M15.59 14.37a6 6 0 0 1-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 0 0 6.16-12.12A14.98 14.98 0 0 0 9.631 8.41',
                ];
                $fallbackClients = [
                    ['name' => 'Stanbic Bank', 'icon' => $clientIcons[0]],
                    ['name' => 'MTN Uganda', 'icon' => $clientIcons[1]],
                    ['name' => 'Centenary Bank', 'icon' => $clientIcons[2]],
                    ['name' => 'Uganda Breweries', 'icon' => $clientIcons[3]],
                    ['name' => 'Airtel Uganda', 'icon' => $clientIcons[4]],
                    ['name' => 'Kampala City Council', 'icon' => $clientIcons[5]],
                    ['name' => 'Nile Breweries', 'icon' => $clientIcons[6]],
                    ['name' => 'Shell Uganda', 'icon' => $clientIcons[7]],
                ];
                $clients = !empty($clientsData) ? array_map(function($c, $i) use ($clientIcons) {
                    if (is_string($c)) {
                        return ['name' => $c, 'icon' => $clientIcons[$i % count($clientIcons)]];
                    }
                    return ['name' => $c['name'] ?? $c, 'icon' => $clientIcons[$i % count($clientIcons)]];
                }, $clientsData, array_keys($clientsData)) : $fallbackClients;
            @endphp
            @foreach($clients as $client)
                <div class="flex items-center gap-3 px-6 py-3 bg-navy-50 dark:bg-white/5 rounded-xl border border-navy-100 dark:border-white/10 whitespace-nowrap">
                    <svg class="w-5 h-5 text-fire" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $client['icon'] }}" /></svg>
                    <span class="text-sm font-medium text-navy-700 dark:text-white/80">{{ $client['name'] }}</span>
                </div>
            @endforeach
            @foreach($clients as $client)
                <div class="flex items-center gap-3 px-6 py-3 bg-navy-50 dark:bg-white/5 rounded-xl border border-navy-100 dark:border-white/10 whitespace-nowrap">
                    <svg class="w-5 h-5 text-fire" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $client['icon'] }}" /></svg>
                    <span class="text-sm font-medium text-navy-700 dark:text-white/80">{{ $client['name'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Services Overview --}}
<section class="relative bg-radial-circle from-white via-navy-50 to-white dark:from-black dark:via-navy-950/50 dark:to-black py-16 lg:py-24" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-12" data-animate>
            <span class="inline-block px-3 py-1 rounded-full bg-fire/10 text-fire text-xs font-semibold tracking-wider uppercase mb-3 border border-fire/20">{{ $sectionData['services']?->description ?? 'Our Expertise' }}</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-navy-800 dark:text-white mb-4">{{ $sectionData['services']?->title ?? 'Comprehensive Handyman Services' }}</h2>
            <p class="text-navy-500 dark:text-white/70 max-w-2xl mx-auto">{{ $sectionData['services']?->subtitle ?? 'From plumbing to landscaping, we handle all your property maintenance needs with professionalism and care.' }}</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
                $svcItems = $sectionData['services']?->content['items'] ?? [];
                $fallbackSvcs = [
                    ['icon' => 'wrench', 'title' => 'Plumbing', 'desc' => 'Pipe repairs, installations, drain cleaning & water heater services.', 'color' => 'from-fire to-fire-dark'],
                    ['icon' => 'zap', 'title' => 'Electricals', 'desc' => 'Wiring, installations, repairs, and safety inspections.', 'color' => 'from-fire-dark to-fire'],
                    ['icon' => 'hammer', 'title' => 'Carpentry', 'desc' => 'Custom furniture, cabinets, doors, and wood repairs.', 'color' => 'from-fire to-navy-600'],
                    ['icon' => 'building', 'title' => 'Civil Works', 'desc' => 'Construction, renovations, concrete work & foundations.', 'color' => 'from-navy-600 to-fire'],
                ];
                $svcIconMap = [
                    'wrench' => 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
                    'zap' => 'M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 0 0 2.25-2.25V6.75a2.25 2.25 0 0 0-2.25-2.25H6.75A2.25 2.25 0 0 0 4.5 6.75v10.5a2.25 2.25 0 0 0 2.25 2.25Z',
                    'hammer' => 'M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.455 2.456L21.75 6l-1.036.259a3.375 3.375 0 0 0-2.455 2.456ZM16.894 20.567 16.5 21.75l-.394-1.183a2.25 2.25 0 0 0-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 0 0 1.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 0 0 1.423 1.423l1.183.394-1.183.394a2.25 2.25 0 0 0-1.423 1.423Z',
                    'building' => 'M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3',
                ];
                $colors = ['from-fire to-fire-dark', 'from-fire-dark to-fire', 'from-fire to-navy-600', 'from-navy-600 to-fire', 'from-fire to-emerald-600', 'from-emerald-600 to-fire', 'from-navy-600 to-emerald-600', 'from-fire-dark to-navy-700'];
                $displaySvcs = !empty($svcItems) ? $svcItems : $fallbackSvcs;
            @endphp
            @foreach($displaySvcs as $i => $svc)
                <div class="group relative bg-white dark:bg-navy-950 rounded-xl p-6 border border-navy-100 dark:border-white/10 hover:border-fire/30 dark:hover:border-fire/30 transition-all duration-300 hover:shadow-xl hover:shadow-fire/5" data-animate>
                    <div class="w-12 h-12 rounded-lg bg-gradient-to-br {{ $colors[$i % count($colors)] }} flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $svcIconMap[$svc['icon'] ?? ''] ?? $svcIconMap['wrench'] }}" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-navy-800 dark:text-white mb-2">{{ $svc['title'] ?? '' }}</h3>
                    <p class="text-sm text-navy-500 dark:text-white/60">{{ $svc['description'] ?? $svc['desc'] ?? '' }}</p>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-8" data-animate>
            <a href="{{ route('services') }}" class="inline-flex items-center gap-2 text-fire font-semibold hover:gap-3 transition-all">
                View All Services
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
            </a>
        </div>
    </div>
</section>

{{-- Kanban Preview --}}
<section class="relative bg-radial-circle from-white via-fire/[0.02] to-white dark:from-black dark:via-navy-950/50 dark:to-black py-16 lg:py-24 overflow-hidden" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div data-animate>
                <span class="inline-block px-3 py-1 rounded-full bg-fire/10 text-fire text-xs font-semibold tracking-wider uppercase mb-3 border border-fire/20">{{ $sectionData['projects']?->content['badge'] ?? 'Project Tracker' }}</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-navy-800 dark:text-white mb-4">{{ $sectionData['projects']?->title ?? 'Track Your Projects in Real-Time' }}</h2>
                <p class="text-navy-500 dark:text-white/70 mb-6">{{ $sectionData['projects']?->description ?? 'Our web-based project tracking system lets you monitor every stage of your project — from booking to completion. Stay informed with live updates.' }}</p>
                <ul class="space-y-3 mb-8">
                    <li class="flex items-start gap-3">
                        <div class="w-5 h-5 rounded-full bg-fire/10 flex items-center justify-center mt-0.5 shrink-0"><svg class="w-3 h-3 text-fire" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg></div>
                        <span class="text-navy-600 dark:text-white/70 text-sm">View project status at a glance (Booked, In Progress, Review, Completed)</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-5 h-5 rounded-full bg-fire/10 flex items-center justify-center mt-0.5 shrink-0"><svg class="w-3 h-3 text-fire" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg></div>
                        <span class="text-navy-600 dark:text-white/70 text-sm">See assigned team members and project timelines</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-5 h-5 rounded-full bg-fire/10 flex items-center justify-center mt-0.5 shrink-0"><svg class="w-3 h-3 text-fire" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg></div>
                        <span class="text-navy-600 dark:text-white/70 text-sm">Filter projects by status for quick overview</span>
                    </li>
                </ul>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('projects') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-gradient-to-r from-fire to-fire-dark text-white font-semibold hover:from-fire-dark hover:to-fire transition-all shadow-lg shadow-fire/20 hover:shadow-xl hover:shadow-fire/30">
                        Open Project Tracker
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                    </a>
                    <a href="https://kak.pilotpager.xyz/login" target="_blank" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg border border-navy-300 dark:border-white/20 text-navy-600 dark:text-white/70 font-semibold hover:bg-navy-50 dark:hover:bg-white/5 transition-all">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" /></svg>
                        Launch Web App
                    </a>
                </div>
            </div>
            <div class="relative" data-animate>
                <div class="bg-white dark:bg-navy-950 shadow-lg shadow-fire/5 rounded-xl border border-navy-100 dark:border-white/10 p-4">
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-navy-50 dark:bg-white/5 rounded-lg p-3 border-l-4 border-l-navy-400">
                            <div class="text-xs text-navy-500 dark:text-white/60 font-medium mb-1">Booked</div>
                            <div class="text-navy-800 dark:text-white text-sm font-medium">Bathroom Plumbing</div>
                            <div class="text-xs text-navy-400 dark:text-white/50 mt-1">Jun 25</div>
                        </div>
                        <div class="bg-navy-50 dark:bg-white/5 rounded-lg p-3 border-l-4 border-l-fire">
                            <div class="text-xs text-fire font-medium mb-1">In Progress</div>
                            <div class="text-navy-800 dark:text-white text-sm font-medium">Office Wiring</div>
                            <div class="text-xs text-navy-400 dark:text-white/50 mt-1">Jun 20</div>
                        </div>
                        <div class="bg-navy-50 dark:bg-white/5 rounded-lg p-3 border-l-4 border-l-yellow-500">
                            <div class="text-xs text-yellow-600 dark:text-yellow-400 font-medium mb-1">Review</div>
                            <div class="text-navy-800 dark:text-white text-sm font-medium">Kitchen Tiling</div>
                            <div class="text-xs text-navy-400 dark:text-white/50 mt-1">Jun 18</div>
                        </div>
                        <div class="bg-navy-50 dark:bg-white/5 rounded-lg p-3 border-l-4 border-l-green-500">
                            <div class="text-xs text-green-600 dark:text-green-400 font-medium mb-1">Completed</div>
                            <div class="text-navy-800 dark:text-white text-sm font-medium">Roof Installation</div>
                            <div class="text-xs text-navy-400 dark:text-white/50 mt-1">Jun 10</div>
                        </div>
                    </div>
                </div>
                <div class="absolute -top-4 -right-4 w-24 h-24 bg-fire/5 rounded-full blur-xl"></div>
                <div class="absolute -bottom-4 -left-4 w-24 h-24 bg-fire/5 rounded-full blur-xl"></div>
            </div>
        </div>
    </div>
</section>

{{-- Gallery --}}
<section class="relative bg-radial-circle from-white via-fire/[0.02] to-white dark:from-black dark:via-navy-950/50 dark:to-black py-16 lg:py-24 overflow-hidden" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-12" data-animate>
            <span class="inline-block px-3 py-1 rounded-full bg-fire/10 text-fire text-xs font-semibold tracking-wider uppercase mb-3 border border-fire/20">{{ $sectionData['gallery']?->description ?? 'Our Work' }}</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-navy-800 dark:text-white mb-4">{{ $sectionData['gallery']?->title ?? 'Project Gallery' }}</h2>
            <p class="text-navy-500 dark:text-white/70 max-w-2xl mx-auto">{{ $sectionData['gallery']?->subtitle ?? 'Browse through some of our recent projects. Click any image to view full size.' }}</p>
        </div>

        @php
            $gallerySection = $sectionData['gallery']?->content['images'] ?? [];
            $gallery = [];
            if (!empty($gallerySection) && isset($gallerySection[0]['media_id'])) {
                foreach ($gallerySection as $gi) {
                    $media = \App\Models\Media::find($gi['media_id']);
                    if ($media) {
                        $gallery[] = [
                            'url' => $media->url,
                            'thumb' => $media->thumb_url,
                            'alt' => $gi['alt'] ?? $media->alt_text ?? '',
                            'h' => ['h-64', 'h-48', 'h-56', 'h-52', 'h-64', 'h-56', 'h-48', 'h-60', 'h-52', 'h-64'][count($gallery) % 10],
                        ];
                    }
                }
            }
            if (empty($gallery)) {
                $gallery = [
                ['url' => 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?w=1200&q=80', 'thumb' => 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?w=600&q=80', 'alt' => 'Professional tool set', 'h' => 'h-64'],
                ['url' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=1200&q=80', 'thumb' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=600&q=80', 'alt' => 'Project planning', 'h' => 'h-48'],
                ['url' => 'https://images.unsplash.com/photo-1504148455328-c376907d081c?w=1200&q=80', 'thumb' => 'https://images.unsplash.com/photo-1504148455328-c376907d081c?w=600&q=80', 'alt' => 'Construction site', 'h' => 'h-56'],
                ['url' => 'https://images.unsplash.com/photo-1589939705384-5185137a7f0f?w=1200&q=80', 'thumb' => 'https://images.unsplash.com/photo-1589939705384-5185137a7f0f?w=600&q=80', 'alt' => 'Plumbing work', 'h' => 'h-52'],
                ['url' => 'https://images.unsplash.com/photo-1621905252507-b35492cc74b4?w=1200&q=80', 'thumb' => 'https://images.unsplash.com/photo-1621905252507-b35492cc74b4?w=600&q=80', 'alt' => 'Electrical installation', 'h' => 'h-64'],
                ['url' => 'https://images.unsplash.com/photo-1613665813446-82a78c468a1d?w=1200&q=80', 'thumb' => 'https://images.unsplash.com/photo-1613665813446-82a78c468a1d?w=600&q=80', 'alt' => 'Carpentry work', 'h' => 'h-56'],
                ['url' => 'https://images.unsplash.com/photo-1588854337221-4cf9fa96059c?w=1200&q=80', 'thumb' => 'https://images.unsplash.com/photo-1588854337221-4cf9fa96059c?w=600&q=80', 'alt' => 'Painting job', 'h' => 'h-48'],
                ['url' => 'https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=1200&q=80', 'thumb' => 'https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=600&q=80', 'alt' => 'Roofing installation', 'h' => 'h-60'],
                ['url' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1200&q=80', 'thumb' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&q=80', 'alt' => 'Tiling project', 'h' => 'h-52'],
                ['url' => 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=1200&q=80', 'thumb' => 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=600&q=80', 'alt' => 'Landscaping design', 'h' => 'h-64'],
            ];
        }
        @endphp

        <div class="columns-2 md:columns-3 lg:columns-5 gap-4 space-y-4" data-animate>
            @foreach($gallery as $img)
                <div class="gallery-item break-inside-avoid cursor-pointer group relative overflow-hidden rounded-xl" data-gallery-img="{{ $img['url'] }}">
                    <img src="{{ $img['thumb'] }}"
                         alt="{{ $img['alt'] }}"
                         loading="lazy"
                         class="w-full {{ $img['h'] }} object-cover rounded-xl transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-navy-950/0 group-hover:bg-navy-950/50 transition-all duration-300 rounded-xl flex items-center justify-center">
                        <svg class="w-10 h-10 text-white opacity-0 group-hover:opacity-100 transition-all duration-300 scale-50 group-hover:scale-100" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607ZM13.5 10.5h-6" /></svg>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Lightbox Overlay --}}
<div id="lightbox" class="fixed inset-0 z-[100] bg-black/90 backdrop-blur-md hidden items-center justify-center p-4" onclick="closeLightbox(event)">
    <button onclick="closeLightbox()" class="absolute top-4 right-4 w-12 h-12 rounded-full bg-white/10 hover:bg-white/20 transition-colors flex items-center justify-center text-white z-10">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
    </button>
    <button onclick="prevLightbox()" class="absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 hover:bg-white/20 transition-colors flex items-center justify-center text-white">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
    </button>
    <button onclick="nextLightbox()" class="absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 hover:bg-white/20 transition-colors flex items-center justify-center text-white">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
    </button>
    <img id="lightbox-img" src="" alt="" class="max-w-full max-h-[90vh] object-contain rounded-xl shadow-2xl">
</div>

{{-- Why Choose Us --}}
<section class="relative bg-radial-circle from-white via-navy-50 to-white dark:from-black dark:via-navy-950/50 dark:to-black py-16 lg:py-24" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-12" data-animate>
            <span class="inline-block px-3 py-1 rounded-full bg-fire/10 text-fire text-xs font-semibold tracking-wider uppercase mb-3 border border-fire/20">{{ $sectionData['why-us']?->description ?? 'Why Choose Us' }}</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-navy-800 dark:text-white mb-4">{{ $sectionData['why-us']?->title ?? 'Built on Trust and Quality' }}</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @php
                $whyUsItems = $sectionData['why-us']?->content['items'] ?? [];
                $whyIconMap = [
                    'shield-check' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />',
                    'globe' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 0 1-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 0 0 6.16-12.12A14.98 14.98 0 0 0 9.631 8.41m5.96 5.96a14.926 14.926 0 0 1-5.841 2.58m-.119-8.54a6 6 0 0 0-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 0 0-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 0 1-2.448-2.448 14.9 14.9 0 0 1 .06-.312m-2.24 2.39a4.493 4.493 0 0 0-1.757 4.306 4.493 4.493 0 0 0 4.306-1.758M16.5 9a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z" />',
                    'bolt' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z" />',
                    'clock' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />',
                    'users' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />',
                ];
                $fallbackReasons = [
                    ['icon' => $whyIconMap['shield-check'], 'title' => 'Licensed & Insured', 'desc' => 'Fully licensed and insured for your peace of mind. All work meets Ugandan standards.'],
                    ['icon' => $whyIconMap['globe'], 'title' => 'Skilled Artisans', 'desc' => 'Our team consists of highly trained and experienced professionals in every trade.'],
                    ['icon' => $whyIconMap['bolt'], 'title' => 'Fast Response', 'desc' => 'We respond within 24 hours and complete projects on time, every time.'],
                ];
                $reasons = !empty($whyUsItems) ? array_map(function($item) use ($whyIconMap) {
                    return [
                        'icon' => $whyIconMap[$item['icon'] ?? ''] ?? $whyIconMap['shield-check'],
                        'title' => $item['title'] ?? '',
                        'desc' => $item['description'] ?? '',
                    ];
                }, $whyUsItems) : $fallbackReasons;
            @endphp
            @foreach($reasons as $reason)
                <div class="text-center p-6" data-animate>
                    <div class="w-14 h-14 rounded-full bg-gradient-to-br from-fire to-fire-dark flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">{!! $reason['icon'] !!}</svg>
                    </div>
                    <h3 class="text-lg font-semibold text-navy-800 dark:text-white mb-2">{{ $reason['title'] }}</h3>
                    <p class="text-sm text-navy-500 dark:text-white/60">{{ $reason['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="relative bg-gradient-to-r from-fire via-fire-dark to-fire dark:from-black dark:via-navy-950 dark:to-black py-16 overflow-hidden" data-animate>
    <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(circle at 30% 50%, rgba(255,255,255,0.3) 0%, transparent 50%), radial-gradient(circle at 70% 50%, rgba(255,255,255,0.1) 0%, transparent 50%);"></div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4" data-animate>{{ $sectionData['cta']?->title ?? 'Ready to Get Started?' }}</h2>
        <p class="text-white/80 mb-8 max-w-2xl mx-auto" data-animate>{{ $sectionData['cta']?->description ?? 'Contact us today for a free consultation and quote. We\'ll help you with all your handyman needs.' }}</p>
        <div class="flex flex-wrap justify-center gap-4" data-animate>
            <a href="{{ route('contact') }}" class="px-8 py-3.5 rounded-lg bg-white text-fire-dark font-semibold hover:bg-white/90 transition-all shadow-lg shadow-black/20 hover:shadow-xl">
                Get a Free Quote
            </a>
            <a href="tel:+256752691098" class="px-8 py-3.5 rounded-lg border border-white/40 text-white font-semibold hover:bg-white/10 transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" /></svg>
                Call +256 (0)752 691 098
            </a>
        </div>
    </div>
</section>

@endsection
