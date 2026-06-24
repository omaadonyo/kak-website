@extends('layouts.public')

@section('title', 'Project Tracker')
@section('meta_description', 'Track your Kak Technical Services projects in real-time. Monitor progress from booking to completion with our online project tracking system.')
@section('og_title', 'Project Tracker - Kak Technical Services')
@section('og_image', asset('storage/media/hero-projects.jpg'))

@section('content')

{{-- Hero --}}
<section class="relative overflow-hidden" data-animate>
    @php $heroBg = $sectionData['hero']?->image?->url ?: 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=1600&q=80'; @endphp
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ $heroBg }}'); background-attachment: fixed;"></div>
    <div class="absolute inset-0 bg-navy-950/80 dark:bg-black/80"></div>
    <div class="relative z-10 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div data-animate>
                <span class="inline-block px-3 py-1 rounded-full bg-fire/20 text-fire text-xs font-semibold tracking-wider uppercase mb-3 border border-fire/30">{{ $sectionData['hero']?->content['badge'] ?? 'Web App' }}</span>
                <h1 class="text-4xl sm:text-5xl font-bold text-white mb-4">{{ $sectionData['hero']?->title ?? 'Project Tracker' }}</h1>
                <p class="text-lg text-white/80 max-w-3xl mx-auto">{{ $sectionData['hero']?->description ?? 'Monitor your projects in real-time. From booking to completion, stay informed every step of the way.' }}</p>
            </div>
        </div>
    </div>
</section>

{{-- Tracker --}}
<section class="relative bg-radial-circle from-navy-50 via-white to-navy-50 dark:from-black dark:via-navy-950/50 dark:to-black py-12 lg:py-16" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        {{-- Filters --}}
        <div class="flex flex-wrap items-center gap-3 mb-8" data-animate>
            <span class="text-sm font-medium text-navy-600 dark:text-white/70 mr-2">Filter:</span>
            <button data-filter="all" class="px-4 py-2 rounded-lg text-sm font-medium bg-fire text-white transition-all">All Projects</button>
            <button data-filter="booked" class="px-4 py-2 rounded-lg text-sm font-medium bg-navy-100 dark:bg-navy-950 text-navy-700 dark:text-white/80 hover:bg-navy-200 dark:hover:bg-white/10 transition-all">Booked</button>
            <button data-filter="in-progress" class="px-4 py-2 rounded-lg text-sm font-medium bg-navy-100 dark:bg-navy-950 text-navy-700 dark:text-white/80 hover:bg-navy-200 dark:hover:bg-white/10 transition-all">In Progress</button>
            <button data-filter="review" class="px-4 py-2 rounded-lg text-sm font-medium bg-navy-100 dark:bg-navy-950 text-navy-700 dark:text-white/80 hover:bg-navy-200 dark:hover:bg-white/10 transition-all">Review</button>
            <button data-filter="completed" class="px-4 py-2 rounded-lg text-sm font-medium bg-navy-100 dark:bg-navy-950 text-navy-700 dark:text-white/80 hover:bg-navy-200 dark:hover:bg-white/10 transition-all">Completed</button>
        </div>

        <div id="project-board" data-animate>
            {{-- Rendered by JS --}}
        </div>

        {{-- Info --}}
        <div class="mt-12 bg-white dark:bg-navy-950 border border-navy-100 dark:border-white/10 rounded-xl p-6" data-animate>
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-lg bg-navy-100 dark:bg-white/5 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-navy-600 dark:text-white/70" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" /></svg>
                </div>
                <div>
                    <h3 class="font-semibold text-navy-800 dark:text-white text-sm mb-1">About This Tracker</h3>
                    <p class="text-sm text-navy-500 dark:text-white/60">This is a live project tracking board. Each project moves through stages: <span class="text-navy-700 dark:text-white/80 font-medium">Booked</span> &rarr; <span class="text-fire font-medium">In Progress</span> &rarr; <span class="text-yellow-600 dark:text-yellow-400 font-medium">Review</span> &rarr; <span class="text-green-600 dark:text-green-400 font-medium">Completed</span>. You can filter by status to see exactly where your project stands.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
