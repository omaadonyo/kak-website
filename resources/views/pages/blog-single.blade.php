@extends('layouts.public')

@section('title', $post->title)
@section('meta_description', $post->excerpt ?: Str::limit(strip_tags($post->content), 160))
@section('og_title', $post->title . ' - Kak Technical Services')
@section('og_description', $post->excerpt ?: Str::limit(strip_tags($post->content), 160))
@section('og_image', $post->featuredImage?->url ?: asset('storage/media/blog-fallback.jpg'))
@section('og_type', 'article')

@section('content')

{{-- Hero --}}
<section class="relative min-h-[40vh] flex items-center justify-center overflow-hidden bg-navy-950">
    @if($post->featuredImage)
        <div class="absolute inset-0 bg-cover bg-fixed bg-center" style="background-image: url('{{ $post->featuredImage->url }}'); opacity: 0.3;"></div>
    @else
        @php $blogFallback = \App\Models\Media::where('name', 'blog-fallback')->first(); @endphp
        <div class="absolute inset-0 bg-cover bg-fixed bg-center" style="background-image: url('{{ $blogFallback?->url ?: 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=1920' }}'); opacity: 0.3;"></div>
    @endif
    <div class="absolute inset-0 bg-navy-950/80"></div>
    <div class="relative z-10 text-center px-4 pt-20 max-w-4xl">
        <div class="flex items-center justify-center gap-3 text-sm text-neutral-400 mb-4">
            @if($post->author)
                <span>{{ $post->author }}</span>
                <span>&middot;</span>
            @endif
            <span>{{ $post->published_at->format('F d, Y') }}</span>
        </div>
        <h1 class="text-3xl md:text-5xl lg:text-6xl font-bold text-white mb-4" data-animate="fade-up">{{ $post->title }}</h1>
        @if($post->excerpt)
            <p class="text-lg text-neutral-300 max-w-2xl mx-auto" data-animate="fade-up">{{ $post->excerpt }}</p>
        @endif
    </div>
</section>

{{-- Content --}}
<section class="py-16 bg-white dark:bg-black">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <article class="prose prose-lg dark:prose-invert max-w-none
            prose-headings:text-navy-800 dark:prose-headings:text-white
            prose-a:text-fire dark:prose-a:text-fire-light prose-a:no-underline hover:prose-a:underline
            prose-strong:text-navy-700 dark:prose-strong:text-neutral-200
            prose-code:bg-neutral-100 dark:prose-code:bg-neutral-800 prose-code:px-1.5 prose-code:py-0.5 prose-code:rounded
            prose-blockquote:border-fire prose-blockquote:bg-fire/5 dark:prose-blockquote:bg-fire/10 prose-blockquote:px-6 prose-blockquote:py-3 prose-blockquote:rounded-r-xl
            prose-img:rounded-xl prose-img:shadow-lg">
            {!! $post->content !!}
        </article>

        <div class="mt-12 pt-8 border-t border-neutral-200 dark:border-neutral-800">
            <a href="{{ route('blog') }}" class="inline-flex items-center gap-2 text-fire dark:text-fire-light hover:underline font-medium">
                &larr; Back to Blog
            </a>
        </div>
    </div>
</section>

@endsection
