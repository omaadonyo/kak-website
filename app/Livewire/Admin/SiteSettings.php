<?php

namespace App\Livewire\Admin;

use App\Models\Media;
use App\Models\SiteSetting;
use Livewire\Component;

class SiteSettings extends Component
{
    public $activeTab = 'brand';
    public $site_name = '';
    public $site_description = '';
    public $primary_color = '#DC2626';
    public $secondary_color = '#1E3A5F';
    public $font_family = 'Inter';
    public $footer_copyright = '';
    public $footer_description = '';
    public $address = '';
    public $phone = '';
    public $email = '';
    public $working_hours = '';
    public $social_facebook = '';
    public $social_twitter = '';
    public $social_linkedin = '';
    public $social_tiktok = '';
    public $og_image_id = null;
    public $showImagePicker = false;

    public function mount()
    {
        $keys = [
            'site_name', 'site_description', 'primary_color', 'secondary_color',
            'font_family', 'footer_copyright', 'footer_description',
            'address', 'phone', 'email', 'working_hours',
            'social_facebook', 'social_twitter', 'social_linkedin', 'social_tiktok',
            'og_image_id',
        ];

        foreach ($keys as $key) {
            $this->$key = SiteSetting::get($key, $this->$key);
        }
    }

    public function openImagePicker()
    {
        $this->showImagePicker = true;
    }

    public function selectImage($mediaId)
    {
        $this->og_image_id = $mediaId;
        $this->showImagePicker = false;
    }

    public function removeImage()
    {
        $this->og_image_id = null;
    }

    public function save()
    {
        $keys = [
            'site_name', 'site_description', 'primary_color', 'secondary_color',
            'font_family', 'footer_copyright', 'footer_description',
            'address', 'phone', 'email', 'working_hours',
            'social_facebook', 'social_twitter', 'social_linkedin', 'social_tiktok',
            'og_image_id',
        ];

        foreach ($keys as $key) {
            SiteSetting::set($key, $this->$key);
        }

        $this->dispatch('notify', message: 'Settings saved successfully!');
    }

    public function render()
    {
        $mediaItems = Media::latest()->take(50)->get();

        return view('livewire.admin.site-settings', [
            'mediaItems' => $mediaItems,
        ])->layout('layouts.app', ['title' => 'Site Settings']);
    }
}
