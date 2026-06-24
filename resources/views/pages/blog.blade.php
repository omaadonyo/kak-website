@extends('layouts.public')

@section('title', 'Our Blog')
@section('meta_description', 'Tips, guides, and updates from Kak Technical Services. Expert advice on plumbing, electricals, carpentry, and home maintenance in Kampala, Uganda.')
@section('og_title', 'Our Blog - Kak Technical Services')
@section('og_description', 'Tips, guides, and updates from Kak Technical Services.')
@section('og_image', $posts->first()?->featuredImage?->url ?: asset('storage/media/blog-fallback.jpg'))

@section('content')

{{-- Hero --}}
<section class="relative min-h-[45vh] flex items-center justify-center overflow-hidden bg-navy-950">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=1920')] bg-cover bg-fixed bg-center opacity-30"></div>
    <div class="absolute inset-0 bg-navy-950/80"></div>
    <div class="relative z-10 text-center px-4 pt-20">
        <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold text-white mb-4" data-animate="fade-up">Our Blog</h1>
        <p class="text-lg md:text-xl text-neutral-300 max-w-2xl mx-auto" data-animate="fade-up">Tips, guides, and updates from Kak Technical Services</p>
    </div>
</section>

{{-- Blog Posts Grid --}}
<section class="py-20 bg-white dark:bg-black">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($posts->isEmpty())
            <div class="text-center py-20">
                <flux:icon name="document-text" class="size-16 mx-auto text-neutral-300 dark:text-neutral-600 mb-4" />
                <h2 class="text-2xl font-bold text-navy-800 dark:text-white mb-2">Coming Soon</h2>
                <p class="text-neutral-500">Blog posts are being prepared. Check back later!</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($posts as $post)
                    <article class="group bg-neutral-50 dark:bg-neutral-900 rounded-2xl overflow-hidden border border-neutral-200 dark:border-neutral-800 hover:shadow-xl hover:shadow-fire/5 dark:hover:shadow-fire/5 transition-all duration-300">
                        <a href="{{ route('blog.single', $post->slug) }}" class="block">
                            @if($post->featuredImage)
                                <div class="aspect-[16/9] overflow-hidden">
                                    <img src="{{ $post->featuredImage->url }}" alt="{{ $post->title }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                </div>
                            @else
                                <div class="aspect-[16/9] bg-gradient-to-br from-navy-800 to-navy-950 flex items-center justify-center">
                                    <flux:icon name="document-text" class="size-12 text-white/30" />
                                </div>
                            @endif
                            <div class="p-6">
                                <div class="flex items-center gap-2 text-xs text-neutral-500 mb-3">
                                    <span>{{ $post->published_at->format('M d, Y') }}</span>
                                    @if($post->author)
                                        <span>&middot;</span>
                                        <span>{{ $post->author }}</span>
                                    @endif
                                </div>
                                <h2 class="text-lg font-bold text-navy-800 dark:text-white mb-2 group-hover:text-fire dark:group-hover:text-fire-light transition-colors line-clamp-2">
                                    {{ $post->title }}
                                </h2>
                                <p class="text-sm text-neutral-600 dark:text-neutral-400 line-clamp-3">
                                    {{ $post->excerpt ?: Str::limit(strip_tags($post->content), 150) }}
                                </p>
                                <div class="mt-4 text-sm font-semibold text-fire dark:text-fire-light group-hover:underline underline-offset-2">
                                    Read More &rarr;
                                </div>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

@endsection
