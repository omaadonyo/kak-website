<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $fillable = [
        'user_id', 'name', 'file_name', 'mime_type',
        'path', 'disk', 'size', 'alt_text',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getUrlAttribute()
    {
        return Storage::disk($this->disk)->url($this->path);
    }

    public function getThumbUrlAttribute()
    {
        $ext = pathinfo($this->path, PATHINFO_EXTENSION);
        $thumbPath = str_replace(".$ext", "_thumb.$ext", $this->path);
        return Storage::disk($this->disk)->exists($thumbPath)
            ? Storage::disk($this->disk)->url($thumbPath)
            : $this->url;
    }

    public function getFormattedSizeAttribute()
    {
        $bytes = $this->size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        }
        return number_format($bytes / 1024, 1) . ' KB';
    }
}
