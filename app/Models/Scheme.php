<?php

namespace App\Models;

use App\Support\YouTube;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Scheme extends Model
{
    use HasTranslations;

    protected $fillable = ['summary_ta', 'body_ta', 'benefits_ta', 'who_benefits', 'document', 'audio', 'category_id', 'title', 'title_ta', 'slug', 'summary', 'body', 'benefits',
        'image', 'video_url', 'is_featured', 'is_published', 'sort_order'];

    protected $casts = ['is_featured' => 'boolean', 'is_published' => 'boolean'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function videos()
    {
        return $this->hasMany(Video::class);
    }

    public function images()
    {
        return $this->hasMany(GalleryImage::class)->orderBy('sort_order');
    }

    public function scopePublished($q)
    {
        return $q->where('is_published', true);
    }

    public function getBenefitListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $this->benefits))));
    }

    public function getEmbedUrlAttribute(): ?string
    {
        return YouTube::embed($this->video_url);
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/'.$this->image) : YouTube::thumb($this->video_url);
    }

    public function getAudiencesAttribute(): array
    {
        return \App\Support\Audience::parse($this->who_benefits);
    }

    public function getDocumentUrlAttribute(): ?string
    {
        return $this->document ? asset('storage/'.$this->document) : null;
    }

    public function getAudioUrlAttribute(): ?string
    {
        return $this->audio ? asset('storage/'.$this->audio) : null;
    }
}
