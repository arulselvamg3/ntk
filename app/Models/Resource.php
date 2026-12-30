<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Support\Portal;
use App\Support\YouTube;
use Illuminate\Database\Eloquent\Model;

/** A verified file or link the IT Wing hands out to cadres (video, image, document, audio). */
class Resource extends Model
{
    use HasTranslations;

    protected $fillable = ['kind', 'clip_date', 'title', 'title_ta', 'slug', 'category_id', 'description', 'description_ta', 'usage_notes',
        'usage_notes_ta', 'sources', 'file_path', 'file_name', 'file_size', 'external_url', 'download_url', 'thumbnail', 'min_level',
        'is_published', 'created_by'];

    protected $casts = ['is_published' => 'boolean', 'clip_date' => 'date'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function downloads()
    {
        return $this->hasMany(ResourceDownload::class);
    }

    public function actions()
    {
        return $this->hasMany(ResourceAction::class);
    }

    /** Cadres' reels and posts made from this item. */
    public function posts()
    {
        return $this->hasMany(ForumThread::class);
    }

    /** Adds cadres_count (cadres who did anything with it) and posts_count (reels/posts made from it). */
    public function scopeWithStats($q)
    {
        return $q->withCount([
            'actions as cadres_count' => fn ($a) => $a->select(\Illuminate\Support\Facades\DB::raw('count(distinct cadre_id)')),
            'posts as posts_count' => fn ($p) => $p->where('is_hidden', false)->whereNotNull('cadre_id'),
        ]);
    }

    /** The day it belongs to in the calendar. */
    public function getDayAttribute(): \Illuminate\Support\Carbon
    {
        return ($this->clip_date ?? $this->created_at)->copy()->startOfDay();
    }

    public function scopePublished($q)
    {
        return $q->where('is_published', true);
    }

    /** Resources this cadre's level may see. */
    public function scopeFor($q, Cadre $cadre)
    {
        $levels = array_filter(array_keys(Portal::LEVELS), fn ($l) => Portal::levelRank($l) <= Portal::levelRank($cadre->level));

        return $q->published()->whereIn('min_level', $levels);
    }

    public function visibleTo(Cadre $cadre): bool
    {
        return $this->is_published && $cadre->atLeast($this->min_level);
    }

    public function getKindLabelAttribute(): string
    {
        return Portal::KINDS[$this->kind][0] ?? ucfirst($this->kind);
    }

    public function getKindIconAttribute(): string
    {
        return Portal::KINDS[$this->kind][1] ?? 'folder';
    }

    public function getThumbUrlAttribute(): ?string
    {
        if ($this->thumbnail) {
            return asset('storage/'.$this->thumbnail);
        }

        return $this->external_url ? YouTube::thumb($this->external_url) : null;
    }

    public function getYoutubeEmbedAttribute(): ?string
    {
        return $this->external_url ? YouTube::embed($this->external_url) : null;
    }

    public function getSourceListAttribute(): array
    {
        return Portal::sources($this->sources);
    }

    public function getSizeLabelAttribute(): string
    {
        return Portal::fileSize($this->file_size);
    }
}
