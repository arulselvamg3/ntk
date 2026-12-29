<?php

namespace App\Models;

use App\Support\Portal;
use Illuminate\Database\Eloquent\Model;

class Suggestion extends Model
{
    protected $fillable = ['cadre_id', 'topic', 'subject', 'message', 'status', 'reply', 'replied_by', 'replied_at'];

    protected $casts = ['replied_at' => 'datetime'];

    public function cadre()
    {
        return $this->belongsTo(Cadre::class);
    }

    public function replier()
    {
        return $this->belongsTo(User::class, 'replied_by');
    }

    public function getTopicLabelAttribute(): string
    {
        return Portal::SUGGESTION_TOPICS[$this->topic] ?? ucfirst($this->topic);
    }

    public function getStatusLabelAttribute(): string
    {
        return Portal::SUGGESTION_STATUSES[$this->status] ?? ucfirst($this->status);
    }
}
