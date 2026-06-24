@php
    $settings = \App\Models\SiteSetting::allSettings();
@endphp
<footer class="bg-navy-950 dark:bg-black text-navy-300 dark:text-white/70 border-t border-navy-900 dark:border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">

            <div class="lg:col-span-1">
                <a href="{{ route('home') }}" class="flex items-center gap-2 mb-4">
                    <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-fire to-fire-dark flex items-center justify-center">
                        <span class="text-white font-bold text-sm">K</span>
                    </div>
                    <div>
                        <span class="text-sm font-bold text-white tracking-tight">KAK TECHNICAL</span>
                        <span class="block text-[10px] leading-tight text-navy-400 font-medium tracking-wider">SERVICES LTD</span>
                    </div>
                </a>
                <p class="text-sm text-navy-400 leading-relaxed mb-4">
                    {{ $settings['footer_description'] ?? 'Professional handyman services in Kampala, Uganda. Quality workmanship guaranteed.' }}
                </p>
                <div class="flex gap-3">
                    @if(!empty($settings['social_facebook']))
                        <a href="{{ $settings['social_facebook'] }}" target="_blank" class="w-8 h-8 rounded-lg bg-navy-800 hover:bg-[#1877F2] transition-colors flex items-center justify-center group" aria-label="Facebook">
                            <svg class="w-4 h-4 text-navy-300 group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                    @endif
                    @if(!empty($settings['social_twitter']))
                        <a href="{{ $settings['social_twitter'] }}" target="_blank" class="w-8 h-8 rounded-lg bg-navy-800 hover:bg-black transition-colors flex items-center justify-center group" aria-label="X">
                            <svg class="w-4 h-4 text-navy-300 group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                    @endif
                    @if(!empty($settings['social_linkedin']))
                        <a href="{{ $settings['social_linkedin'] }}" target="_blank" class="w-8 h-8 rounded-lg bg-navy-800 hover:bg-[#0A66C2] transition-colors flex items-center justify-center group" aria-label="LinkedIn">
                            <svg class="w-4 h-4 text-navy-300 group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        </a>
                    @endif
                    @if(!empty($settings['social_tiktok']))
                        <a href="{{ $settings['social_tiktok'] }}" target="_blank" class="w-8 h-8 rounded-lg bg-navy-800 hover:bg-black transition-colors flex items-center justify-center group" aria-label="TikTok">
                            <svg class="w-4 h-4 text-navy-300 group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
                        </a>
                    @endif
                </div>
            </div>

            <div>
                <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Quick Links</h3>
                <ul class="space-y-2.5">
                    @php
                        $links = [
                            ['route' => 'home', 'label' => 'Home'],
                            ['route' => 'about', 'label' => 'About Us'],
                            ['route' => 'services', 'label' => 'Our Services'],
                            ['route' => 'how-it-works', 'label' => 'How It Works'],
                            ['route' => 'projects', 'label' => 'Project Tracker'],
                            ['route' => 'blog', 'label' => 'Blog'],
                            ['route' => 'contact', 'label' => 'Contact Us'],
                        ];
                    @endphp
                    @foreach($links as $link)
                        <li>
                            <a href="{{ route($link['route']) }}" class="text-sm text-navy-400 hover:text-fire transition-colors">
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Our Services</h3>
                <ul class="space-y-2.5">
                    @php
                        $serviceLinks = ['Plumbing', 'Electricals', 'Carpentry', 'Civil Works', 'Painting', 'Tiling', 'Roofing', 'Landscaping'];
                    @endphp
                    @foreach($serviceLinks as $service)
                        <li>
                            <a href="{{ route('services') }}#{{ strtolower($service) }}" class="text-sm text-navy-400 hover:text-fire transition-colors">
                                {{ $service }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Contact Info</h3>
                <ul class="space-y-3">
                    @if(!empty($settings['address']))
                        <li class="flex items-start gap-3">
                            <svg class="w-4 h-4 text-fire mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>
                            <span class="text-sm text-navy-400">{{ $settings['address'] }}</span>
                        </li>
                    @endif
                    @if(!empty($settings['phone']))
                        <li class="flex items-start gap-3">
                            <svg class="w-4 h-4 text-fire mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                            </svg>
                            <span class="text-sm text-navy-400">{{ $settings['phone'] }}</span>
                        </li>
                    @endif
                    @if(!empty($settings['email']))
                        <li class="flex items-start gap-3">
                            <svg class="w-4 h-4 text-fire mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>
                            <span class="text-sm text-navy-400">{{ $settings['email'] }}</span>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="mt-10 pt-8 border-t border-navy-800 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-sm text-navy-500">{{ $settings['footer_copyright'] ?? '© ' . date('Y') . ' Kak Technical Services Ltd. All rights reserved.' }}</p>
            <p class="text-sm text-navy-500">P.O. Box 12087, Kampala, Uganda</p>
        </div>
    </div>
</footer>
