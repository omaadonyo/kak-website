<div class="[grid-area:main] p-6 lg:p-8 [[data-flux-container]_&]:px-0 space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <flux:heading size="xl" class="font-bold">CMS Dashboard</flux:heading>
            <flux:subheading>Manage your website content from one place</flux:subheading>
        </div>
        <div class="flex gap-2">
            <flux:button href="{{ route('admin.posts') }}" wire:navigate icon="document-text">Posts</flux:button>
            <flux:button href="{{ route('admin.media') }}" wire:navigate icon="plus">Upload Media</flux:button>
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-4">
        <div class="rounded-xl border border-emerald-200 bg-gradient-to-br from-emerald-50 to-emerald-100 p-5 dark:border-emerald-800 dark:from-emerald-950 dark:to-emerald-900">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-500 text-white">
                    <flux:icon icon="document-text" class="h-5 w-5" />
                </div>
                <div>
                    <div class="text-2xl font-bold text-emerald-700 dark:text-emerald-300">{{ $totalPages }}</div>
                    <div class="text-sm text-emerald-600 dark:text-emerald-400">Published Pages</div>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-blue-200 bg-gradient-to-br from-blue-50 to-blue-100 p-5 dark:border-blue-800 dark:from-blue-950 dark:to-blue-900">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-500 text-white">
                    <flux:icon icon="rectangle-stack" class="h-5 w-5" />
                </div>
                <div>
                    <div class="text-2xl font-bold text-blue-700 dark:text-blue-300">{{ $totalSections }}</div>
                    <div class="text-sm text-blue-600 dark:text-blue-400">Content Sections</div>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-purple-200 bg-gradient-to-br from-purple-50 to-purple-100 p-5 dark:border-purple-800 dark:from-purple-950 dark:to-purple-900">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-purple-500 text-white">
                    <flux:icon icon="photo" class="h-5 w-5" />
                </div>
                <div>
                    <div class="text-2xl font-bold text-purple-700 dark:text-purple-300">{{ $totalMedia }}</div>
                    <div class="text-sm text-purple-600 dark:text-purple-400">Media Files</div>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-amber-200 bg-gradient-to-br from-amber-50 to-amber-100 p-5 dark:border-amber-800 dark:from-amber-950 dark:to-amber-900">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-amber-500 text-white">
                    <flux:icon icon="circle-stack" class="h-5 w-5" />
                </div>
                <div>
                    <div class="text-2xl font-bold text-amber-700 dark:text-amber-300">
                        @if($storageUsed >= 1048576)
                            {{ number_format($storageUsed / 1048576, 1) }} MB
                        @else
                            {{ number_format($storageUsed / 1024, 1) }} KB
                        @endif
                    </div>
                    <div class="text-sm text-amber-600 dark:text-amber-400">Storage Used</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Analytics & Posts Row --}}
    <div class="grid gap-4 md:grid-cols-4">
        <div class="rounded-xl border border-sky-200 bg-gradient-to-br from-sky-50 to-sky-100 p-5 dark:border-sky-800 dark:from-sky-950 dark:to-sky-900">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-sky-500 text-white">
                    <flux:icon icon="eye" class="h-5 w-5" />
                </div>
                <div>
                    <div class="text-2xl font-bold text-sky-700 dark:text-sky-300">{{ number_format($totalVisits) }}</div>
                    <div class="text-sm text-sky-600 dark:text-sky-400">Total Visits</div>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-indigo-200 bg-gradient-to-br from-indigo-50 to-indigo-100 p-5 dark:border-indigo-800 dark:from-indigo-950 dark:to-indigo-900">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-500 text-white">
                    <flux:icon icon="users" class="h-5 w-5" />
                </div>
                <div>
                    <div class="text-2xl font-bold text-indigo-700 dark:text-indigo-300">{{ number_format($uniqueVisitors) }}</div>
                    <div class="text-sm text-indigo-600 dark:text-indigo-400">Unique Visitors</div>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-rose-200 bg-gradient-to-br from-rose-50 to-rose-100 p-5 dark:border-rose-800 dark:from-rose-950 dark:to-rose-900">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-rose-500 text-white">
                    <flux:icon icon="clock" class="h-5 w-5" />
                </div>
                <div>
                    <div class="text-2xl font-bold text-rose-700 dark:text-rose-300">{{ number_format($todayVisits) }}</div>
                    <div class="text-sm text-rose-600 dark:text-rose-400">Visits Today</div>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-teal-200 bg-gradient-to-br from-teal-50 to-teal-100 p-5 dark:border-teal-800 dark:from-teal-950 dark:to-teal-900">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-teal-500 text-white">
                    <flux:icon icon="document-text" class="h-5 w-5" />
                </div>
                <div>
                    <div class="text-2xl font-bold text-teal-700 dark:text-teal-300">{{ $publishedPosts }}/{{ $totalPosts }}</div>
                    <div class="text-sm text-teal-600 dark:text-teal-400">Published Posts</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Pages + Top Pages --}}
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 rounded-xl border bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:heading class="mb-4">Website Pages</flux:heading>
            <div class="grid gap-3 sm:grid-cols-2">
                @foreach($pages as $page)
                    <a href="{{ route('admin.pages', $page) }}" wire:navigate
                       class="group flex items-center gap-3 rounded-lg border bg-zinc-50 p-3 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:hover:bg-zinc-750">
                        <div class="flex h-8 w-8 items-center justify-center rounded-md bg-gradient-to-br from-fire to-fire-dark text-white text-xs font-bold uppercase">
                            {{ substr($page, 0, 2) }}
                        </div>
                        <div class="flex-1">
                            <div class="font-medium text-sm capitalize">{{ str_replace('-', ' ', $page) }}</div>
                            <div class="text-xs text-zinc-500 dark:text-zinc-400">{{ $pageCounts[$page] ?? 0 }} sections</div>
                        </div>
                        <flux:icon icon="chevron-right" class="h-4 w-4 text-zinc-400 transition group-hover:translate-x-0.5" />
                    </a>
                @endforeach
            </div>
        </div>

        <div class="rounded-xl border bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <div class="flex items-center justify-between mb-4">
                <flux:heading>Top Pages</flux:heading>
                <flux:button href="{{ route('admin.analytics') }}" wire:navigate size="sm" text>Analytics</flux:button>
            </div>
            @if($topPages->isEmpty())
                <div class="py-8 text-center text-zinc-400">
                    <flux:icon icon="chart-bar" class="mx-auto mb-2 h-8 w-8" />
                    <p class="text-sm">No visits recorded yet</p>
                </div>
            @else
                <div class="space-y-2">
                    @foreach($topPages as $item)
                        <div class="flex items-center justify-between py-1.5 border-b border-zinc-100 dark:border-zinc-800 last:border-0">
                            <span class="text-sm text-zinc-700 dark:text-zinc-300 truncate max-w-[70%]">
                                /{{ $item->page === '/' ? '' : $item->page }}
                            </span>
                            <div class="flex items-center gap-2">
                                <div class="w-16 h-2 bg-zinc-100 dark:bg-zinc-800 rounded-full overflow-hidden">
                                    @php $pct = $topPages->first()?->visits ? round($item->visits / $topPages->first()->visits * 100) : 0; @endphp
                                    <div class="h-full bg-fire rounded-full" style="width: {{ $pct }}%"></div>
                                </div>
                                <span class="text-sm font-medium text-zinc-800 dark:text-white min-w-[2rem] text-right">{{ number_format($item->visits) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Recent Media + Recent Posts --}}
    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-xl border bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <div class="mb-4 flex items-center justify-between">
                <flux:heading>Recent Media</flux:heading>
                <flux:button href="{{ route('admin.media') }}" wire:navigate size="sm" text>View All</flux:button>
            </div>
            @if($recentMedia->isEmpty())
                <div class="py-8 text-center text-zinc-400">
                    <flux:icon icon="photo" class="mx-auto mb-2 h-8 w-8" />
                    <p class="text-sm">No media uploaded yet</p>
                </div>
            @else
                <div class="grid grid-cols-6 gap-2">
                    @foreach($recentMedia as $media)
                        <div class="group relative aspect-square overflow-hidden rounded-lg bg-zinc-100 dark:bg-zinc-800">
                            <img src="{{ $media->thumb_url }}" alt="{{ $media->alt_text ?: $media->name }}"
                                 class="h-full w-full object-cover">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="rounded-xl border bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <div class="mb-4 flex items-center justify-between">
                <flux:heading>Recent Posts</flux:heading>
                <flux:button href="{{ route('admin.posts') }}" wire:navigate size="sm" text>Manage</flux:button>
            </div>
            @if($latestPosts->isEmpty())
                <div class="py-8 text-center text-zinc-400">
                    <flux:icon icon="document-text" class="mx-auto mb-2 h-8 w-8" />
                    <p class="text-sm">No posts yet</p>
                </div>
            @else
                <div class="space-y-2">
                    @foreach($latestPosts as $post)
                        <div class="flex items-center justify-between rounded-lg bg-zinc-50 p-3 dark:bg-zinc-800">
                            <div class="flex items-center gap-3 min-w-0">
                                @if($post->is_published)
                                    <flux:badge color="green" size="sm">Live</flux:badge>
                                @else
                                    <flux:badge color="amber" size="sm">Draft</flux:badge>
                                @endif
                                <span class="text-sm font-medium truncate">{{ $post->title }}</span>
                            </div>
                            <span class="text-xs text-zinc-400 shrink-0 ml-2">{{ $post->created_at->diffForHumans() }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Recent Sections Activity --}}
    <div class="rounded-xl border bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:heading class="mb-4">Recently Updated Sections</flux:heading>
        <div class="space-y-2">
            @if($recentSections->isEmpty())
                <p class="text-sm text-zinc-400">No content sections yet. Start by editing a page.</p>
            @else
                @foreach($recentSections as $section)
                    <div class="flex items-center justify-between rounded-lg bg-zinc-50 p-3 dark:bg-zinc-800">
                        <div class="flex items-center gap-3">
                            <flux:badge color="emerald" size="sm" class="capitalize">{{ $section->page }}</flux:badge>
                            <span class="text-sm font-medium capitalize">{{ str_replace('-', ' ', $section->section) }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-zinc-400">{{ $section->updated_at->diffForHumans() }}</span>
                            <flux:button href="{{ route('admin.pages', ['page' => $section->page]) }}" wire:navigate size="sm" text>Edit</flux:button>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>
