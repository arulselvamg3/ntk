<?php

namespace App\Models;

use App\Support\Portal;
use Illuminate\Foundation\Auth\User as Authenticatable;

/** A registered party cadre who signs in to the IT Wing portal (guard "cadre"). */
class Cadre extends Authenticatable
{
    protected $fillable = ['name', 'phone', 'email', 'district', 'constituency', 'member_id', 'about', 'socials',
        'password', 'status', 'level', 'status_note', 'verified_at', 'verified_by', 'last_login_at'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'socials' => 'array',
            'verified_at' => 'datetime',
            'last_login_at' => 'datetime',
        ];
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function threads()
    {
        return $this->hasMany(ForumThread::class);
    }

    public function replies()
    {
        return $this->hasMany(ForumReply::class);
    }

    public function suggestions()
    {
        return $this->hasMany(Suggestion::class);
    }

    public function downloads()
    {
        return $this->hasMany(ResourceDownload::class);
    }

    public function isVerified(): bool
    {
        return $this->status === 'verified';
    }

    /** At least this portal level? e.g. atLeast('creator'). */
    public function atLeast(string $level): bool
    {
        return Portal::levelRank($this->level) >= Portal::levelRank($level);
    }

    public function isModerator(): bool
    {
        return $this->isVerified() && $this->atLeast('moderator');
    }

    public function getLevelLabelAttribute(): string
    {
        return Portal::LEVELS[$this->level] ?? ucfirst((string) $this->level);
    }

    public function getStatusLabelAttribute(): string
    {
        return Portal::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function getInitialAttribute(): string
    {
        return mb_strtoupper(mb_substr($this->name, 0, 1));
    }

    /** Profile links that are filled in: [platform => url]. */
    public function socialLinks(): array
    {
        return array_filter((array) $this->socials, fn ($u) => is_string($u) && preg_match('#^https?://#i', $u));
    }
}
