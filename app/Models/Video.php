<?php

namespace App\Models;

use App\Support\YouTube;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasTranslations;

    public const TYPES = ['explanation' => 'Scheme Explanation', 'speech' => 'Speech'];

    protected $fillable = ['category_id', 'description_ta', 'solutions_ta', 'scheme_id', 'type', 'title', 'title_ta', 'slug', 'speaker', 'event', 'recorded_on',
        'youtube_url', 'thumbnail', 'description', 'solutions', 'is_featured', 'is_published'];

    protected $casts = ['recorded_on' => 'date', 'is_featured' => 'boolean', 'is_published' => 'boolean'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scheme()
    {
        return $this->belongsTo(Scheme::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function scopePublished($q)
    {
        return $q->where('is_published', true);
    }

    public function getEmbedUrlAttribute(): ?string
    {
        return YouTube::embed($this->youtube_url);
    }

    public function getThumbUrlAttribute(): ?string
    {
        return $this->thumbnail ? asset('storage/'.$this->thumbnail) : YouTube::thumb($this->youtube_url);
    }

    public function getSolutionListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $this->solutions))));
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? ucfirst($this->type);
    }

    public function getYoutubeIdAttribute(): ?string
    {
        return YouTube::id($this->youtube_url);
    }

    public function getTypeLabelTrAttribute(): string
    {
        return $this->type === 'speech' ? __('Speech') : __('Scheme explained');
    }
}
