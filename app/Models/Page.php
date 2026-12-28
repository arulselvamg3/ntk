<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasTranslations;

    protected $fillable = ['title_ta', 'content_ta', 'title', 'slug', 'banner', 'content', 'meta_description',
        'show_in_menu', 'menu_order', 'is_published'];

    protected $casts = ['show_in_menu' => 'boolean', 'is_published' => 'boolean'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
