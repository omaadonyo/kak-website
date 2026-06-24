<div class="[grid-area:main] p-6 lg:p-8 [[data-flux-container]_&]:px-0 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <flux:heading size="xl">Analytics</flux:heading>
            <flux:subheading>Track your website traffic and visitor insights</flux:subheading>
        </div>
        <flux:select wire:model.live="period" class="w-44" placeholder="Select period">
            <option value="today">Today</option>
            <option value="7days">Last 7 Days</option>
            <option value="30days">Last 30 Days</option>
            <option value="90days">Last 90 Days</option>
        </flux:select>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-fire to-fire-dark p-5 text-white shadow-lg shadow-fire/25 dark:shadow-fire/40 transition-shadow hover:shadow-xl hover:shadow-fire/30 dark:hover:shadow-fire/50">
            <div class="absolute -right-4 -top-4 opacity-10">
                <svg class="w-28 h-28" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm0 18a8 8 0 1 1 8-8 8 8 0 0 1-8 8zm1-13h-2v6l5.25 3.15.75-1.23-4-2.37V7z"/></svg>
            </div>
            <div class="relative z-10 flex flex-col gap-0.5">
                <div class="flex items-center gap-1.5 text-white/70 text-xs font-medium uppercase tracking-wider">
                    <flux:icon name="eye" class="size-3.5" /> Total Visits
                </div>
                <div class="text-3xl font-bold tracking-tight">{{ number_format($totalVisits) }}</div>
                <div class="text-white/50 text-[11px] mt-0.5">All page views in selected period</div>
            </div>
        </div>

        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-navy-700 to-navy-900 p-5 text-white shadow-lg shadow-navy-800/25 dark:shadow-navy-800/40 transition-shadow hover:shadow-xl hover:shadow-navy-800/30 dark:hover:shadow-navy-800/50">
            <div class="absolute -right-4 -top-4 opacity-10">
                <svg class="w-28 h-28" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
            </div>
            <div class="relative z-10 flex flex-col gap-0.5">
                <div class="flex items-center gap-1.5 text-white/70 text-xs font-medium uppercase tracking-wider">
                    <flux:icon name="users" class="size-3.5" /> Unique Visitors
                </div>
                <div class="text-3xl font-bold tracking-tight">{{ number_format($uniqueVisitors) }}</div>
                <div class="text-white/50 text-[11px] mt-0.5">Distinct IP addresses</div>
            </div>
        </div>

        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-700 p-5 text-white shadow-lg shadow-emerald-600/25 dark:shadow-emerald-600/40 transition-shadow hover:shadow-xl hover:shadow-emerald-600/30 dark:hover:shadow-emerald-600/50">
            <div class="absolute -right-4 -top-4 opacity-10">
                <svg class="w-28 h-28" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
            </div>
            <div class="relative z-10 flex flex-col gap-0.5">
                <div class="flex items-center gap-1.5 text-white/70 text-xs font-medium uppercase tracking-wider">
                    <flux:icon name="chart-bar" class="size-3.5" /> Today
                </div>
                <div class="text-3xl font-bold tracking-tight">{{ number_format($todayVisits) }}</div>
                <div class="text-white/50 text-[11px] mt-0.5">{{ number_format($todayUnique) }} unique today</div>
            </div>
        </div>

        @php $bounce = $totalVisits > 0 ? round((1 - $uniqueVisitors / max($totalVisits, 1)) * 100) : 0; @endphp
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-amber-500 to-amber-700 p-5 text-white shadow-lg shadow-amber-600/25 dark:shadow-amber-600/40 transition-shadow hover:shadow-xl hover:shadow-amber-600/30 dark:hover:shadow-amber-600/50">
            <div class="absolute -right-4 -top-4 opacity-10">
                <svg class="w-28 h-28" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
            </div>
            <div class="relative z-10 flex flex-col gap-0.5">
                <div class="flex items-center gap-1.5 text-white/70 text-xs font-medium uppercase tracking-wider">
                    <flux:icon name="arrow-uturn-left" class="size-3.5" /> Bounce Rate
                </div>
                <div class="text-3xl font-bold tracking-tight">{{ $bounce }}%</div>
                <div class="text-white/50 text-[11px] mt-0.5">Single-page sessions</div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white/80 dark:bg-neutral-900/80 backdrop-blur-sm rounded-2xl border border-neutral-200/70 dark:border-neutral-700/50 p-6 shadow-sm ring-1 ring-black/5 dark:ring-white/5">
            <div class="flex items-center justify-between mb-5">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-fire/20 to-fire-dark/20 dark:from-fire/15 dark:to-fire-dark/15 flex items-center justify-center ring-1 ring-fire/20 dark:ring-fire/30">
                        <flux:icon name="document-text" class="size-4.5 text-fire" />
                    </div>
                    <div>
                        <flux:heading class="text-sm">Top Pages</flux:heading>
                        <p class="text-[11px] text-neutral-500 dark:text-neutral-400">Most visited pages this period</p>
                    </div>
                </div>
                <flux:checkbox wire:model.live="showAllPages" label="Show all" class="text-xs" />
            </div>
            <div class="space-y-1">
                @forelse($topPages as $page)
                    @php
                        $colors = ['from-fire to-fire-dark', 'from-fire-dark to-fire', 'from-fire to-navy-600', 'from-navy-600 to-fire', 'from-emerald-500 to-emerald-700', 'from-amber-500 to-amber-700', 'from-sky-500 to-sky-700'];
                        $ci = $loop->index % count($colors);
                    @endphp
                    <div class="group flex items-center justify-between py-2.5 px-3.5 rounded-xl bg-neutral-50/60 dark:bg-neutral-800/30 hover:bg-neutral-100/80 dark:hover:bg-neutral-800/70 hover:shadow-sm transition-all duration-200">
                        <span class="text-sm font-medium text-neutral-700 dark:text-neutral-300 truncate max-w-[40%] group-hover:text-neutral-900 dark:group-hover:text-white transition-colors">
                            /{{ $page->page === '/' ? '' : $page->page }}
                        </span>
                        <div class="flex items-center gap-3 flex-1 max-w-[35%]">
                            <div class="flex-1 h-2 bg-neutral-200/80 dark:bg-neutral-700/60 rounded-full overflow-hidden">
                                @php $pct = $topPages->first()?->visits ? round($page->visits / $topPages->first()->visits * 100) : 0; @endphp
                                <div class="h-full rounded-full bg-gradient-to-r {{ $colors[$ci] }} transition-[width] duration-500" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                        <span class="text-sm font-semibold text-neutral-800 dark:text-neutral-100 min-w-[3.5rem] text-right tabular-nums tracking-tight">{{ number_format($page->visits) }}</span>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-10 text-neutral-400 dark:text-neutral-500">
                        <flux:icon name="chart-bar" class="size-10 mb-3 opacity-40" />
                        <p class="text-sm font-medium">No visits recorded</p>
                        <p class="text-[11px] mt-0.5">Try a different period or check back later</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="bg-white/80 dark:bg-neutral-900/80 backdrop-blur-sm rounded-2xl border border-neutral-200/70 dark:border-neutral-700/50 p-6 shadow-sm ring-1 ring-black/5 dark:ring-white/5">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-navy-200/60 to-navy-300/40 dark:from-navy-700/40 dark:to-navy-800/30 flex items-center justify-center ring-1 ring-navy-300/30 dark:ring-navy-600/30">
                    <flux:icon name="globe-alt" class="size-4.5 text-navy-600 dark:text-navy-300" />
                </div>
                <div>
                    <flux:heading class="text-sm">By Country</flux:heading>
                    <p class="text-[11px] text-neutral-500 dark:text-neutral-400">Visitor geographic distribution</p>
                </div>
            </div>
            <div class="space-y-2">
                @forelse($byCountry as $c)
                    @php $maxCountry = $byCountry->first()?->visits ?: 1; $cpct = round($c->visits / $maxCountry * 100); @endphp
                    <div class="flex items-center justify-between py-2 group">
                        <span class="text-sm text-neutral-700 dark:text-neutral-300 flex items-center gap-2.5 min-w-0 flex-1">
                            <span class="w-2 h-2 rounded-full bg-fire/60 dark:bg-fire/80 shrink-0"></span>
                            <span class="truncate">{{ $c->country ?: 'Unknown' }}</span>
                        </span>
                        <div class="flex items-center gap-3 shrink-0">
                            <div class="w-20 h-1.5 bg-neutral-200/70 dark:bg-neutral-700/50 rounded-full overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-fire to-fire-dark transition-[width] duration-500" style="width: {{ $cpct }}%"></div>
                            </div>
                            <span class="text-sm font-semibold text-neutral-800 dark:text-neutral-100 min-w-[2.5rem] text-right tabular-nums tracking-tight">{{ number_format($c->visits) }}</span>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-10 text-neutral-400 dark:text-neutral-500">
                        <flux:icon name="globe-alt" class="size-10 mb-3 opacity-40" />
                        <p class="text-sm font-medium">No country data</p>
                        <p class="text-[11px] mt-0.5">Country data appears once visitors arrive</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white/80 dark:bg-neutral-900/80 backdrop-blur-sm rounded-2xl border border-neutral-200/70 dark:border-neutral-700/50 p-6 shadow-sm ring-1 ring-black/5 dark:ring-white/5">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-amber-200/60 to-amber-300/40 dark:from-amber-800/30 dark:to-amber-900/20 flex items-center justify-center ring-1 ring-amber-300/30 dark:ring-amber-700/30">
                    <flux:icon name="clock" class="size-4.5 text-amber-600 dark:text-amber-400" />
                </div>
                <div>
                    <flux:heading class="text-sm">Hourly Activity</flux:heading>
                    <p class="text-[11px] text-neutral-500 dark:text-neutral-400">24-hour visit distribution</p>
                </div>
            </div>
            <div class="flex items-end gap-1 h-40 pt-2">
                @php $maxHour = $hourlyActivity->max('visits') ?: 1; @endphp
                @foreach(range(0, 23) as $h)
                    @php
                        $hStr = str_pad((string)$h, 2, '0', STR_PAD_LEFT);
                        $item = $hourlyActivity->firstWhere('hour', $hStr);
                        $count = $item ? $item->visits : 0;
                        $pct = $count / $maxHour * 100;
                        $isDaytime = $h >= 6 && $h <= 18;
                    @endphp
                    <div class="flex-1 flex flex-col items-center justify-end h-full group relative">
                        <div class="w-full rounded-md bg-gradient-to-t {{ $isDaytime ? 'from-fire to-fire-dark' : 'from-navy-500 to-navy-700' }} transition-all duration-200 ease-out group-hover:opacity-80 group-hover:scale-y-[1.03] origin-bottom cursor-pointer relative"
                             style="height: {{ max($pct, 3) }}%; min-height: 4px;"
                             title="{{ $h }}:00 — {{ $count }} visit{{ $count !== 1 ? 's' : '' }}">
                            <div class="absolute inset-0 rounded-md ring-1 ring-inset ring-white/10 dark:ring-white/5"></div>
                        </div>
                        @if(in_array($h, [0, 2, 4, 6, 8, 10, 12, 14, 16, 18, 20, 22]))
                            <span class="text-[10px] font-medium text-neutral-400 dark:text-neutral-500 mt-1.5 leading-none">{{ $h }}</span>
                        @endif
                    </div>
                @endforeach
            </div>
            <div class="flex items-center justify-between mt-5 pt-4 border-t border-neutral-100 dark:border-neutral-800">
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-fire"></span>
                        <span class="text-[11px] text-neutral-500 dark:text-neutral-400">Day (06–18)</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-navy-600 dark:bg-navy-500"></span>
                        <span class="text-[11px] text-neutral-500 dark:text-neutral-400">Night (19–05)</span>
                    </div>
                </div>
                <span class="text-[11px] text-neutral-400 dark:text-neutral-500">UTC</span>
            </div>
        </div>

        <div class="bg-white/80 dark:bg-neutral-900/80 backdrop-blur-sm rounded-2xl border border-neutral-200/70 dark:border-neutral-700/50 p-6 shadow-sm ring-1 ring-black/5 dark:ring-white/5">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-200/60 to-emerald-300/40 dark:from-emerald-800/30 dark:to-emerald-900/20 flex items-center justify-center ring-1 ring-emerald-300/30 dark:ring-emerald-700/30">
                    <flux:icon name="list-bullet" class="size-4.5 text-emerald-600 dark:text-emerald-400" />
                </div>
                <div>
                    <flux:heading class="text-sm">Recent Visitors</flux:heading>
                    <p class="text-[11px] text-neutral-500 dark:text-neutral-400">Latest page visits across the site</p>
                </div>
            </div>
            <div class="space-y-1 max-h-80 overflow-y-auto pr-1 scrollbar-thin">
                @forelse($recentVisits as $v)
                    <div class="group flex items-center justify-between py-2.5 px-3 rounded-xl hover:bg-neutral-100/60 dark:hover:bg-neutral-800/40 transition-all duration-200">
                        <div class="flex items-center gap-3 min-w-0 flex-1">
                            <span class="w-2 h-2 rounded-full shrink-0 {{ $v->country ? 'bg-emerald-400/80 dark:bg-emerald-500/80' : 'bg-neutral-300 dark:bg-neutral-600' }}"></span>
                            <span class="text-sm text-neutral-700 dark:text-neutral-300 truncate max-w-[45%] group-hover:text-neutral-900 dark:group-hover:text-white transition-colors">
                                /{{ $v->page === '/' ? '' : $v->page }}
                            </span>
                        </div>
                        <div class="flex items-center gap-4 shrink-0">
                            <span class="text-xs text-neutral-500 dark:text-neutral-400 min-w-[5rem] text-right">{{ $v->country ?: '—' }}</span>
                            <span class="text-xs text-neutral-400 dark:text-neutral-500 min-w-[4.5rem] text-right tabular-nums">{{ $v->visited_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-10 text-neutral-400 dark:text-neutral-500">
                        <flux:icon name="user-group" class="size-10 mb-3 opacity-40" />
                        <p class="text-sm font-medium">No visits yet</p>
                        <p class="text-[11px] mt-0.5">Visitors will appear here as they browse</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>