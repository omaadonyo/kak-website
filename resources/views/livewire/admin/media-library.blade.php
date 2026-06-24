<div class="[grid-area:main] p-6 lg:p-8 [[data-flux-container]_&]:px-0 space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <flux:heading size="xl" class="font-bold">Media Library</flux:heading>
            <flux:subheading>Upload and manage your website images</flux:subheading>
        </div>
            <flux:button wire:click="$set('showUploadModal', true)" class="btn-action-success" icon="plus">Upload Media</flux:button>
        </div>

    {{-- Search Bar --}}
    <div class="flex items-center gap-3">
        <div class="relative flex-1 max-w-md">
            <flux:input wire:model.live.debounce.300ms="search" placeholder="Search media..." icon="magnifying-glass" />
        </div>
        @if($search)
            <flux:button wire:click="$set('search', '')" size="sm" text>Clear</flux:button>
        @endif
    </div>

    {{-- Media Grid --}}
    @if($mediaItems->isEmpty())
        <div class="flex flex-col items-center justify-center rounded-xl border-2 border-dashed py-20 dark:border-zinc-700">
            <flux:icon icon="photo" class="mb-4 h-12 w-12 text-zinc-300 dark:text-zinc-600" />
            <flux:heading class="mb-1">No media found</flux:heading>
            <flux:subheading class="mb-4">Upload your first image to get started</flux:subheading>
        <flux:button wire:click="$set('showUploadModal', true)" class="btn-action-success" icon="plus">Upload Media</flux:button>
        </div>
    @else
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
            @foreach($mediaItems as $media)
                <div class="group relative overflow-hidden rounded-xl border bg-white dark:border-zinc-700 dark:bg-zinc-900">
                    <div class="aspect-square overflow-hidden bg-zinc-100 dark:bg-zinc-800">
                        <img src="{{ Storage::url($media->path) }}"
                             alt="{{ $media->alt_text ?: $media->name }}"
                             class="h-full w-full object-cover transition duration-300 group-hover:scale-110">
                    </div>
                    <div class="absolute inset-0 flex items-center justify-center gap-2 bg-black/50 opacity-0 transition group-hover:opacity-100">
                        <flux:button wire:click="confirmDelete({{ $media->id }})" icon="trash" size="sm" class="btn-action-danger" />
                    </div>
                    <div class="p-2">
                        <p class="truncate text-xs font-medium">{{ $media->name }}</p>
                        <p class="text-xs text-zinc-400">{{ $media->formatted_size }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $mediaItems->links(data: ['wire:navigate' => true]) }}
        </div>
    @endif

    {{-- Upload Modal --}}
    <flux:modal wire:model="showUploadModal" class="w-full max-w-lg">
        <div class="space-y-4">
            <div>
                <flux:heading>Upload Media</flux:heading>
                <flux:subheading>Select an image file to upload</flux:subheading>
            </div>

            <div x-data="{ uploading: false, progress: 0 }"
                 x-on:livewire-upload-start="uploading = true"
                 x-on:livewire-upload-finish="uploading = false"
                 x-on:livewire-upload-error="uploading = false"
                 x-on:livewire-upload-progress="progress = $event.detail.progress">
                <div class="flex items-center justify-center">
                    <label class="flex w-full cursor-pointer flex-col items-center justify-center rounded-lg border-2 border-dashed p-8 transition hover:border-fire dark:border-zinc-600">
                        <flux:icon icon="cloud-arrow-up" class="mb-2 h-8 w-8 text-zinc-400" />
                        <span class="text-sm font-medium text-zinc-600 dark:text-zinc-400">
                            @if($upload) {{ $upload->getClientOriginalName() }} @else Click to choose an image @endif
                        </span>
                        <span class="mt-1 text-xs text-zinc-400">PNG, JPG, WebP up to 10MB</span>
                        <input type="file" wire:model.live="upload" class="hidden" accept="image/*">
                    </label>
                </div>

                <div x-show="uploading" class="mt-3">
                    <div class="h-2 overflow-hidden rounded-full bg-zinc-200 dark:bg-zinc-700">
                        <div class="h-full rounded-full bg-fire transition-all duration-300"
                             x-bind:style="'width: ' + progress + '%'"></div>
                    </div>
                    <p class="mt-1 text-xs text-zinc-500" x-text="'Uploading: ' + progress + '%'"></p>
                </div>

                @error('upload') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>

            <flux:input wire:model="uploadName" label="File Name" placeholder="Leave blank to use original name" />
            <flux:input wire:model="uploadAltText" label="Alt Text" placeholder="Describe the image for accessibility" />

            <div class="flex justify-end gap-2">
                <flux:button wire:click="$set('showUploadModal', false)" variant="ghost">Cancel</flux:button>
                <flux:button wire:click="save" class="btn-action-primary" icon="check" :disabled="!$upload">Upload</flux:button>
            </div>
        </div>
    </flux:modal>

    {{-- Delete Confirmation Modal --}}
    <flux:modal wire:model="deleteId" class="w-full max-w-sm">
        <div class="text-center">
            <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-red-100 dark:bg-red-900">
                <flux:icon icon="exclamation-triangle" class="h-6 w-6 text-red-600 dark:text-red-400" />
            </div>
            <flux:heading>Delete Media?</flux:heading>
            <flux:subheading class="mt-1">This action cannot be undone. The file will be permanently removed.</flux:subheading>
            <div class="mt-4 flex justify-center gap-2">
                <flux:button wire:click="cancelDelete" variant="ghost">Cancel</flux:button>
                <flux:button wire:click="delete" class="btn-action-danger" icon="trash">Delete</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
