<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\PageSection;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaSeeder extends Seeder
{
    protected array $images = [];

    public function __construct()
    {
        $this->images = [
            // Hero images per page
            'hero-home' => [
                'url' => 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?w=1600&q=80',
                'alt' => 'Professional handyman tools',
            ],
            'hero-about' => [
                'url' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=1600&q=80',
                'alt' => 'Team meeting at office',
            ],
            'hero-services' => [
                'url' => 'https://images.unsplash.com/photo-1504148455328-c376907d081c?w=1600&q=80',
                'alt' => 'Construction and handyman services',
            ],
            'hero-contact' => [
                'url' => 'https://images.unsplash.com/photo-1556761175-b413da4baf72?w=1600&q=80',
                'alt' => 'Contact us office',
            ],
            'hero-how-it-works' => [
                'url' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=1600&q=80',
                'alt' => 'Business process documentation',
            ],
            'hero-projects' => [
                'url' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=1600&q=80',
                'alt' => 'Project management workspace',
            ],
            // Blog fallback
            'blog-fallback' => [
                'url' => 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=1920&q=80',
                'alt' => 'Blog writing workspace',
            ],
            // Gallery images
            'gallery-1' => ['url' => 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?w=1200&q=80', 'alt' => 'Professional tool set'],
            'gallery-2' => ['url' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=1200&q=80', 'alt' => 'Project planning'],
            'gallery-3' => ['url' => 'https://images.unsplash.com/photo-1504148455328-c376907d081c?w=1200&q=80', 'alt' => 'Construction site'],
            'gallery-4' => ['url' => 'https://images.unsplash.com/photo-1589939705384-5185137a7f0f?w=1200&q=80', 'alt' => 'Plumbing work'],
            'gallery-5' => ['url' => 'https://images.unsplash.com/photo-1621905252507-b35492cc74b4?w=1200&q=80', 'alt' => 'Electrical installation'],
            'gallery-6' => ['url' => 'https://images.unsplash.com/photo-1613665813446-82a78c468a1d?w=1200&q=80', 'alt' => 'Carpentry work'],
            'gallery-7' => ['url' => 'https://images.unsplash.com/photo-1588854337221-4cf9fa96059c?w=1200&q=80', 'alt' => 'Painting job'],
            'gallery-8' => ['url' => 'https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=1200&q=80', 'alt' => 'Roofing installation'],
            'gallery-9' => ['url' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1200&q=80', 'alt' => 'Tiling project'],
            'gallery-10' => ['url' => 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=1200&q=80', 'alt' => 'Landscaping design'],
        ];
    }

    public function run(): void
    {
        $disk = 'public';
        $userId = User::first()?->id;
        if (!$userId) {
            $userId = User::factory()->create(['name' => 'Admin', 'email' => 'admin@kaktech.co.ug'])->id;
            $this->command?->info('  Created default admin user');
        }

        $this->command?->info('Downloading website images...');

        foreach ($this->images as $key => $image) {
            try {
                $existing = Media::where('name', $key)->first();
                if ($existing) {
                    $this->command?->warn("  Skipping {$key} — already exists");
                    continue;
                }

                $response = Http::withOptions(['verify' => false])->timeout(30)->get($image['url']);
                if (!$response->successful()) {
                    $this->command?->error("  Failed to download {$key}");
                    continue;
                }

                $ext = 'jpg';
                $fileName = $key . '.' . $ext;
                $path = 'media/' . $fileName;

                Storage::disk($disk)->put($path, $response->body());

                $media = Media::create([
                    'user_id' => $userId,
                    'name' => $key,
                    'file_name' => $fileName,
                    'mime_type' => 'image/jpeg',
                    'path' => $path,
                    'disk' => $disk,
                    'size' => strlen($response->body()),
                    'alt_text' => $image['alt'],
                ]);

                $this->command?->info("  Downloaded {$key}");

                // Store media ID for later use
                $this->images[$key]['media_id'] = $media->id;

            } catch (RequestException $e) {
                $this->command?->error("  Error downloading {$key}: " . $e->getMessage());
            }
        }

        // Link hero images to page sections
        $this->command?->info('Linking hero images to page sections...');
        $heroMap = [
            'home' => 'hero-home',
            'about' => 'hero-about',
            'services' => 'hero-services',
            'contact' => 'hero-contact',
            'how-it-works' => 'hero-how-it-works',
            'projects' => 'hero-projects',
        ];

        foreach ($heroMap as $page => $imageKey) {
            if (!isset($this->images[$imageKey]['media_id'])) continue;

            PageSection::updateOrCreate(
                ['page' => $page, 'section' => 'hero', 'locale' => 'en'],
                ['image_id' => $this->images[$imageKey]['media_id']]
            );
        }

        // Assign featured images to blog posts
        $this->command?->info('Assigning featured images to blog posts...');
        $posts = Post::all();
        $blogImgId = $this->images['blog-fallback']['media_id'] ?? null;

        foreach ($posts as $i => $post) {
            $galleryKey = 'gallery-' . (($i % 10) + 1);
            $imgId = $this->images[$galleryKey]['media_id'] ?? $blogImgId;
            if ($imgId) {
                $post->update(['featured_image_id' => $imgId]);
            }
        }

        // Update gallery section to reference media library images
        $this->command?->info('Updating gallery section...');
        $galleryImages = [];
        foreach (range(1, 10) as $i) {
            $key = 'gallery-' . $i;
            if (isset($this->images[$key]['media_id'])) {
                $media = Media::find($this->images[$key]['media_id']);
                if ($media) {
                    $galleryImages[] = [
                        'media_id' => $media->id,
                        'alt' => $media->alt_text,
                    ];
                }
            }
        }

        if (!empty($galleryImages)) {
            PageSection::updateOrCreate(
                ['page' => 'home', 'section' => 'gallery', 'locale' => 'en'],
                ['content' => ['images' => $galleryImages]]
            );
        }

        $this->command?->info('Media seeding complete!');
    }
}
