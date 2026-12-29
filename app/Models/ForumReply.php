<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForumReply extends Model
{
    protected $fillable = ['thread_id', 'cadre_id', 'body', 'is_hidden', 'like_count'];

    protected $casts = ['is_hidden' => 'boolean'];

    public function thread()
    {
        return $this->belongsTo(ForumThread::class, 'thread_id');
    }

    public function cadre()
    {
        return $this->belongsTo(Cadre::class);
    }

    public function likes()
    {
        return $this->morphMany(ForumLike::class, 'likeable');
    }

    public function flags()
    {
        return $this->morphMany(ForumFlag::class, 'flaggable');
    }
}
