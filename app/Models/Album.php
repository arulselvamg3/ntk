<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use HasTranslations;

    protected $fillable = ['title_ta', 'title', 'slug', 'description', 'event_date', 'is_published'];

    protected $casts = ['event_date' => 'date', 'is_published' => 'boolean'];

    public function images()
    {
        return $this->hasMany(GalleryImage::class)->orderBy('sort_order');
    }
}
