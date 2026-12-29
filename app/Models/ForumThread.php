<?php

namespace App\Models;

use App\Support\Portal;
use App\Support\YouTube;
use Illuminate\Database\Eloquent\Model;

class ForumThread extends Model
{
    protected $fillable = ['board_id', 'cadre_id', 'resource_id', 'title', 'body', 'link_url', 'is_pinned', 'is_locked',
        'is_hidden', 'reply_count', 'like_count', 'last_activity_at'];

    protected $casts = ['is_pinned' => 'boolean', 'is_locked' => 'boolean', 'is_hidden' => 'boolean', 'last_activity_at' => 'datetime'];

    public function board()
    {
        return $this->belongsTo(ForumBoard::class, 'board_id');
    }

    public function cadre()
    {
        return $this->belongsTo(Cadre::class);
    }

    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }

    public function replies()
    {
        return $this->hasMany(ForumReply::class, 'thread_id');
    }

    public function likes()
    {
        return $this->morphMany(ForumLike::class, 'likeable');
    }

    public function flags()
    {
        return $this->morphMany(ForumFlag::class, 'flaggable');
    }

    public function scopeVisible($q)
    {
        return $q->where('is_hidden', false);
    }

    /** Pinned first, then the most recently active. */
    public function scopeOrdered($q)
    {
        return $q->orderByDesc('is_pinned')->orderByDesc('last_activity_at');
    }

    public function getPlatformAttribute(): ?array
    {
        return Portal::platform($this->link_url);
    }

    public function getLinkThumbAttribute(): ?string
    {
        return $this->link_url ? YouTube::thumb($this->link_url) : null;
    }

    /** Refresh the cached reply count and activity time after a reply is added, hidden or removed. */
    public function touchActivity(): void
    {
        $this->reply_count = $this->replies()->where('is_hidden', false)->count();
        $this->last_activity_at = $this->replies()->where('is_hidden', false)->max('created_at') ?? $this->created_at;
        $this->save();
    }
}
