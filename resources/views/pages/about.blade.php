@extends('layouts.public')

@section('title', 'About Us')
@section('meta_description', 'Learn about Kak Technical Services - trusted handyman company in Kampala with 12+ years of experience in plumbing, electrical, carpentry and civil works.')
@section('og_title', 'About Us - Kak Technical Services')
@section('og_image', asset('storage/media/hero-about.jpg'))

@section('content')

{{-- Hero --}}
<section class="relative overflow-hidden" data-animate>
    @php $heroBg = $sectionData['hero']?->image?->url ?: 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=1600&q=80'; @endphp
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ $heroBg }}'); background-attachment: fixed;"></div>
    <div class="absolute inset-0 bg-navy-950/80 dark:bg-black/80"></div>
    <div class="relative z-10 py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div data-animate>
                <span class="inline-block px-3 py-1 rounded-full bg-fire/20 text-fire text-xs font-semibold tracking-wider uppercase mb-3 border border-fire/30">{{ $sectionData['hero']?->content['badge'] ?? 'About Us' }}</span>
                <h1 class="text-4xl sm:text-5xl font-bold text-white mb-4">{{ $sectionData['hero']?->title ?? 'Who We Are' }}</h1>
                <p class="text-lg text-white/80 max-w-3xl mx-auto">{{ $sectionData['hero']?->description ?? 'Kak Technical Services Limited is a trusted handyman services company dedicated to delivering quality workmanship across Kampala, Uganda.' }}</p>
            </div>
        </div>
    </div>
</section>

{{-- Story --}}
<section class="relative bg-radial-circle from-white via-navy-50 to-white dark:from-black dark:via-navy-950/50 dark:to-black py-16 lg:py-24" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div data-animate>
                <h2 class="text-3xl font-bold text-navy-800 dark:text-white mb-6">{{ $sectionData['story']?->title ?? 'Our Story' }}</h2>
                <div class="space-y-4 text-navy-600 dark:text-white/70">
                    @php
                        $storyParagraphs = $sectionData['story']?->description ? explode("\n\n", $sectionData['story']->description) : ['Founded with a vision to provide reliable, professional handyman services in Kampala, Kak Technical Services Limited has grown to become a trusted name in the industry. With over 12 years of experience, we have completed hundreds of projects ranging from simple repairs to complex renovations.', 'Our team of skilled artisans brings expertise in plumbing, electricals, carpentry, civil works, painting, tiling, roofing, and landscaping. We pride ourselves on our attention to detail, punctuality, and commitment to customer satisfaction.', 'Located at Plot 6 Vubya Road, we serve both residential and commercial clients across Kampala and surrounding areas.'];
                    @endphp
                    @foreach($storyParagraphs as $p)
                        <p>{{ $p }}</p>
                    @endforeach
                </div>
            </div>
            <div class="relative" data-animate>
                @php
                    $storyStats = $sectionData['story']?->content['stats'] ?? [];
                @endphp
                @if(!empty($storyStats))
                    <div class="bg-gradient-to-br from-fire to-fire-dark rounded-2xl p-1">
                        <div class="bg-white dark:bg-navy-950 rounded-xl p-8">
                            <div class="grid grid-cols-2 gap-6">
                                @foreach($storyStats as $s)
                                    <div class="text-center">
                                        <div class="text-3xl font-bold text-fire">{{ $s['number'] }}</div>
                                        <div class="text-sm text-navy-500 dark:text-white/60">{{ $s['label'] }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @else
                    <div class="bg-gradient-to-br from-fire to-fire-dark rounded-2xl p-1">
                        <div class="bg-white dark:bg-navy-950 rounded-xl p-8">
                            <div class="grid grid-cols-2 gap-6">
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-fire">12+</div>
                                    <div class="text-sm text-navy-500 dark:text-white/60">Years in Business</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-fire">500+</div>
                                    <div class="text-sm text-navy-500 dark:text-white/60">Projects Done</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-fire">50+</div>
                                    <div class="text-sm text-navy-500 dark:text-white/60">Expert Staff</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-fire">98%</div>
                                    <div class="text-sm text-navy-500 dark:text-white/60">Happy Clients</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Mission & Vision --}}
<section class="bg-white dark:bg-navy-950 py-16 lg:py-24" data-animate>
    @php $mv = $sectionData['mission']?->content ?? []; @endphp
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-8">
            <div class="bg-gradient-to-br from-fire/[0.03] to-white dark:from-fire/5 dark:to-navy-950 rounded-xl border border-fire/10 dark:border-white/10 p-8" data-animate>
                <div class="w-12 h-12 rounded-lg bg-fire/10 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-fire" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 0 1-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 0 0 6.16-12.12A14.98 14.98 0 0 0 9.631 8.41m5.96 5.96a14.926 14.926 0 0 1-5.841 2.58m-.119-8.54a6 6 0 0 0-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 0 0-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 0 1-2.448-2.448 14.9 14.9 0 0 1 .06-.312m-2.24 2.39a4.493 4.493 0 0 0-1.757 4.306 4.493 4.493 0 0 0 4.306-1.758M16.5 9a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z" /></svg>
                </div>
                <h3 class="text-xl font-bold text-navy-800 dark:text-white mb-3">{{ $mv['mission']['title'] ?? 'Our Mission' }}</h3>
                <p class="text-navy-500 dark:text-white/70">{{ $mv['mission']['description'] ?? 'To provide exceptional handyman services that exceed client expectations through quality workmanship, reliability, and professional integrity.' }}</p>
            </div>
            <div class="bg-gradient-to-br from-fire/[0.03] to-white dark:from-fire/5 dark:to-navy-950 rounded-xl border border-fire/10 dark:border-white/10 p-8" data-animate>
                <div class="w-12 h-12 rounded-lg bg-fire/10 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-fire" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z" /></svg>
                </div>
                <h3 class="text-xl font-bold text-navy-800 dark:text-white mb-3">{{ $mv['vision']['title'] ?? 'Our Vision' }}</h3>
                <p class="text-navy-500 dark:text-white/70">{{ $mv['vision']['description'] ?? 'To be Uganda\'s most trusted handyman services company, setting the standard for quality and professionalism in the industry.' }}</p>
            </div>
        </div>
    </div>
</section>

{{-- Values --}}
<section class="relative bg-radial-circle from-white via-navy-50 to-white dark:from-black dark:via-navy-950/50 dark:to-black py-16 lg:py-24" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-12" data-animate>
            <span class="inline-block px-3 py-1 rounded-full bg-fire/10 text-fire text-xs font-semibold tracking-wider uppercase mb-3 border border-fire/20">{{ $sectionData['values']?->description ?? 'Our Values' }}</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-navy-800 dark:text-white mb-4">{{ $sectionData['values']?->title ?? 'What We Stand For' }}</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
                $valItems = $sectionData['values']?->content['items'] ?? [
                    ['title' => 'Quality', 'description' => 'We never compromise on quality. Every job is done right the first time.'],
                    ['title' => 'Integrity', 'description' => 'Honest pricing, transparent communication, and ethical practices.'],
                    ['title' => 'Reliability', 'description' => 'We show up on time and deliver as promised, every single time.'],
                    ['title' => 'Teamwork', 'description' => 'Our skilled team works together seamlessly to achieve the best results.'],
                ];
                $valIcons = [
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />',
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />',
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z" />',
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />',
                ];
            @endphp
            @foreach($valItems as $i => $value)
                <div class="bg-white dark:bg-navy-950 rounded-xl p-6 border border-navy-100 dark:border-white/10 hover:border-fire/30 transition-all" data-animate>
                    <div class="w-10 h-10 rounded-lg bg-fire/10 flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-fire" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">{!! $valIcons[$i] ?? $valIcons[0] !!}</svg>
                    </div>
                    <h3 class="font-semibold text-navy-800 dark:text-white mb-2">{{ $value['title'] }}</h3>
                    <p class="text-sm text-navy-500 dark:text-white/60">{{ $value['description'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Location --}}
@php $ctaContent = $sectionData['cta']?->content ?? []; @endphp
<section class="bg-gradient-to-r from-fire to-fire-dark dark:from-black dark:via-navy-950 dark:to-black py-16" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center" data-animate>
            <h2 class="text-3xl font-bold text-white mb-4">{{ $sectionData['cta']?->title ?? 'Visit Our Office' }}</h2>
            <p class="text-white/80 mb-2">{{ $sectionData['cta']?->description ?? 'Plot 6 Vubya Road, Kampala, Uganda' }}</p>
            <p class="text-white/60">{{ $ctaContent['po_box'] ?? 'P.O. Box 12087, Kampala, Uganda' }}</p>
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 mt-6 text-white font-semibold border border-white/30 px-6 py-2.5 rounded-lg hover:bg-white/10 transition-all">
                Get in Touch
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
            </a>
        </div>
    </div>
</section>

@endsection
