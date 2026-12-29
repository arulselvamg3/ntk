<?php

namespace App\Models;

use App\Support\Portal;
use App\Support\YouTube;
use Illuminate\Database\Eloquent\Model;

class ForumThread extends Model
{
    protected $fillable = ['board_id', 'cadre_id', 'user_id', 'resource_id', 'title', 'body', 'link_url', 'image', 'is_pinned', 'is_locked',
        'is_hidden', 'reply_count', 'last_activity_at'];

    protected $casts = ['is_pinned' => 'boolean', 'is_locked' => 'boolean', 'is_hidden' => 'boolean', 'last_activity_at' => 'datetime'];

    public function board()
    {
        return $this->belongsTo(ForumBoard::class, 'board_id');
    }

    public function cadre()
    {
        return $this->belongsTo(Cadre::class);
    }

    /** CMS author of an official update (cadre_id is empty then). */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isOfficial(): bool
    {
        return (bool) ($this->user_id || $this->board?->is_official);
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/'.$this->image) : null;
    }

    /** Threads in community boards (not the official updates). */
    public function scopeCommunity($q)
    {
        return $q->whereHas('board', fn ($b) => $b->where('is_official', false));
    }

    public function scopeOfficial($q)
    {
        return $q->whereHas('board', fn ($b) => $b->where('is_official', true));
    }

    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }

    public function replies()
    {
        return $this->hasMany(ForumReply::class, 'thread_id');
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
        $visible = $this->replies()->where('is_hidden', false)->whereNull('removed_at');
        $this->reply_count = (clone $visible)->count();
        $this->last_activity_at = $visible->max('created_at') ?? $this->created_at;
        $this->save();
    }
}
