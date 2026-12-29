<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

/** A notice from the IT Wing shown at the top of the cadre portal. */
class Announcement extends Model
{
    use HasTranslations;

    protected $fillable = ['title', 'title_ta', 'body', 'body_ta', 'link_url', 'resource_id', 'is_pinned', 'is_published', 'created_by'];

    protected $casts = ['is_pinned' => 'boolean', 'is_published' => 'boolean'];

    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopePublished($q)
    {
        return $q->where('is_published', true);
    }
}
