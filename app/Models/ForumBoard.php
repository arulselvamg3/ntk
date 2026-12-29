<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class ForumBoard extends Model
{
    use HasTranslations;

    protected $fillable = ['name', 'name_ta', 'slug', 'description', 'description_ta', 'icon', 'wants_link', 'is_locked', 'is_official', 'sort_order'];

    protected $casts = ['wants_link' => 'boolean', 'is_locked' => 'boolean', 'is_official' => 'boolean'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function threads()
    {
        return $this->hasMany(ForumThread::class, 'board_id');
    }

    /** May this cadre start a thread here? Locked boards are for moderators; official boards only for the IT Wing (CMS). */
    public function openTo(Cadre $cadre): bool
    {
        return ! $this->is_official && (! $this->is_locked || $cadre->isModerator());
    }
}
