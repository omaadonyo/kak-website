<?php

namespace App\Livewire\Admin;

use App\Models\Media;
use App\Models\Post;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class PostManager extends Component
{
    use WithPagination;

    public $showForm = false;
    public $editingPostId = null;
    public $title = '';
    public $slug = '';
    public $content = '';
    public $excerpt = '';
    public $author = '';
    public $is_published = false;
    public $featured_image_id = null;
    public $showImagePicker = false;
    public $search = '';

    protected $rules = [
        'title' => 'required|min:3',
        'content' => 'required',
        'excerpt' => 'nullable|max:300',
        'author' => 'nullable|max:100',
        'is_published' => 'boolean',
    ];

    public function updatedTitle($value)
    {
        $this->slug = Str::slug($value);
    }

    public function create()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        $this->editingPostId = $post->id;
        $this->title = $post->title;
        $this->slug = $post->slug;
        $this->content = $post->content;
        $this->excerpt = $post->excerpt;
        $this->author = $post->author;
        $this->is_published = $post->is_published;
        $this->featured_image_id = $post->featured_image_id;
        $this->showForm = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'title' => $this->title,
            'slug' => Str::slug($this->slug ?: $this->title),
            'content' => $this->content,
            'excerpt' => $this->excerpt,
            'author' => $this->author,
            'is_published' => $this->is_published,
            'featured_image_id' => $this->featured_image_id,
        ];

        if ($this->editingPostId) {
            $post = Post::findOrFail($this->editingPostId);
            $data['published_at'] = $this->is_published && !$post->published_at ? now() : $post->published_at;
            $post->update($data);
        } else {
            $data['published_at'] = $this->is_published ? now() : null;
            Post::create($data);
        }

        $this->resetForm();
        $this->dispatch('notify', message: 'Post saved successfully!');
    }

    public function togglePublish($id)
    {
        $post = Post::findOrFail($id);
        $post->update([
            'is_published' => !$post->is_published,
            'published_at' => !$post->is_published ? now() : $post->published_at,
        ]);
    }

    public function confirmDelete($id)
    {
        Post::findOrFail($id)->delete();
        $this->dispatch('notify', message: 'Post deleted.');
    }

    public function openImagePicker()
    {
        $this->showImagePicker = true;
    }

    public function selectImage($mediaId)
    {
        $this->featured_image_id = $mediaId;
        $this->showImagePicker = false;
    }

    public function removeImage()
    {
        $this->featured_image_id = null;
    }

    public function resetForm()
    {
        $this->showForm = false;
        $this->showImagePicker = false;
        $this->editingPostId = null;
        $this->title = '';
        $this->slug = '';
        $this->content = '';
        $this->excerpt = '';
        $this->author = '';
        $this->is_published = false;
        $this->featured_image_id = null;
    }

    public function render()
    {
        $posts = Post::when($this->search, fn($q) => $q->where('title', 'like', "%{$this->search}%"))
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $mediaItems = Media::latest()->take(50)->get();

        return view('livewire.admin.post-manager', [
            'posts' => $posts,
            'mediaItems' => $mediaItems,
        ])->layout('layouts.app', ['title' => 'Posts']);
    }
}
