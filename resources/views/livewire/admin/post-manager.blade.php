<div class="[grid-area:main] p-6 lg:p-8 [[data-flux-container]_&]:px-0">
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Posts</flux:heading>
        <flux:button wire:click="create" class="btn-action-success" icon="plus">New Post</flux:button>
    </div>

    <flux:input wire:model.live.debounce="search" placeholder="Search posts..." class="mb-4 max-w-sm" />

    @if($showForm)
        <div class="bg-white dark:bg-neutral-900 rounded-xl border border-neutral-200 dark:border-neutral-700 p-6 mb-6">
            <flux:heading class="mb-4">{{ $editingPostId ? 'Edit Post' : 'New Post' }}</flux:heading>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1">Title</label>
                    <flux:input wire:model="title" placeholder="Post title" />
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1">Slug</label>
                    <flux:input wire:model="slug" placeholder="post-slug" />
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1">Author</label>
                    <flux:input wire:model="author" placeholder="Author name" />
                </div>
                <div class="flex items-end pb-2">
                    <flux:checkbox wire:model="is_published" label="Published" />
                </div>
            </div>

            {{-- Featured Image --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1">Featured Image</label>
                <div class="flex items-center gap-3">
                    @if($featured_image_id)
                        @php $img = \App\Models\Media::find($featured_image_id); @endphp
                        @if($img)
                            <div class="group relative shrink-0 overflow-hidden rounded-lg border dark:border-neutral-600">
                                <img src="{{ Storage::url($img->path) }}" class="h-16 w-24 object-cover">
                                <button wire:click="removeImage"
                                        class="absolute right-0.5 top-0.5 rounded-full bg-red-500 p-0.5 text-white opacity-0 transition group-hover:opacity-100">
                                    <flux:icon name="x-mark" class="h-3 w-3" />
                                </button>
                            </div>
                        @endif
                    @endif
                    <flux:button wire:click="openImagePicker" size="sm" icon="photo" class="text-xs btn-action-ghost">
                        {{ $featured_image_id ? 'Change Image' : 'Add Featured Image' }}
                    </flux:button>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1">Excerpt (max 300 chars)</label>
                <flux:textarea wire:model="excerpt" rows="2" placeholder="Brief summary..." />
                @error('excerpt') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-1">Content (HTML)</label>
                <div class="border border-neutral-300 dark:border-neutral-600 rounded-lg overflow-hidden">
                    <textarea wire:model="content" rows="16"
                              class="w-full px-4 py-3 bg-white dark:bg-neutral-900 text-neutral-900 dark:text-white font-mono text-sm focus:outline-none resize-y"
                              placeholder="Write your post content in HTML..."></textarea>
                </div>
                @error('content') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3">
                <flux:button wire:click="save" class="btn-action-success" icon="check">{{ $editingPostId ? 'Update Post' : 'Create Post' }}</flux:button>
                <flux:button wire:click="resetForm" variant="ghost">Cancel</flux:button>
            </div>
        </div>
    @endif

    <div class="bg-white dark:bg-neutral-900 rounded-xl border border-neutral-200 dark:border-neutral-700 overflow-hidden">
        <div class="divide-y divide-neutral-200 dark:divide-neutral-700">
            @forelse($posts as $post)
                <div class="p-4 flex items-center justify-between hover:bg-neutral-50 dark:hover:bg-neutral-800/50 transition-colors">
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        @if($post->featuredImage)
                            <img src="{{ $post->featuredImage->thumb_url }}" alt=""
                                 class="w-10 h-10 rounded-lg object-cover shrink-0 bg-neutral-100 dark:bg-neutral-800">
                        @else
                            <div class="w-10 h-10 rounded-lg bg-neutral-100 dark:bg-neutral-800 flex items-center justify-center shrink-0">
                                <flux:icon name="document-text" class="size-5 text-neutral-400" />
                            </div>
                        @endif
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="font-medium text-navy-800 dark:text-white truncate">{{ $post->title }}</span>
                                @if($post->is_published)
                                    <flux:badge color="green" size="sm">Published</flux:badge>
                                @else
                                    <flux:badge color="amber" size="sm">Draft</flux:badge>
                                @endif
                            </div>
                            <div class="text-sm text-neutral-500 mt-0.5">
                                {{ $post->excerpt ? Str::limit($post->excerpt, 80) : 'No excerpt' }}
                                <span class="mx-1.5">&middot;</span>
                                {{ $post->author ?: 'Unknown' }}
                                <span class="mx-1.5">&middot;</span>
                                {{ $post->created_at->format('M d, Y') }}
                                @if($post->published_at)
                                    <span class="mx-1.5">&middot;</span>
                                    Published {{ $post->published_at->diffForHumans() }}
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 ml-4 shrink-0">
                        <flux:button wire:click="edit({{ $post->id }})" size="sm" class="btn-action-edit" icon="pencil" />
                        <flux:button wire:click="togglePublish({{ $post->id }})" size="sm" class="btn-action-view" :icon="$post->is_published ? 'eye-slash' : 'eye'" />
                        <flux:button wire:click="confirmDelete({{ $post->id }})" size="sm" class="btn-action-danger" icon="trash" wire:confirm="Delete this post permanently?" />
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-neutral-400">
                    <flux:icon name="document-text" class="size-10 mx-auto mb-2" />
                    <p>No posts yet. Click "New Post" to create one.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="mt-4">
        {{ $posts->links(data: ['wire:navigate' => true]) }}
    </div>

    {{-- Image Picker Modal --}}
    <flux:modal wire:model="showImagePicker" class="w-full max-w-2xl">
        <div class="space-y-4">
            <div>
                <flux:heading>Select Featured Image</flux:heading>
                <flux:subheading>Choose from the media library</flux:subheading>
            </div>
            @if($mediaItems->isEmpty())
                <div class="py-8 text-center text-neutral-400">
                    <p class="text-sm">No images yet.</p>
                    <flux:button href="{{ route('admin.media') }}" wire:navigate size="sm" class="mt-2">Upload</flux:button>
                </div>
            @else
                <div class="grid grid-cols-4 gap-2 sm:grid-cols-5">
                    @foreach($mediaItems as $media)
                        <button wire:click="selectImage({{ $media->id }})"
                                class="group relative overflow-hidden rounded-lg border-2 transition hover:border-fire dark:border-neutral-600 {{ $featured_image_id === $media->id ? 'border-fire' : '' }}">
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
