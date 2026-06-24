@extends('layouts.public')

@section('title', 'How It Works')
@section('meta_description', 'Getting started with Kak Technical Services is easy. Book a service, we assess, work commences, track online, and completion. Simple 5-step process.')
@section('og_title', 'How It Works - Kak Technical Services')
@section('og_image', asset('storage/media/hero-how-it-works.jpg'))

@section('content')

{{-- Hero --}}
<section class="relative overflow-hidden" data-animate>
    @php $heroBg = $sectionData['hero']?->image?->url ?: 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=1600&q=80'; @endphp
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ $heroBg }}'); background-attachment: fixed;"></div>
    <div class="absolute inset-0 bg-navy-950/80 dark:bg-black/80"></div>
    <div class="relative z-10 py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div data-animate>
                <span class="inline-block px-3 py-1 rounded-full bg-fire/20 text-fire text-xs font-semibold tracking-wider uppercase mb-3 border border-fire/30">{{ $sectionData['hero']?->content['badge'] ?? 'Simple Process' }}</span>
                <h1 class="text-4xl sm:text-5xl font-bold text-white mb-4">{{ $sectionData['hero']?->title ?? 'How It Works' }}</h1>
                <p class="text-lg text-white/80 max-w-3xl mx-auto">{{ $sectionData['hero']?->description ?? 'Getting started with Kak Technical Services is easy. Here\'s how our process works.' }}</p>
            </div>
        </div>
    </div>
</section>

{{-- Steps --}}
<section class="relative bg-radial-circle from-white via-navy-50 to-white dark:from-black dark:via-navy-950/50 dark:to-black py-16 lg:py-24" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="relative">
            <div class="hidden lg:block absolute left-1/2 top-0 bottom-0 w-0.5 bg-gradient-to-b from-fire via-navy-500 to-fire -translate-x-1/2"></div>

            @php
                $steps = [
                    ['num' => '01', 'title' => 'Book a Service', 'desc' => 'Reach out to us via phone, email, or our contact form. Tell us about the service you need. We\'ll listen carefully to understand your requirements and provide a transparent quote.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />', 'color' => 'from-fire to-fire-dark'],
                    ['num' => '02', 'title' => 'We Visit & Assess', 'desc' => 'Our skilled team visits your location at a scheduled time. We conduct a thorough assessment of the work needed, discuss options, and finalize the scope of work.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m5.231 13.481L15 17.25m-4.5-15H5.625c-.621 0-1.125.504-1.125 1.125v16.5c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Zm3.75 11.625a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />', 'color' => 'from-navy-600 to-navy-500'],
                    ['num' => '03', 'title' => 'Work Commences', 'desc' => 'Once you approve, our team gets to work. We use high-quality materials and proven techniques. You\'ll receive regular updates on progress through our project tracking system.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5m.75-9 3-3 2.148 2.148A12.061 12.061 0 0 1 16.5 7.605" />', 'color' => 'from-fire to-navy-600'],
                    ['num' => '04', 'title' => 'Track Online', 'desc' => 'Use our web-based project tracker to follow your project in real-time. See the current status, view timelines, and contact your team directly. Stay informed every step of the way.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />', 'color' => 'from-navy-500 to-fire'],
                    ['num' => '05', 'title' => 'Completion & Feedback', 'desc' => 'We complete the work to the highest standards and conduct a final inspection. Your satisfaction is our priority. We welcome your feedback and are always happy to help.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />', 'color' => 'from-fire-dark to-fire'],
                ];
            @endphp

            @foreach($steps as $index => $step)
                <div class="relative flex items-start gap-6 lg:gap-12 mb-12 lg:mb-16 {{ $index % 2 === 0 ? 'lg:flex-row' : 'lg:flex-row-reverse' }}" data-animate>
                    <div class="hidden lg:block w-1/2 {{ $index % 2 === 0 ? 'text-right' : 'text-left' }}">
                        <div class="bg-white dark:bg-navy-950 rounded-xl p-6 border border-navy-100 dark:border-white/10 inline-block max-w-md">
                            <h3 class="text-xl font-bold text-navy-800 dark:text-white mb-2">{{ $step['title'] }}</h3>
                            <p class="text-sm text-navy-500 dark:text-white/60">{{ $step['desc'] }}</p>
                        </div>
                    </div>

                    <div class="flex-shrink-0 relative z-10">
                        <div class="w-14 h-14 rounded-full bg-gradient-to-br {{ $step['color'] }} flex items-center justify-center shadow-lg">
                            <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">{!! $step['icon'] !!}</svg>
                        </div>
                        <div class="absolute -top-1 -right-1 w-6 h-6 rounded-full bg-white dark:bg-navy-950 flex items-center justify-center text-xs font-bold text-fire border border-navy-200 dark:border-white/10">{{ $step['num'] }}</div>
                    </div>

                    <div class="lg:hidden flex-1">
                        <div class="bg-white dark:bg-navy-950 rounded-xl p-5 border border-navy-100 dark:border-white/10">
                            <h3 class="text-lg font-bold text-navy-800 dark:text-white mb-2">{{ $step['title'] }}</h3>
                            <p class="text-sm text-navy-500 dark:text-white/60">{{ $step['desc'] }}</p>
                        </div>
                    </div>

                    <div class="hidden lg:block w-1/2"></div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Features --}}
<section class="relative bg-radial-circle from-white via-fire/[0.02] to-white dark:from-black dark:via-navy-950/50 dark:to-black py-16 lg:py-24 overflow-hidden" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-12" data-animate>
            <span class="inline-block px-3 py-1 rounded-full bg-fire/10 text-fire text-xs font-semibold tracking-wider uppercase mb-3 border border-fire/20">Why Use Our Tracker</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-navy-800 dark:text-white mb-4">Project Tracking Features</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
                $features = [
                    ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />', 'title' => 'Real-Time Updates', 'desc' => 'See project status changes as they happen.'],
                    ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />', 'title' => 'Timeline View', 'desc' => 'Track milestones and completion dates.'],
                    ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />', 'title' => 'Team Assignment', 'desc' => 'See which team is working on your project.'],
                    ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />', 'title' => 'Direct Communication', 'desc' => 'Message your project team directly.'],
                ];
            @endphp
            @foreach($features as $feature)
                <div class="bg-white dark:bg-navy-950 rounded-xl p-6 border border-navy-100 dark:border-white/10 hover:border-fire/30 transition-all" data-animate>
                    <div class="w-10 h-10 rounded-lg bg-fire/10 flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-fire" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">{!! $feature['icon'] !!}</svg>
                    </div>
                    <h3 class="font-semibold text-navy-800 dark:text-white mb-1">{{ $feature['title'] }}</h3>
                    <p class="text-sm text-navy-500 dark:text-white/60">{{ $feature['desc'] }}</p>
                </div>
            @endforeach
        </div>
        <div class="text-center mt-8" data-animate>
            <a href="{{ route('projects') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-gradient-to-r from-fire to-fire-dark text-white font-semibold hover:from-fire-dark hover:to-fire transition-all shadow-lg shadow-fire/20">
                Try the Project Tracker
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
            </a>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="bg-gradient-to-r from-fire to-fire-dark dark:from-black dark:via-navy-950 dark:to-black py-16" data-animate>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-white mb-4" data-animate>{{ $sectionData['cta']?->title ?? 'Ready to Start Your Project?' }}</h2>
        <p class="text-white/80 mb-8" data-animate>{{ $sectionData['cta']?->description ?? 'Contact us today and experience the Kak Technical difference.' }}</p>
        <div class="flex flex-wrap justify-center gap-4" data-animate>
            <a href="{{ route('contact') }}" class="px-8 py-3.5 rounded-lg bg-white text-fire-dark font-semibold hover:bg-white/90 transition-all shadow-lg">
                Book Now
            </a>
            <a href="tel:+256752691098" class="px-8 py-3.5 rounded-lg border border-white/40 text-white font-semibold hover:bg-white/10 transition-all">
                Call +256 (0)752 691 098
            </a>
        </div>
    </div>
</section>

@endsection
