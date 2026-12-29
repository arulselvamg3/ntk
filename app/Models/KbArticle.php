<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Support\Portal;
use Illuminate\Database\Eloquent\Model;

/** Knowledge base: ideology, governance models, problem & solution notes and fact checks — with references. */
class KbArticle extends Model
{
    use HasTranslations;

    protected $fillable = ['type', 'title', 'title_ta', 'slug', 'category_id', 'summary', 'summary_ta', 'body', 'body_ta',
        'key_facts', 'key_facts_ta', 'sources', 'claim', 'claim_ta', 'verdict', 'reviewed_on', 'is_public', 'is_published'];

    protected $casts = ['reviewed_on' => 'date', 'is_public' => 'boolean', 'is_published' => 'boolean'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function scopePublished($q)
    {
        return $q->where('is_published', true);
    }

    public function getTypeLabelAttribute(): string
    {
        return Portal::KB_TYPES[$this->type][0] ?? ucfirst($this->type);
    }

    public function getTypeIconAttribute(): string
    {
        return Portal::KB_TYPES[$this->type][1] ?? 'read';
    }

    public function getVerdictLabelAttribute(): ?string
    {
        return $this->verdict ? (Portal::VERDICTS[$this->verdict][0] ?? ucfirst($this->verdict)) : null;
    }

    public function getVerdictColorAttribute(): string
    {
        return Portal::VERDICTS[$this->verdict][1] ?? '#6b7280';
    }

    public function getSourceListAttribute(): array
    {
        return Portal::sources($this->sources);
    }
}
