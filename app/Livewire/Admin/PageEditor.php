<?php

namespace App\Livewire\Admin;

use App\Models\Media;
use App\Models\PageSection;
use Livewire\Component;

class PageEditor extends Component
{
    public $page;
    public $sectionDefinitions = [];
    public $sections = [];
    public $sectionImages = [];
    public $activeTab = null;
    public $showImagePicker = false;
    public $imagePickerSection = null;
    public $showContentItemModal = false;
    public $editingContentSection = null;
    public $editingContentField = null;
    public $editingContentIndex = null;
    public $contentItemForm = [];

    public function mount($page = null)
    {
        $pages = PageSection::PAGES;
        $this->page = $page && in_array($page, $pages) ? $page : $pages[0];
        $this->loadSectionData();
    }

    public function loadSectionData()
    {
        $this->sectionDefinitions = PageSection::getSectionDefinitions($this->page);
        $dbSections = PageSection::where('page', $this->page)
            ->where('locale', 'en')
            ->get()
            ->keyBy('section');

        $this->sections = [];
        $this->sectionImages = [];

        $sectionKeys = array_keys($this->sectionDefinitions);
        if (!empty($sectionKeys)) {
            $this->activeTab = $this->activeTab ?: $sectionKeys[0];
        }

        foreach ($this->sectionDefinitions as $key => $def) {
            $db = $dbSections->get($key);
            $rawContent = $db?->content ?? [];
            $content = is_string($rawContent) ? json_decode($rawContent, true) ?? [] : $rawContent;
            if (isset($content['clients']) && is_array($content['clients'])) {
                $content['clients'] = array_map(function ($c) {
                    return is_string($c) ? ['name' => $c] : $c;
                }, $content['clients']);
            }
            $this->sections[$key] = [
                'id' => $db?->id,
                'title' => $db?->title ?? '',
                'subtitle' => $db?->subtitle ?? '',
                'description' => $db?->description ?? '',
                'content' => $content,
                'is_active' => $db?->is_active ?? true,
            ];
            $this->sectionImages[$key] = $db?->image_id;
        }
    }

    public function selectTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function changePage($page)
    {
        $this->page = $page;
        $this->activeTab = null;
        $this->loadSectionData();
    }

    public function updatedPage($value)
    {
        $this->changePage($value);
    }

    public function openImagePicker($section)
    {
        $this->imagePickerSection = $section;
        $this->showImagePicker = true;
    }

    public function selectImage($mediaId)
    {
        if ($this->imagePickerSection && isset($this->sections[$this->imagePickerSection])) {
            $this->sectionImages[$this->imagePickerSection] = $mediaId;
        }
        $this->showImagePicker = false;
        $this->imagePickerSection = null;
    }

    public function removeImage($section)
    {
        $this->sectionImages[$section] = null;
    }

    public function saveSection($section)
    {
        $data = $this->sections[$section];

        PageSection::updateOrCreate(
            ['page' => $this->page, 'section' => $section, 'locale' => 'en'],
            [
                'title' => $data['title'] ?? '',
                'subtitle' => $data['subtitle'] ?? '',
                'description' => $data['description'] ?? '',
                'content' => !empty($data['content']) ? $data['content'] : null,
                'image_id' => $this->sectionImages[$section] ?? null,
                'is_active' => $data['is_active'] ?? true,
                'sort_order' => array_search($section, array_keys($this->sectionDefinitions)),
            ]
        );

        $this->dispatch('content-saved', section: $section);
        $this->dispatch('notify', message: '"' . ($this->sectionDefinitions[$section]['label'] ?? $section) . '" section saved');
    }

    public function saveAllSections()
    {
        foreach (array_keys($this->sectionDefinitions) as $section) {
            $this->saveSection($section);
        }
        $this->dispatch('notify', message: 'All sections saved for ' . ucfirst(str_replace('-', ' ', $this->page)));
    }

    public function addContentItem($section, $field)
    {
        $this->editingContentSection = $section;
        $this->editingContentField = $field;
        $this->editingContentIndex = null;
        $this->contentItemForm = $this->getEmptyItemForField($section, $field);
        $this->showContentItemModal = true;
    }

    public function editContentItem($section, $field, $index)
    {
        $this->editingContentSection = $section;
        $this->editingContentField = $field;
        $this->editingContentIndex = $index;
        $items = $this->sections[$section]['content'][$field] ?? [];
        $this->contentItemForm = $items[$index] ?? $this->getEmptyItemForField($section, $field);
        $this->showContentItemModal = true;
    }

    public function saveContentItem()
    {
        $section = $this->editingContentSection;
        $field = $this->editingContentField;
        $items = $this->sections[$section]['content'][$field] ?? [];

        if (is_null($this->editingContentIndex)) {
            $items[] = $this->contentItemForm;
        } else {
            $items[$this->editingContentIndex] = $this->contentItemForm;
        }

        $content = $this->sections[$section]['content'];
        $content[$field] = $items;
        $this->sections[$section]['content'] = $content;

        $this->resetContentItemModal();
    }

    public function removeContentItem($section, $field, $index)
    {
        $items = $this->sections[$section]['content'][$field] ?? [];
        unset($items[$index]);
        $items = array_values($items);
        $content = $this->sections[$section]['content'];
        $content[$field] = $items;
        $this->sections[$section]['content'] = $content;
    }

    public function resetContentItemModal()
    {
        $this->showContentItemModal = false;
        $this->editingContentSection = null;
        $this->editingContentField = null;
        $this->editingContentIndex = null;
        $this->contentItemForm = [];
    }

    protected function getEmptyItemForField($section, $field)
    {
        $def = $this->sectionDefinitions[$section] ?? [];
        $fieldStructure = $def['structure']['content'][$field] ?? ['title' => '', 'description' => ''];
        if (isset($fieldStructure['_object'])) {
            unset($fieldStructure['_object']);
        }
        $item = [];
        foreach ($fieldStructure as $key => $default) {
            $item[$key] = is_array($default) ? [] : '';
        }
        return $item;
    }

    public function addSimpleItem($section, $field, $value = '')
    {
        $items = $this->sections[$section]['content'][$field] ?? [];
        $items[] = $value;
        $content = $this->sections[$section]['content'];
        $content[$field] = $items;
        $this->sections[$section]['content'] = $content;
    }

    public function removeSimpleItem($section, $field, $index)
    {
        $items = $this->sections[$section]['content'][$field] ?? [];
        unset($items[$index]);
        $items = array_values($items);
        $content = $this->sections[$section]['content'];
        $content[$field] = $items;
        $this->sections[$section]['content'] = $content;
    }

    public function addSimpleContentSubItem($section, $field, $subKey, $value = '')
    {
        $items = $this->sections[$section]['content'][$field][$subKey] ?? [];
        $items[] = $value;
        $this->sections[$section]['content'][$field][$subKey] = $items;
    }

    public function removeSimpleContentSubItem($section, $field, $subKey, $index)
    {
        $items = $this->sections[$section]['content'][$field][$subKey] ?? [];
        unset($items[$index]);
        $items = array_values($items);
        $this->sections[$section]['content'][$field][$subKey] = $items;
    }

    public function addModalSubItem($field, $value = '')
    {
        $items = $this->contentItemForm[$field] ?? [];
        $items[] = $value;
        $this->contentItemForm[$field] = $items;
    }

    public function removeModalSubItem($field, $index)
    {
        $items = $this->contentItemForm[$field] ?? [];
        unset($items[$index]);
        $items = array_values($items);
        $this->contentItemForm[$field] = $items;
    }

    public function render()
    {
        $pages = PageSection::PAGES;
        $mediaItems = Media::latest()->take(50)->get();

        return view('livewire.admin.page-editor', [
            'pages' => $pages,
            'mediaItems' => $mediaItems,
        ])->layout('layouts.app', ['title' => 'Page Editor - ' . ucfirst($this->page)]);
    }


}
