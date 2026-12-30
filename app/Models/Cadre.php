<?php

namespace App\Models;

use App\Support\Portal;
use Illuminate\Foundation\Auth\User as Authenticatable;

/** A registered party cadre who signs in to the IT Wing portal (guard "cadre"). */
class Cadre extends Authenticatable
{
    protected $fillable = ['name', 'phone', 'email', 'district', 'country', 'constituency', 'member_id', 'about', 'socials',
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

    /** "Forgot password": sent through the site's own mailer (Admin > Email), not Laravel notifications. */
    public function sendPasswordResetNotification($token): void
    {
        \App\Support\Notify::passwordReset($this, route('portal.password.reset', ['token' => $token, 'email' => $this->email]));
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

    /** Adds posts_count = discussions started + comments written, and orders by it (most active first). */
    public function scopeWithPostCount($q)
    {
        $posts = '(select count(*) from forum_threads where forum_threads.cadre_id = cadres.id and forum_threads.is_hidden = 0)'
            .' + (select count(*) from forum_replies where forum_replies.cadre_id = cadres.id and forum_replies.is_hidden = 0 and forum_replies.removed_at is null)';

        return $q->select('cadres.*')->selectRaw("$posts as posts_count")->orderByDesc('posts_count')->orderBy('name');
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

    /** Where they are: the district, or the country for cadres living abroad. */
    public function getPlaceAttribute(): ?string
    {
        return $this->country ? __($this->country) : ($this->district ? __($this->district) : null);
    }

    public function isAbroad(): bool
    {
        return (bool) $this->country;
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
