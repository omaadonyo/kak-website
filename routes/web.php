<?php

use App\Livewire\Admin\Analytics;
use App\Livewire\Admin\MainDashboard;
use App\Livewire\Admin\MediaLibrary;
use App\Livewire\Admin\PageEditor;
use App\Livewire\Admin\PostManager;
use App\Livewire\Admin\SiteSettings;
use App\Models\PageSection;
use App\Models\Post;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home', ['sectionData' => PageSection::getPageSectionData('home')]);
})->name('home');

Route::get('/about', function () {
    return view('pages.about', ['sectionData' => PageSection::getPageSectionData('about')]);
})->name('about');

Route::get('/services', function () {
    return view('pages.services', ['sectionData' => PageSection::getPageSectionData('services')]);
})->name('services');

Route::get('/contact', function () {
    return view('pages.contact', ['sectionData' => PageSection::getPageSectionData('contact')]);
})->name('contact');

Route::get('/how-it-works', function () {
    return view('pages.how-it-works', ['sectionData' => PageSection::getPageSectionData('how-it-works')]);
})->name('how-it-works');

Route::get('/projects', function () {
    return view('pages.projects', ['sectionData' => PageSection::getPageSectionData('projects')]);
})->name('projects');

Route::get('/blog', function () {
    $posts = Post::published()->orderBy('published_at', 'desc')->get();
    return view('pages.blog', ['posts' => $posts]);
})->name('blog');

Route::get('/blog/{slug}', function ($slug) {
    $post = Post::published()->where('slug', $slug)->firstOrFail();
    return view('pages.blog-single', ['post' => $post]);
})->name('blog.single');

Route::get('/robots.txt', function () {
    return response("User-agent: *\nAllow: /\nSitemap: " . route('sitemap'))->header('Content-Type', 'text/plain');
})->name('robots');

Route::get('/sitemap.xml', function () {
    $pages = [
        ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly'],
        ['loc' => route('about'), 'priority' => '0.8', 'changefreq' => 'monthly'],
        ['loc' => route('services'), 'priority' => '0.9', 'changefreq' => 'monthly'],
        ['loc' => route('contact'), 'priority' => '0.7', 'changefreq' => 'monthly'],
        ['loc' => route('how-it-works'), 'priority' => '0.7', 'changefreq' => 'monthly'],
        ['loc' => route('projects'), 'priority' => '0.8', 'changefreq' => 'weekly'],
        ['loc' => route('blog'), 'priority' => '0.9', 'changefreq' => 'weekly'],
    ];

    $posts = Post::published()->get();
    foreach ($posts as $post) {
        $pages[] = [
            'loc' => route('blog.single', $post->slug),
            'priority' => '0.6',
            'changefreq' => 'monthly',
            'lastmod' => $post->updated_at->toW3cString(),
        ];
    }

    return response()->view('sitemap', ['pages' => $pages])->header('Content-Type', 'application/xml');
})->name('sitemap');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::redirect('dashboard', '/admin');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', MainDashboard::class)->name('dashboard');
        Route::get('/pages/{page?}', PageEditor::class)->name('pages');
        Route::get('/media', MediaLibrary::class)->name('media');
        Route::get('/analytics', Analytics::class)->name('analytics');
        Route::get('/posts', PostManager::class)->name('posts');
        Route::get('/settings', SiteSettings::class)->name('settings');
    });
});

Route::get('/preview/{page}', function ($page) {
    $pages = App\Models\PageSection::PAGES;
    if (!in_array($page, $pages)) abort(404);
    return view('pages.' . $page, [
        'sectionData' => App\Models\PageSection::getPageSectionData($page),
        'preview' => true,
    ]);
})->name('preview');

require __DIR__.'/settings.php';
