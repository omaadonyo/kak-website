<div class="[grid-area:main] p-6 lg:p-8 [[data-flux-container]_&]:px-0 space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <flux:heading size="xl">Site Settings</flux:heading>
            <flux:subheading>Manage global site configuration</flux:subheading>
        </div>
        <flux:button wire:click="save" class="bg-gradient-to-r from-fire to-fire-dark hover:from-fire-dark hover:to-fire shadow-lg shadow-fire/20 animate-pulse-once" icon="check">Save Settings</flux:button>
    </div>

    {{-- Tab Navigation --}}
    <div class="flex gap-1 border-b border-neutral-200 dark:border-neutral-700">
        @php $tabs = [
            'brand' => ['label' => 'Brand', 'icon' => 'paint-brush'],
            'contact' => ['label' => 'Contact', 'icon' => 'phone'],
            'social' => ['label' => 'Social Media', 'icon' => 'share'],
            'seo' => ['label' => 'Footer & SEO', 'icon' => 'document-text'],
        ]; @endphp
        @foreach($tabs as $key => $tab)
            <button wire:click="$set('activeTab', '{{ $key }}')"
                    class="flex items-center gap-2 px-4 py-2.5 text-sm font-medium border-b-2 transition-all -mb-px
                    {{ $activeTab === $key ? 'border-fire text-fire' : 'border-transparent text-neutral-500 hover:text-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-200' }}">
                <flux:icon name="{{ $tab['icon'] }}" class="size-4" />
                {{ $tab['label'] }}
            </button>
        @endforeach
    </div>

    {{-- Tab Content --}}
    <div class="max-w-2xl">
        @if($activeTab === 'brand')
            <div class="bg-white dark:bg-neutral-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6 space-y-4">
                <flux:heading class="mb-4">Brand</flux:heading>
                <div>
                    <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1">Site Name</label>
                    <flux:input wire:model="site_name" placeholder="Kak Technical Services" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1">Site Description</label>
                    <flux:textarea wire:model="site_description" rows="2" placeholder="Brief site description for SEO" />
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1">Primary Color</label>
                        <div class="flex items-center gap-2">
                            <input type="color" wire:model="primary_color" class="h-9 w-9 rounded border cursor-pointer" />
                            <flux:input wire:model="primary_color" class="flex-1" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1">Secondary Color</label>
                        <div class="flex items-center gap-2">
                            <input type="color" wire:model="secondary_color" class="h-9 w-9 rounded border cursor-pointer" />
                            <flux:input wire:model="secondary_color" class="flex-1" />
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1">Font Family</label>
                    <flux:select wire:model="font_family">
                        <option value="Inter">Inter</option>
                        <option value="Poppins">Poppins</option>
                        <option value="Roboto">Roboto</option>
                        <option value="Open Sans">Open Sans</option>
                        <option value="Montserrat">Montserrat</option>
                        <option value="Lato">Lato</option>
                    </flux:select>
                </div>
            </div>
        @endif

        @if($activeTab === 'contact')
            <div class="bg-white dark:bg-neutral-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6 space-y-4">
                <flux:heading class="mb-4">Contact Info</flux:heading>
                <div>
                    <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1">Address</label>
                    <flux:input wire:model="address" placeholder="Plot 6 Vubya Road, Kampala" />
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1">Phone</label>
                        <flux:input wire:model="phone" placeholder="+256 (0)752 691 098" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1">Email</label>
                        <flux:input wire:model="email" placeholder="info@kaktechnical.co.ug" />
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1">Working Hours</label>
                    <flux:input wire:model="working_hours" placeholder="Mon-Fri 8:00-18:00, Sat 8:00-14:00" />
                </div>
            </div>
        @endif

        @if($activeTab === 'social')
            <div class="bg-white dark:bg-neutral-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6 space-y-4">
                <flux:heading class="mb-4">Social Media</flux:heading>
                <div>
                    <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1">Facebook URL</label>
                    <flux:input wire:model="social_facebook" placeholder="https://facebook.com/..." />
                </div>
                <div>
                    <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1">X (Twitter) URL</label>
                    <flux:input wire:model="social_twitter" placeholder="https://x.com/..." />
                </div>
                <div>
                    <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1">LinkedIn URL</label>
                    <flux:input wire:model="social_linkedin" placeholder="https://linkedin.com/..." />
                </div>
                <div>
                    <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1">TikTok URL</label>
                    <flux:input wire:model="social_tiktok" placeholder="https://tiktok.com/..." />
                </div>
            </div>
        @endif

        @if($activeTab === 'seo')
            <div class="bg-white dark:bg-neutral-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6 space-y-4">
                <flux:heading class="mb-4">Footer & SEO</flux:heading>
                <div>
                    <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1">Footer Copyright</label>
                    <flux:input wire:model="footer_copyright" placeholder="© 2026 Kak Technical Services. All rights reserved." />
                </div>
                <div>
                    <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1">Footer Description</label>
                    <flux:textarea wire:model="footer_description" rows="2" placeholder="Brief company description for footer" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1">Default OG Image</label>
                    <div class="flex items-center gap-3">
                        @if($og_image_id)
                            @php $img = \App\Models\Media::find($og_image_id); @endphp
                            @if($img)
                                <div class="group relative shrink-0 overflow-hidden rounded-lg border dark:border-neutral-600">
                                    <img src="{{ Storage::url($img->path) }}" class="h-16 w-28 object-cover">
                                    <button wire:click="removeImage"
                                            class="absolute right-0.5 top-0.5 rounded-full bg-red-500 p-0.5 text-white opacity-0 transition group-hover:opacity-100">
                                        <flux:icon name="x-mark" class="h-3 w-3" />
                                    </button>
                                </div>
                            @endif
                        @endif
                        <flux:button wire:click="openImagePicker" size="sm" icon="photo" class="text-xs btn-action-ghost">
                            {{ $og_image_id ? 'Change' : 'Select Image' }}
                        </flux:button>
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- Image Picker --}}
    <flux:modal wire:model="showImagePicker" class="w-full max-w-2xl">
        <div class="space-y-4">
            <div>
                <flux:heading>Select OG Image</flux:heading>
                <flux:subheading>Choose from the media library</flux:subheading>
            </div>
            @if($mediaItems->isEmpty())
                <div class="py-8 text-center text-neutral-400">
                    <p class="text-sm">No images yet.</p>
                </div>
            @else
                <div class="grid grid-cols-4 gap-2 sm:grid-cols-5">
                    @foreach($mediaItems as $media)
                        <button wire:click="selectImage({{ $media->id }})"
                                class="group relative overflow-hidden rounded-lg border-2 transition hover:border-fire dark:border-neutral-600 {{ $og_image_id === $media->id ? 'border-fire' : '' }}">
                            <div class="aspect-square overflow-hidden bg-neutral-100 dark:bg-neutral-800">
                                <img src="{{ Storage::url($media->path) }}" class="h-full w-full object-cover">
                            </div>
                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/60 to-transparent p-1 pt-4">
                                <p class="truncate text-[10px] text-white">{{ $media->name }}</p>
                            </div>
                        </button>
                    @endforeach
                </div>
            @endif
            <div class="flex justify-end">
                <flux:button wire:click="$set('showImagePicker', false)" variant="ghost">Cancel</flux:button>
            </div>
        </div>
    </flux:modal>
</div>