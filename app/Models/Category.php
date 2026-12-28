<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasTranslations;

    protected $fillable = ['name', 'name_ta', 'slug', 'icon', 'sort_order'];

    /** A distinct, brand-friendly colour per topic (used for icons, road stops and page accents). */
    public const COLORS = ['#e3241b', '#e08e00', '#18a04f', '#0f8b8d', '#3f51b5', '#c2410c', '#9d174d', '#0369a1'];

    public function getColorAttribute(): string
    {
        return self::COLORS[max(0, (int) $this->sort_order - 1) % count(self::COLORS)];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function schemes()
    {
        return $this->hasMany(Scheme::class);
    }

    /** Videos filed under this topic directly, or through one of its schemes. */
    public function videosQuery()
    {
        $schemeIds = $this->schemes()->pluck('id');

        return Video::published()->where(fn ($q) => $q->where('category_id', $this->id)->orWhereIn('scheme_id', $schemeIds));
    }

    public function imagesQuery()
    {
        $schemeIds = $this->schemes()->pluck('id');

        return GalleryImage::where(fn ($q) => $q->where('category_id', $this->id)->orWhereIn('scheme_id', $schemeIds));
    }
}
