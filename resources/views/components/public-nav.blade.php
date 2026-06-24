<nav class="fixed top-0 left-0 right-0 z-50 mx-3 mt-3 lg:mx-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex items-center justify-between h-16 lg:h-18">

            <a href="{{ route('home') }}" class="flex items-center gap-2 group shrink-0">
                <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-fire to-fire-dark flex items-center justify-center shadow-lg shadow-fire/20 group-hover:shadow-fire/40 transition-shadow">
                    <span class="text-white font-bold text-sm">K</span>
                </div>
                <div class="hidden sm:block">
                    <span class="text-sm font-bold text-white tracking-tight">KAK TECHNICAL</span>
                    <span class="block text-[10px] leading-tight text-white/80 dark:text-white/60 font-medium tracking-wider">SERVICES LTD</span>
                </div>
            </a>

            <div class="hidden lg:flex items-center gap-1">
                @php
                    $navItems = [
                        ['route' => 'home', 'label' => 'Home'],
                        ['route' => 'about', 'label' => 'About Us'],
                        ['route' => 'services', 'label' => 'Services'],
                        ['route' => 'how-it-works', 'label' => 'How It Works'],
                        ['route' => 'contact', 'label' => 'Contact'],
                    ];
                    $aboutDropdown = [
                        ['route' => 'about', 'label' => 'About Us'],
                        ['route' => 'blog', 'label' => 'Blog'],
                        ['route' => 'projects', 'label' => 'Projects'],
                    ];
                @endphp
                @foreach($navItems as $item)
                    @if($item['route'] === 'about')
                        <div class="relative group/dropdown">
                            <a href="{{ route('about') }}"
                               class="inline-flex items-center gap-1 px-3 xl:px-4 py-2 rounded-full text-sm font-medium transition-all duration-200 backdrop-blur-sm
                               {{ request()->routeIs('about*') || request()->routeIs('blog*') || request()->routeIs('projects*')
                                    ? 'text-fire bg-fire/15 dark:bg-fire/25'
                                    : 'text-white bg-white/15 dark:bg-white/10 hover:text-white hover:bg-white/25 dark:hover:bg-white/20' }}">
                                {{ $item['label'] }}
                                <svg class="w-3.5 h-3.5 transition-transform group-hover/dropdown:rotate-180" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                            </a>
                            <div class="absolute top-full left-0 mt-1 w-44 opacity-0 invisible group-hover/dropdown:opacity-100 group-hover/dropdown:visible transition-all duration-200 translate-y-1 group-hover/dropdown:translate-y-0">
                                <div class="bg-white/90 dark:bg-navy-950/90 backdrop-blur-xl rounded-xl border border-white/20 dark:border-white/10 overflow-hidden shadow-xl shadow-black/10">
                                    @foreach($aboutDropdown as $sub)
                                        <a href="{{ route($sub['route']) }}"
                                           class="block px-4 py-2.5 text-sm font-medium transition-colors
                                           {{ request()->routeIs($sub['route']) ? 'text-fire bg-fire/10' : 'text-navy-800 dark:text-white/80 hover:bg-white/20 dark:hover:bg-white/10' }}">
                                            {{ $sub['label'] }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route($item['route']) }}"
                           class="px-3 xl:px-4 py-2 rounded-full text-sm font-medium transition-all duration-200 backdrop-blur-sm
                           {{ request()->routeIs($item['route']) ? 'text-fire bg-fire/15 dark:bg-fire/25' : 'text-white bg-white/15 dark:bg-white/10 hover:text-white hover:bg-white/25 dark:hover:bg-white/20' }}">
                            {{ $item['label'] }}
                        </a>
                    @endif
                @endforeach
            </div>

            <div class="flex items-center gap-2 lg:gap-3">

                <div class="hidden lg:flex items-center gap-1.5 pr-2 border-r border-white/20 dark:border-white/10">
                    <a href="https://facebook.com" target="_blank" class="w-8 h-8 rounded-full flex items-center justify-center text-white bg-white/15 dark:bg-white/10 hover:text-fire hover:bg-white/25 dark:hover:bg-white/20 transition-all backdrop-blur-sm" aria-label="Facebook">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <a href="https://x.com" target="_blank" class="w-8 h-8 rounded-full flex items-center justify-center text-white bg-white/15 dark:bg-white/10 hover:text-fire hover:bg-white/25 dark:hover:bg-white/20 transition-all backdrop-blur-sm" aria-label="X">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    <a href="https://linkedin.com" target="_blank" class="w-8 h-8 rounded-full flex items-center justify-center text-white bg-white/15 dark:bg-white/10 hover:text-fire hover:bg-white/25 dark:hover:bg-white/20 transition-all backdrop-blur-sm" aria-label="LinkedIn">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                    <a href="https://tiktok.com" target="_blank" class="w-8 h-8 rounded-full flex items-center justify-center text-white bg-white/15 dark:bg-white/10 hover:text-fire hover:bg-white/25 dark:hover:bg-white/20 transition-all backdrop-blur-sm" aria-label="TikTok">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
                    </a>
                </div>

                <a href="https://kak.pilotpager.xyz/login" target="_blank"
                   class="hidden lg:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-medium text-fire bg-white/15 dark:bg-white/10 border border-fire/30 hover:bg-white/25 dark:hover:bg-white/20 transition-all backdrop-blur-sm">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" /></svg>
                    Web App
                </a>

                <button id="theme-toggle"
                        class="w-9 h-9 rounded-full flex items-center justify-center text-white bg-white/15 dark:bg-white/10 hover:bg-white/25 dark:hover:bg-white/20 transition-colors backdrop-blur-sm"
                        aria-label="Toggle theme">
                    <svg id="theme-icon" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"></svg>
                </button>

                <a href="{{ route('contact') }}"
                   class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-fire to-fire-dark text-white text-sm font-semibold hover:from-fire-dark hover:to-fire transition-all duration-200 shadow-md shadow-fire/20 hover:shadow-lg hover:shadow-fire/30 backdrop-blur-sm">
                    Get a Quote
                </a>

                <button id="mobile-menu-btn" class="lg:hidden w-9 h-9 rounded-full flex items-center justify-center text-white bg-white/15 dark:bg-white/10 hover:bg-white/25 dark:hover:bg-white/20 transition-colors backdrop-blur-sm" aria-label="Menu">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div id="mobile-menu" class="hidden">
        <div class="px-4 py-3 space-y-1">
            @foreach($navItems as $item)
                @if($item['route'] === 'about')
                    <div class="space-y-1">
                        <button data-mobile-about-toggle
                                class="flex items-center justify-between w-full px-4 py-2.5 rounded-full text-sm font-medium transition-all backdrop-blur-sm
                                {{ request()->routeIs('about*') || request()->routeIs('blog*') || request()->routeIs('projects*')
                                    ? 'text-fire bg-fire/15 dark:bg-fire/25'
                                    : 'text-white bg-white/15 dark:bg-white/10' }}">
                            <span>About Us</span>
                            <svg data-chevron class="w-3.5 h-3.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                        </button>
                        <div data-mobile-about-menu class="hidden pl-4 space-y-1">
                            @foreach($aboutDropdown as $sub)
                                <a href="{{ route($sub['route']) }}"
                                   class="block px-4 py-2 rounded-full text-sm font-medium transition-all backdrop-blur-sm
                                   {{ request()->routeIs($sub['route']) ? 'text-fire bg-fire/15 dark:bg-fire/25' : 'text-white/80 bg-white/10 dark:bg-white/5 hover:bg-white/20 dark:hover:bg-white/10' }}">
                                    {{ $sub['label'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <a href="{{ route($item['route']) }}"
                       class="block px-4 py-2.5 rounded-full text-sm font-medium transition-all backdrop-blur-sm
                       {{ request()->routeIs($item['route']) ? 'text-fire bg-fire/15 dark:bg-fire/25' : 'text-white bg-white/15 dark:bg-white/10 hover:bg-white/25 dark:hover:bg-white/20' }}">
                        {{ $item['label'] }}
                    </a>
                @endif
            @endforeach
            <a href="https://kak.pilotpager.xyz/login" target="_blank"
               class="flex items-center gap-2 px-4 py-2.5 rounded-full text-sm font-medium text-fire bg-white/15 dark:bg-white/10 border border-fire/30 hover:bg-white/25 dark:hover:bg-white/20 transition-all backdrop-blur-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" /></svg>
                Web App
            </a>
            <div class="flex items-center gap-2 px-4 py-2">
                <a href="https://facebook.com" target="_blank" class="w-8 h-8 rounded-full flex items-center justify-center text-white bg-white/15 dark:bg-white/10 hover:text-fire hover:bg-white/25 dark:hover:bg-white/20 transition-all backdrop-blur-sm" aria-label="Facebook">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </a>
                <a href="https://x.com" target="_blank" class="w-8 h-8 rounded-full flex items-center justify-center text-white bg-white/15 dark:bg-white/10 hover:text-fire hover:bg-white/25 dark:hover:bg-white/20 transition-all backdrop-blur-sm" aria-label="X">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                </a>
                <a href="https://linkedin.com" target="_blank" class="w-8 h-8 rounded-full flex items-center justify-center text-white bg-white/15 dark:bg-white/10 hover:text-fire hover:bg-white/25 dark:hover:bg-white/20 transition-all backdrop-blur-sm" aria-label="LinkedIn">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                </a>
                <a href="https://tiktok.com" target="_blank" class="w-8 h-8 rounded-full flex items-center justify-center text-white bg-white/15 dark:bg-white/10 hover:text-fire hover:bg-white/25 dark:hover:bg-white/20 transition-all backdrop-blur-sm" aria-label="TikTok">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
                </a>
            </div>
            <a href="{{ route('contact') }}" class="block px-4 py-2.5 rounded-full text-sm font-medium text-white bg-gradient-to-r from-fire to-fire-dark text-center mt-2 backdrop-blur-sm">
                Get a Quote
            </a>
        </div>
    </div>
</nav>
