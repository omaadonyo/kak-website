<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class PageSection extends Model
{
    const PAGES = ['home', 'about', 'services', 'contact', 'how-it-works', 'projects'];
    const LOCALES = ['en'];

    protected $fillable = [
        'page', 'section', 'locale', 'title', 'subtitle',
        'description', 'content', 'image_id', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'content' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function image()
    {
        return $this->belongsTo(Media::class, 'image_id');
    }

    /**
     * Get the sections for a given page, keyed by section name.
     */
    public static function getPageSections(string $page, string $locale = 'en'): \Illuminate\Database\Eloquent\Collection
    {
        return static::where('page', $page)
            ->where('locale', $locale)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Get sections indexed by section key for easy access in blade.
     */
    public static function getPageSectionData(string $page, string $locale = 'en'): array
    {
        $sections = [];
        $items = static::with('image')
            ->where('page', $page)
            ->where('locale', $locale)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->each(function ($item) {
                if (is_string($item->content)) {
                    $item->content = json_decode($item->content, true) ?? [];
                }
            });

        foreach ($items as $section) {
            $sections[$section->section] = $section;
        }

        return $sections;
    }

    /**
     * Get section definitions for a page (for admin tab rendering).
     */
    public static function getSectionDefinitions(string $page): array
    {
        $definitions = [
            'home' => [
                'hero'      => ['label' => 'Hero Slider', 'fields' => ['title', 'description', 'image', 'content'], 'structure' => ['content' => ['slides' => ['title' => '', 'subtitle' => '', 'description' => '']]]],
                'stats'     => ['label' => 'Stats Counters', 'fields' => ['content'], 'structure' => ['content' => ['items' => ['number' => '', 'label' => '']]]],
                'clientele' => ['label' => 'Clientelle', 'fields' => ['title', 'subtitle', 'content'], 'structure' => ['content' => ['clients' => ['name' => '']]]],
                'services'  => ['label' => 'Services Overview', 'fields' => ['title', 'subtitle', 'description', 'content'], 'structure' => ['content' => ['items' => ['title' => '', 'description' => '', 'icon' => '']]]],
                'projects'  => ['label' => 'Projects Preview', 'fields' => ['title', 'subtitle', 'description', 'content'], 'structure' => ['content' => ['badge' => null]]],
                'gallery'   => ['label' => 'Gallery', 'fields' => ['title', 'subtitle', 'content'], 'structure' => ['content' => ['images' => ['media_id' => '', 'alt' => '']]]],
                'why-us'    => ['label' => 'Why Choose Us', 'fields' => ['title', 'subtitle', 'content'], 'structure' => ['content' => ['items' => ['title' => '', 'description' => '']]]],
                'cta'       => ['label' => 'Call to Action', 'fields' => ['title', 'description', 'image', 'content'], 'structure' => ['content' => ['button_text' => null, 'phone' => null]]],
            ],
            'about' => [
                'hero'    => ['label' => 'Hero', 'fields' => ['title', 'subtitle', 'description', 'image', 'content'], 'structure' => ['content' => ['badge' => null]]],
                'story'   => ['label' => 'Our Story', 'fields' => ['title', 'description', 'content'], 'structure' => ['content' => ['stats' => ['number' => '', 'label' => '']]]],
                'mission' => ['label' => 'Mission & Vision', 'fields' => ['title', 'content'], 'structure' => ['content' => [
                    'mission' => ['_object' => true, 'title' => '', 'description' => ''],
                    'vision'  => ['_object' => true, 'title' => '', 'description' => ''],
                ]]],
                'values'  => ['label' => 'Core Values', 'fields' => ['title', 'content'], 'structure' => ['content' => ['items' => ['title' => '', 'description' => '']]]],
                'cta'     => ['label' => 'Call to Action', 'fields' => ['title', 'description', 'content'], 'structure' => ['content' => ['po_box' => null]]],
            ],
            'services' => [
                'hero'     => ['label' => 'Hero', 'fields' => ['title', 'subtitle', 'description', 'image', 'content'], 'structure' => ['content' => ['badge' => null]]],
                'services' => ['label' => 'Service Cards', 'fields' => ['title', 'subtitle', 'content'], 'structure' => ['content' => ['items' => ['title' => '', 'description' => '', 'features' => [], 'icon' => '']]]],
                'cta'      => ['label' => 'Call to Action', 'fields' => ['title', 'description'], 'structure' => []],
            ],
            'contact' => [
                'hero' => ['label' => 'Hero', 'fields' => ['title', 'subtitle', 'description', 'image', 'content'], 'structure' => ['content' => ['badge' => null]]],
                'info' => ['label' => 'Contact Info', 'fields' => ['title', 'content'], 'structure' => ['content' => [
                    'address' => ['_object' => true, 'label' => '', 'line1' => '', 'line2' => ''],
                    'phones'  => ['_object' => true, 'label' => '', 'numbers' => []],
                    'email'   => ['_object' => true, 'label' => '', 'address' => ''],
                    'hours'   => ['_object' => true, 'label' => '', 'lines' => []],
                ]]],
                'form' => ['label' => 'Contact Form', 'fields' => ['title', 'subtitle', 'description', 'content'], 'structure' => ['content' => ['services' => []]]],
                'map'  => ['label' => 'Map', 'fields' => ['content'], 'structure' => ['content' => ['embed_url' => null]]],
            ],
            'how-it-works' => [
                'hero'     => ['label' => 'Hero', 'fields' => ['title', 'subtitle', 'description', 'image', 'content'], 'structure' => ['content' => ['badge' => null]]],
                'steps'    => ['label' => 'Steps Timeline', 'fields' => ['title', 'content'], 'structure' => ['content' => ['steps' => ['step' => '', 'title' => '', 'description' => '']]]],
                'features' => ['label' => 'Tracker Features', 'fields' => ['title', 'content'], 'structure' => ['content' => ['items' => ['title' => '', 'description' => '']]]],
                'cta'      => ['label' => 'Call to Action', 'fields' => ['title', 'description'], 'structure' => []],
            ],
            'projects' => [
                'hero'  => ['label' => 'Hero', 'fields' => ['title', 'subtitle', 'description', 'image', 'content'], 'structure' => ['content' => ['badge' => null]]],
                'board' => ['label' => 'Project Board', 'fields' => ['title', 'content'], 'structure' => ['content' => ['filters' => []]]],
            ],
        ];

        return $definitions[$page] ?? [];
    }
}
