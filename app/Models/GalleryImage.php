<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryImage extends Model
{
    protected $fillable = ['category_id', 'album_id', 'scheme_id', 'title', 'caption', 'image', 'sort_order'];

    public function album()
    {
        return $this->belongsTo(Album::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function scheme()
    {
        return $this->belongsTo(Scheme::class);
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/'.$this->image);
    }
}
