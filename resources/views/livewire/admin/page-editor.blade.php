<div class="flex h-full" x-data="{ activeSection: @entangle('activeTab') }">
    {{-- Top Bar --}}
    <div class="fixed top-0 right-0 left-0 lg:left-72 z-50 flex h-12 items-center justify-between border-b bg-white px-4 dark:border-zinc-700 dark:bg-zinc-900 page-editor-topbar">
        <div class="flex items-center gap-3">
            <div class="w-44">
                <x-custom-select
                    :options="$pages"
                    :selected="$page"
                    model="page"
                    placeholder="Select a page"
                />
            </div>
            <span class="text-xs text-zinc-400">|</span>
            <span class="text-xs text-zinc-500">Editing: <span class="font-medium text-zinc-700 dark:text-zinc-300">{{ $sectionDefinitions[$activeTab]['label'] ?? 'Select a section' }}</span></span>
        </div>
        <div class="flex items-center gap-2">
            <flux:button wire:click="saveAllSections" size="sm"
                         class="bg-gradient-to-r from-fire to-fire-dark text-white font-semibold shadow-lg shadow-fire/20 hover:from-fire-dark hover:to-fire hover:shadow-xl animate-pulse-once text-xs px-4 py-1.5" icon="check">Publish All Changes</flux:button>
        </div>
    </div>

    {{-- Main Layout --}}
    <div class="flex flex-1 min-h-0 pt-12">

        {{-- Left Panel: Section List --}}
        <div class="w-72 shrink-0 overflow-y-auto border-r bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <div class="p-3">
                <h3 class="mb-3 text-xs font-semibold uppercase tracking-wider text-zinc-400">Sections</h3>
                <div class="space-y-0.5">
                    @foreach($sectionDefinitions as $key => $def)
                        <button wire:click="selectTab('{{ $key }}')"
                                class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm font-medium transition-all
                                {{ $activeTab === $key ? 'bg-fire text-white shadow-sm' : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-800' }}">
                            <span class="flex h-7 w-7 items-center justify-center rounded-md {{ $activeTab === $key ? 'bg-white/20' : 'bg-zinc-100 dark:bg-zinc-800' }}">
                                <flux:icon name="{{ match($key) {
                                    'hero' => 'eye',
                                    'stats' => 'chart-bar',
                                    'clientele' => 'users',
                                    'services' => 'wrench',
                                    'projects' => 'folder',
                                    'gallery' => 'photo',
                                    'why-us' => 'star',
                                    'cta' => 'megaphone',
                                    'story' => 'book-open',
                                    'mission' => 'light-bulb',
                                    'values' => 'heart',
                                    'steps' => 'arrow-path',
                                    'features' => 'queue-list',
                                    'info' => 'information-circle',
                                    'form' => 'chat-bubble-left-ellipsis',
                                    'map' => 'map',
                                    'board' => 'view-columns',
                                    default => 'rectangle-stack'
                                } }}" class="size-4" />
                            </span>
                            <span class="flex-1">{{ $def['label'] }}</span>
                            @php $hasContent = !empty($this->sections[$key]['title']) || !empty($this->sections[$key]['description']) || !empty($this->sections[$key]['content']); @endphp
                            @if($hasContent)
                                <span class="flex h-2 w-2 rounded-full bg-emerald-400"></span>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Center: Preview --}}
        <div class="flex flex-1 flex-col bg-zinc-100 dark:bg-zinc-800">
            <div class="flex-1">
                <iframe id="preview-iframe"
                        src="{{ route('preview', $page) }}?t={{ time() }}"
                        class="h-full w-full border-0"
                        title="Page preview"></iframe>
            </div>
        </div>

        {{-- Right Panel: Form Fields --}}
        <div class="w-80 shrink-0 overflow-y-auto border-l bg-white dark:border-zinc-700 dark:bg-zinc-900">
            @if($activeTab && isset($sectionDefinitions[$activeTab]))
                @php
                    $def = $sectionDefinitions[$activeTab];
                    $section = $activeTab;
                    $data = $sections[$section] ?? [];
                    $fields = $def['fields'] ?? [];
                    $structure = $def['structure'] ?? [];
                @endphp
                <div wire:key="section-{{ $section }}" class="p-4 space-y-4">
                    <div class="flex items-center justify-between border-b pb-3 dark:border-zinc-700">
                        <h3 class="text-sm font-semibold">{{ $def['label'] }}</h3>
                        <flux:button wire:click="saveSection('{{ $section }}')" size="sm" class="bg-fire text-white hover:bg-fire-dark text-xs" icon="check">Save</flux:button>
                    </div>

                    @if(in_array('title', $fields))
                        <div>
                            <label class="mb-1 block text-xs font-medium text-zinc-500">Title</label>
                            <input wire:model="sections.{{ $section }}.title"
                                   class="w-full rounded-lg border px-2 py-1.5 text-sm focus:border-fire focus:ring-1 focus:ring-fire dark:border-zinc-600 dark:bg-zinc-800">
                        </div>
                    @endif

                    @if(in_array('subtitle', $fields))
                        <div>
                            <label class="mb-1 block text-xs font-medium text-zinc-500">Subtitle</label>
                            <input wire:model="sections.{{ $section }}.subtitle"
                                   class="w-full rounded-lg border px-2 py-1.5 text-sm focus:border-fire focus:ring-1 focus:ring-fire dark:border-zinc-600 dark:bg-zinc-800">
                        </div>
                    @endif

                    @if(in_array('description', $fields))
                        <div>
                            <label class="mb-1 block text-xs font-medium text-zinc-500">Description</label>
                            <textarea wire:model="sections.{{ $section }}.description" rows="3"
                                      class="w-full rounded-lg border px-2 py-1.5 text-sm focus:border-fire focus:ring-1 focus:ring-fire dark:border-zinc-600 dark:bg-zinc-800"></textarea>
                        </div>
                    @endif

                    @if(in_array('image', $fields))
                        @php $imageId = $sectionImages[$section] ?? null; $mediaItem = $imageId ? \App\Models\Media::find($imageId) : null; @endphp
                        <div>
                            <label class="mb-1 block text-xs font-medium text-zinc-500">Featured Image</label>
                            @if($mediaItem)
                                <div class="group relative mb-1 inline-block overflow-hidden rounded-lg border dark:border-zinc-600">
                                    <img src="{{ Storage::url($mediaItem->path) }}" class="h-16 w-24 object-cover">
                                    <button wire:click="removeImage('{{ $section }}')"
                                            class="absolute right-0.5 top-0.5 rounded-full bg-red-500 p-0.5 text-white opacity-0 transition group-hover:opacity-100">
                                        <flux:icon name="x-mark" class="h-3 w-3" />
                                    </button>
                                </div>
                            @endif
                            <flux:button wire:click="openImagePicker('{{ $section }}')" size="sm" icon="photo" class="text-xs">
                                {{ $mediaItem ? 'Change' : 'Add Image' }}
                            </flux:button>
                        </div>
                    @endif

                    @if(in_array('content', $fields) && !empty($structure))
                        @foreach($structure['content'] ?? [] as $field => $fieldStructure)
                            @php
                                $fieldValue = $data['content'][$field] ?? null;
                                $isObject = is_array($fieldValue) && !isset($fieldValue[0]) && !empty($fieldValue);
                            @endphp
                            <div class="rounded-lg border p-3 dark:border-zinc-700">
                                @if($fieldStructure === null)
                                    {{-- Scalar field: inline input --}}
                                    <label class="mb-1 block text-xs font-medium capitalize text-zinc-500">{{ str_replace('_', ' ', $field) }}</label>
                                    <input wire:model="sections.{{ $section }}.content.{{ $field }}"
                                           class="w-full rounded-lg border px-2 py-1.5 text-sm focus:border-fire focus:ring-1 focus:ring-fire dark:border-zinc-600 dark:bg-zinc-800">
                                @elseif($isObject || (isset($fieldStructure['_object']) && !$isObject))
                                    {{-- Keyed sub-object: inline sub-fields --}}
                                    @php $objDef = $fieldStructure; if (isset($objDef['_object'])) unset($objDef['_object']); $objData = $fieldValue ?? []; @endphp
                                    <label class="mb-2 block text-xs font-medium capitalize text-zinc-500">{{ str_replace('_', ' ', $field) }}</label>
                                    @foreach($objDef as $subKey => $subDefault)
                                        @if(is_array($subDefault))
                                            {{-- Sub-array: show list of inputs --}}
                                            <div class="mb-2">
                                                <label class="mb-0.5 block text-[10px] font-medium text-zinc-400 capitalize">{{ str_replace('_', ' ', $subKey) }}</label>
                                                @php $subItems = $objData[$subKey] ?? []; @endphp
                                                @if(empty($subItems))
                                                    <p class="text-[10px] text-zinc-400 italic">Empty</p>
                                                @else
                                                    @foreach($subItems as $si => $sv)
                                                        <div class="mb-0.5 flex items-center gap-1">
                                                            <input wire:model="sections.{{ $section }}.content.{{ $field }}.{{ $subKey }}.{{ $si }}"
                                                                   class="w-full rounded border px-2 py-1 text-xs dark:border-zinc-600 dark:bg-zinc-800" />
                                                            <button wire:click="removeSimpleContentSubItem('{{ $section }}', '{{ $field }}', '{{ $subKey }}', {{ $si }})"
                                                                    class="shrink-0 text-red-400 hover:text-red-600">
                                                                <flux:icon name="x-mark" class="h-3 w-3" />
                                                            </button>
                                                        </div>
                                                    @endforeach
                                                @endif
                                                <button wire:click="addSimpleContentSubItem('{{ $section }}', '{{ $field }}', '{{ $subKey }}')"
                                                        class="mt-0.5 flex items-center gap-0.5 text-[10px] text-fire hover:text-fire-dark">
                                                    <flux:icon name="plus" class="h-2.5 w-2.5" /> Add {{ str_replace('_', ' ', $subKey) }}
                                                </button>
                                            </div>
                                        @else
                                            <div class="mb-2">
                                                <label class="mb-0.5 block text-[10px] font-medium text-zinc-400 capitalize">{{ str_replace('_', ' ', $subKey) }}</label>
                                                @if(strlen($subKey) > 6 && $subKey !== 'label' && $subKey !== 'number')
                                                    <textarea wire:model="sections.{{ $section }}.content.{{ $field }}.{{ $subKey }}" rows="2"
                                                              class="w-full rounded-lg border px-2 py-1 text-xs focus:border-fire focus:ring-1 focus:ring-fire dark:border-zinc-600 dark:bg-zinc-800"></textarea>
                                                @else
                                                    <input wire:model="sections.{{ $section }}.content.{{ $field }}.{{ $subKey }}"
                                                           class="w-full rounded-lg border px-2 py-1 text-xs focus:border-fire focus:ring-1 focus:ring-fire dark:border-zinc-600 dark:bg-zinc-800">
                                                @endif
                                            </div>
                                        @endif
                                    @endforeach
                                @else
                                    {{-- Array field (structured items or simple list) --}}
                                    @php $items = $data['content'][$field] ?? []; @endphp
                                    <div class="mb-2 flex items-center justify-between">
                                        <span class="text-xs font-medium capitalize text-zinc-500">{{ str_replace('_', ' ', $field) }}</span>
                                        @if(is_array($fieldStructure) && !empty($fieldStructure))
                                            <flux:button wire:click="addContentItem('{{ $section }}', '{{ $field }}')" size="sm" icon="plus" class="text-xs">Add</flux:button>
                                        @else
                                            <flux:button wire:click="addSimpleItem('{{ $section }}', '{{ $field }}', '')" size="sm" icon="plus" class="text-xs">Add</flux:button>
                                        @endif
                                    </div>
                                    @if(empty($items))
                                        <p class="py-2 text-center text-xs text-zinc-400">No items yet</p>
                                    @else
                                        <div class="space-y-1.5 max-h-60 overflow-y-auto">
                                            @foreach($items as $i => $item)
                                                @if(is_array($item) && (!empty($fieldStructure) || !empty($item)))
                                                    @php $hasMediaId = !empty($item['media_id']); $galleryImg = $hasMediaId ? \App\Models\Media::find($item['media_id']) : null; @endphp
                                                    <div class="group flex items-start gap-2 rounded bg-zinc-50 p-2 dark:bg-zinc-800">
                                                        @if($galleryImg)
                                                            <div class="shrink-0 overflow-hidden rounded border dark:border-zinc-600">
                                                                <img src="{{ Storage::url($galleryImg->path) }}" class="h-10 w-14 object-cover">
                                                            </div>
                                                        @endif
                                                        <div class="flex-1 min-w-0">
                                                            <span class="block truncate text-xs font-medium">{{ $item['title'] ?? $item['step'] ?? $item['alt'] ?? $item['name'] ?? 'Item ' . ($i + 1) }}</span>
                                                            @if(!empty($item['description']))
                                                                <span class="block truncate text-[10px] text-zinc-400">{{ Str::limit($item['description'], 40) }}</span>
                                                            @endif
                                                        </div>
                                                        <div class="flex shrink-0 gap-0.5 opacity-0 transition group-hover:opacity-100">
                                                            <flux:button wire:click="editContentItem('{{ $section }}', '{{ $field }}', {{ $i }})" size="sm" icon="pencil" class="text-xs" />
                                                            <flux:button wire:click="removeContentItem('{{ $section }}', '{{ $field }}', {{ $i }})" size="sm" icon="trash" class="text-xs text-red-500" />
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="group flex items-center gap-1 rounded bg-zinc-50 px-2 py-1 dark:bg-zinc-800">
                                                        <span class="flex-1 truncate text-xs">{{ is_string($item) ? $item : ($item['name'] ?? 'Item ' . ($i + 1)) }}</span>
                                                        <button wire:click="removeSimpleItem('{{ $section }}', '{{ $field }}', {{ $i }})"
                                                                class="shrink-0 text-red-400 opacity-0 transition hover:text-red-600 group-hover:opacity-100">
                                                            <flux:icon name="x-mark" class="h-3 w-3" />
                                                        </button>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    @endif
                                @endif
                            </div>
                        @endforeach
                    @endif
                </div>
            @else
                <div class="flex items-center justify-center h-full text-zinc-400">
                    <div class="text-center p-8">
                        <flux:icon name="cursor-arrow-rays" class="size-10 mx-auto mb-2" />
                        <p class="text-sm">Select a section from the left panel to edit its content</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Content Item Editor Modal --}}
    <flux:modal wire:model="showContentItemModal" class="w-full max-w-lg">
        @if($editingContentSection && $editingContentField && !is_null($contentItemForm))
            @php $fields = array_keys($contentItemForm); @endphp
            <div wire:key="item-form-{{ $editingContentSection }}-{{ $editingContentField }}-{{ $editingContentIndex ?? 'new' }}" class="space-y-4">
                <div>
                    <flux:heading>Edit Item</flux:heading>
                    <flux:subheading>{{ $editingContentIndex !== null ? 'Update' : 'Add new' }} item for {{ str_replace('_', ' ', $editingContentField) }}</flux:subheading>
                </div>
                @foreach($fields as $f)
                    @if($f === 'media_id')
                        @php $modalMediaId = $contentItemForm['media_id'] ?? null; $modalMedia = $modalMediaId ? \App\Models\Media::find($modalMediaId) : null; @endphp
                        <div wire:key="field-{{ $f }}">
                            <label class="mb-1 block text-xs font-medium text-zinc-500">Media ID</label>
                            @if($modalMedia)
                                <div class="mb-2 overflow-hidden rounded-lg border dark:border-zinc-600">
                                    <img src="{{ Storage::url($modalMedia->path) }}" class="h-20 w-full object-cover">
                                </div>
                            @endif
                            <input wire:model="contentItemForm.media_id"
                                   class="w-full rounded-lg border px-2 py-1.5 text-sm focus:border-fire focus:ring-1 focus:ring-fire dark:border-zinc-600 dark:bg-zinc-800" />
                        </div>
                    @elseif(is_array($contentItemForm[$f] ?? null))
                        <div wire:key="field-{{ $f }}" x-data="{ items: $wire.entangle('contentItemForm.{{ $f }}') }">
                            <label class="mb-1 block text-xs font-medium text-zinc-500 capitalize">{{ str_replace('_', ' ', $f) }}</label>
                            @foreach(($contentItemForm[$f] ?? []) as $fi => $fv)
                                <div wire:key="sub-{{ $f }}-{{ $fi }}" class="mb-1 flex items-center gap-1">
                                    <input wire:model="contentItemForm.{{ $f }}.{{ $fi }}"
                                           class="w-full rounded border px-2 py-1 text-xs dark:border-zinc-600 dark:bg-zinc-800" />
                                    <button type="button" wire:click="removeModalSubItem('{{ $f }}', {{ $fi }})"
                                            class="shrink-0 text-red-400 hover:text-red-600">
                                        <flux:icon name="x-mark" class="h-3 w-3" />
                                    </button>
                                </div>
                            @endforeach
                            <button type="button" wire:click="addModalSubItem('{{ $f }}')"
                                    class="mt-0.5 flex items-center gap-0.5 text-xs text-fire hover:text-fire-dark">
                                <flux:icon name="plus" class="h-3 w-3" /> Add {{ str_replace('_', ' ', $f) }}
                            </button>
                        </div>
                    @else
                        <div wire:key="field-{{ $f }}">
                            <label class="mb-1 block text-xs font-medium text-zinc-500 capitalize">{{ str_replace('_', ' ', $f) }}</label>
                            @if(strlen($f) > 8 && $f !== 'step')
                                <textarea wire:model="contentItemForm.{{ $f }}" rows="2"
                                          class="w-full rounded-lg border px-2 py-1.5 text-sm focus:border-fire focus:ring-1 focus:ring-fire dark:border-zinc-600 dark:bg-zinc-800"></textarea>
                            @else
                                <input wire:model="contentItemForm.{{ $f }}"
                                       class="w-full rounded-lg border px-2 py-1.5 text-sm focus:border-fire focus:ring-1 focus:ring-fire dark:border-zinc-600 dark:bg-zinc-800" />
                            @endif
                        </div>
                    @endif
                @endforeach
                <div class="flex justify-end gap-2">
                    <flux:button wire:click="resetContentItemModal" variant="ghost">Cancel</flux:button>
                    <flux:button wire:click="saveContentItem" class="bg-fire text-white hover:bg-fire-dark" icon="check">Save</flux:button>
                </div>
            </div>
        @endif
    </flux:modal>

    {{-- Image Picker Modal --}}
    <flux:modal wire:model="showImagePicker" class="w-full max-w-2xl">
        <div class="space-y-4">
            <div>
                <flux:heading>Select Image</flux:heading>
                <flux:subheading>Choose from the media library</flux:subheading>
            </div>
            @if($mediaItems->isEmpty())
                <div class="py-8 text-center text-zinc-400">
                    <p class="text-sm">No images yet.</p>
                    <flux:button href="{{ route('admin.media') }}" wire:navigate size="sm" class="mt-2">Upload</flux:button>
                </div>
            @else
                <div class="grid grid-cols-4 gap-2 sm:grid-cols-5">
                    @foreach($mediaItems as $media)
                        <button wire:click="selectImage({{ $media->id }})"
                                class="group relative overflow-hidden rounded-lg border-2 transition hover:border-fire dark:border-zinc-600">
                            <div class="aspect-square overflow-hidden bg-zinc-100 dark:bg-zinc-800">
                                <img src="{{ Storage::url($media->path) }}" class="h-full w-full object-cover">
                            </div>
                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/60 to-transparent p-1 pt-4">
                                <p class="truncate text-[10px] text-white">{{ $media->name }}</p>
                            </div>
                        </button>
                    @endforeach
                </div>
            @endif
            <div class="flex justify-end gap-2">
                <flux:button wire:click="$set('showImagePicker', false)" variant="ghost">Cancel</flux:button>
            </div>
        </div>
    </flux:modal>

    <script>
    document.addEventListener('livewire:initialized', () => {
        Livewire.on('content-saved', () => {
            const iframe = document.getElementById('preview-iframe');
            if (iframe) iframe.src = iframe.src.split('?')[0] + '?t=' + Date.now();
        });
    });
    </script>
</div>
