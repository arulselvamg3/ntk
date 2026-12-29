<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForumReply extends Model
{
    protected $fillable = ['thread_id', 'parent_id', 'cadre_id', 'body', 'is_hidden', 'removed_at'];

    protected $casts = ['is_hidden' => 'boolean', 'removed_at' => 'datetime'];

    public function parent()
    {
        return $this->belongsTo(ForumReply::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(ForumReply::class, 'parent_id');
    }

    public function thread()
    {
        return $this->belongsTo(ForumThread::class, 'thread_id');
    }

    public function cadre()
    {
        return $this->belongsTo(Cadre::class);
    }

    public function flags()
    {
        return $this->morphMany(ForumFlag::class, 'flaggable');
    }
}
