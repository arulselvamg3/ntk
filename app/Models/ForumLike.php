<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForumLike extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['cadre_id', 'likeable_type', 'likeable_id'];

    public function likeable()
    {
        return $this->morphTo();
    }
}
