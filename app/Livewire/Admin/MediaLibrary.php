<?php

namespace App\Livewire\Admin;

use App\Models\Media;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class MediaLibrary extends Component
{
    use WithFileUploads, WithPagination;

    public $showUploadModal = false;
    public $upload;
    public $uploadName;
    public $uploadAltText;
    public $search = '';
    public $deleteId = null;

    protected function rules()
    {
        return [
            'upload' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'uploadName' => 'nullable|string|max:255',
            'uploadAltText' => 'nullable|string|max:255',
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function save()
    {
        $this->validate();

        $file = $this->upload;
        $name = $this->uploadName ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $fileName = $file->getClientOriginalName();
        $path = $file->store('media', 'public');

        Media::create([
            'user_id' => auth()->id(),
            'name' => $name,
            'file_name' => $fileName,
            'mime_type' => $file->getMimeType(),
            'path' => $path,
            'disk' => 'public',
            'size' => $file->getSize(),
            'alt_text' => $this->uploadAltText,
        ]);

        $this->reset(['upload', 'uploadName', 'uploadAltText', 'showUploadModal']);
        $this->dispatch('media-uploaded');
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $media = Media::find($this->deleteId);
        if ($media) {
            Storage::disk($media->disk)->delete($media->path);
            $media->delete();
        }
        $this->deleteId = null;
        $this->dispatch('media-deleted');
    }

    public function cancelDelete()
    {
        $this->deleteId = null;
    }

    public function render()
    {
        $mediaItems = Media::when($this->search, function ($q) {
            $q->where('name', 'like', "%{$this->search}%")
              ->orWhere('alt_text', 'like', "%{$this->search}%");
        })->latest()->paginate(24);

        return view('livewire.admin.media-library', [
            'mediaItems' => $mediaItems,
        ])->layout('layouts.app', ['title' => 'Media Library']);
    }
}
