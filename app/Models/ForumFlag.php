<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A cadre's report of a thread or reply that breaks the rules; handled by moderators. */
class ForumFlag extends Model
{
    protected $fillable = ['cadre_id', 'flaggable_type', 'flaggable_id', 'reason', 'resolved_at', 'resolved_by'];

    protected $casts = ['resolved_at' => 'datetime'];

    public function flaggable()
    {
        return $this->morphTo();
    }

    public function cadre()
    {
        return $this->belongsTo(Cadre::class);
    }

    public function scopeOpen($q)
    {
        return $q->whereNull('resolved_at');
    }

    /** The thread this flag belongs to (the thread itself, or the reply's thread). */
    public function getThreadAttribute(): ?ForumThread
    {
        $f = $this->flaggable;

        return $f instanceof ForumReply ? $f->thread : $f;
    }
}
