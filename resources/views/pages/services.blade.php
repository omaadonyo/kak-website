@extends('layouts.public')

@section('title', 'Our Services')
@section('meta_description', 'Professional handyman services in Kampala: plumbing, electricals, carpentry, civil works, painting, tiling, roofing & landscaping. Quality workmanship guaranteed.')
@section('og_title', 'Our Services - Kak Technical Services')
@section('og_image', asset('storage/media/hero-services.jpg'))

@section('content')

{{-- Hero --}}
<section class="relative overflow-hidden" data-animate>
    @php $heroBg = $sectionData['hero']?->image?->url ?: 'https://images.unsplash.com/photo-1504148455328-c376907d081c?w=1600&q=80'; @endphp
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ $heroBg }}'); background-attachment: fixed;"></div>
    <div class="absolute inset-0 bg-navy-950/80 dark:bg-black/80"></div>
    <div class="relative z-10 py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div data-animate>
                <span class="inline-block px-3 py-1 rounded-full bg-fire/20 text-fire text-xs font-semibold tracking-wider uppercase mb-3 border border-fire/30">{{ $sectionData['hero']?->content['badge'] ?? 'What We Do' }}</span>
                <h1 class="text-4xl sm:text-5xl font-bold text-white mb-4">{{ $sectionData['hero']?->title ?? 'Our Services' }}</h1>
                <p class="text-lg text-white/80 max-w-3xl mx-auto">{{ $sectionData['hero']?->description ?? 'Professional handyman services tailored to your needs. Quality workmanship guaranteed.' }}</p>
            </div>
        </div>
    </div>
</section>

{{-- Services Grid --}}
<section class="relative bg-radial-circle from-white via-navy-50 to-white dark:from-black dark:via-navy-950/50 dark:to-black py-16 lg:py-24" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
                $allServices = [
                    ['id' => 'plumbing', 'title' => 'Plumbing', 'desc' => 'Expert plumbing services for residential and commercial properties. From fixing leaky faucets to complete pipe installations, our licensed plumbers handle it all.', 'features' => ['Pipe repairs & installations', 'Drain cleaning', 'Water heater services', 'Bathroom & kitchen plumbing', 'Emergency repairs', 'Water tank installations'], 'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                    ['id' => 'electricals', 'title' => 'Electricals', 'desc' => 'Safe and reliable electrical services by certified electricians. We handle everything from minor repairs to full rewiring projects.', 'features' => ['House wiring & rewiring', 'Switch & socket installation', 'Lighting installations', 'Circuit breaker repairs', 'Electrical inspections', 'Generator connections'], 'icon' => 'M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 0 0 2.25-2.25V6.75a2.25 2.25 0 0 0-2.25-2.25H6.75A2.25 2.25 0 0 0 4.5 6.75v10.5a2.25 2.25 0 0 0 2.25 2.25Z'],
                    ['id' => 'carpentry', 'title' => 'Carpentry', 'desc' => 'Custom carpentry and woodwork solutions. Our skilled carpenters create beautiful, functional pieces that enhance your space.', 'features' => ['Custom furniture', 'Cabinet making', 'Door installation & repair', 'Wooden flooring', 'Shelving units', 'Deck & pergola construction'], 'icon' => 'M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.455 2.456L21.75 6l-1.036.259a3.375 3.375 0 0 0-2.455 2.456ZM16.894 20.567 16.5 21.75l-.394-1.183a2.25 2.25 0 0 0-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 0 0 1.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 0 0 1.423 1.423l1.183.394-1.183.394a2.25 2.25 0 0 0-1.423 1.423Z'],
                    ['id' => 'civil-works', 'title' => 'Civil Works', 'desc' => 'Comprehensive civil construction and renovation services. From foundations to finishing, we deliver structural excellence.', 'features' => ['Foundation work', 'Concrete & masonry', 'Renovations & extensions', 'Wall construction', 'Floor screeding', 'Waterproofing'], 'icon' => 'M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3'],
                    ['id' => 'painting', 'title' => 'Painting', 'desc' => 'Transform your space with professional painting services. We use premium paints and techniques for a flawless finish.', 'features' => ['Interior painting', 'Exterior painting', 'Texture finishes', 'Wallpaper installation', 'Ceiling painting', 'Color consultation'], 'icon' => 'M9.53 16.122a3 3 0 0 0-5.78 1.128 2.25 2.25 0 0 1-2.4 2.245 4.5 4.5 0 0 0 8.4-2.245c0-.399-.078-.78-.22-1.128Zm0 0a15.998 15.998 0 0 0 3.388-1.62m-5.043-.025a15.994 15.994 0 0 1 1.622-3.395m3.42 3.42a15.995 15.995 0 0 0 4.764-4.648l3.876-5.814a1.151 1.151 0 0 0-1.597-1.597L14.146 6.32a15.996 15.996 0 0 0-4.649 4.763m3.42 3.42a6.776 6.776 0 0 0-3.42-3.42'],
                    ['id' => 'tiling', 'title' => 'Tiling', 'desc' => 'Professional tiling services for floors, walls, and custom patterns. Precision and perfection in every tile.', 'features' => ['Floor tiling', 'Wall tiling', 'Kitchen backsplashes', 'Bathroom tiling', 'Commercial tiling', 'Grouting & sealing'], 'icon' => 'M13.5 16.875h3.375m0 0h3.375m-3.375 0V13.5m0 3.375v3.375M6 10.5h2.25a2.25 2.25 0 0 0 2.25-2.25V6a2.25 2.25 0 0 0-2.25-2.25H6A2.25 2.25 0 0 0 3.75 6v2.25A2.25 2.25 0 0 0 6 10.5Zm0 9.75h2.25a2.25 2.25 0 0 0 2.25-2.25v-2.25a2.25 2.25 0 0 0-2.25-2.25H6a2.25 2.25 0 0 0-2.25 2.25v2.25A2.25 2.25 0 0 0 6 20.25Zm9.75-9.75h2.25a2.25 2.25 0 0 0 2.25-2.25V6a2.25 2.25 0 0 0-2.25-2.25h-2.25A2.25 2.25 0 0 0 13.5 6v2.25a2.25 2.25 0 0 0 2.25 2.25Z'],
                    ['id' => 'roofing', 'title' => 'Roofing', 'desc' => 'Durable and reliable roofing solutions. We install, repair, and maintain all types of roofing systems.', 'features' => ['Iron sheet roofing', 'Tile roofing', 'Roof repairs', 'Gutter installation', 'Ceiling installation', 'Waterproofing'], 'icon' => 'M8.25 21v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21m0 0h4.5V3.545M12.75 21h7.5V10.75M2.25 21h1.5m18 0h-18M2.25 9l4.5-1.636M18.75 3l-1.5.545m0 6.205 3 1m1.5.5-1.5-.5M6.75 7.364V3h-3v18m3-13.636 10.5-3.819'],
                    ['id' => 'landscaping', 'title' => 'Landscaping', 'desc' => 'Transform your outdoor spaces with our professional landscaping services. From garden design to maintenance.', 'features' => ['Garden design', 'Lawn installation', 'Tree planting', 'Irrigation systems', 'Paving & walkways', 'Outdoor lighting'], 'icon' => 'M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418'],
                ];
            @endphp

            @foreach($allServices as $service)
                <div id="{{ $service['id'] }}" class="group bg-white dark:bg-navy-950 rounded-xl border border-navy-100 dark:border-white/10 overflow-hidden hover:border-fire/30 hover:shadow-xl hover:shadow-fire/5 transition-all duration-300" data-animate>
                    <div class="p-6">
                        <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-fire to-fire-dark flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $service['icon'] }}" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-navy-800 dark:text-white mb-3">{{ $service['title'] }}</h3>
                        <p class="text-sm text-navy-500 dark:text-white/60 mb-4">{{ $service['desc'] }}</p>
                        <ul class="space-y-2">
                            @foreach($service['features'] as $feature)
                                <li class="flex items-center gap-2 text-sm text-navy-600 dark:text-white/70">
                                    <svg class="w-4 h-4 text-fire shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                                    {{ $feature }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="px-6 pb-6">
                        <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-fire hover:gap-3 transition-all">
                            Request Service
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="bg-gradient-to-r from-fire to-fire-dark dark:from-black dark:via-navy-950 dark:to-black py-16" data-animate>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-white mb-4" data-animate>{{ $sectionData['cta']?->title ?? 'Need a Service Not Listed?' }}</h2>
        <p class="text-white/80 mb-8" data-animate>{{ $sectionData['cta']?->description ?? 'Contact us and we\'ll find a solution for your specific handyman needs.' }}</p>
        <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-8 py-3.5 rounded-lg bg-white text-fire-dark font-semibold hover:bg-white/90 transition-all shadow-lg" data-animate>
            Contact Us
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
        </a>
    </div>
</section>

@endsection
