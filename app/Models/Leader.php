<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Leader extends Model
{
    use HasTranslations;

    protected $fillable = ['designation_ta', 'bio_ta', 'quote', 'name', 'name_ta', 'designation', 'region', 'photo', 'bio',
        'phone', 'email', 'sort_order', 'is_published'];

    protected $casts = ['is_published' => 'boolean'];

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? asset('storage/'.$this->photo) : null;
    }

    public function getInitialsAttribute(): string
    {
        $name = (string) $this->tr('name');

        return function_exists('grapheme_substr') ? (string) grapheme_substr($name, 0, 1) : mb_substr($name, 0, 1);
    }
}
