<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'user_name', 'action', 'module', 'subject', 'ip'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(string $action, ?string $module = null, ?string $subject = null, ?User $user = null): void
    {
        $user ??= auth()->user();

        static::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name,
            'action' => $action,
            'module' => $module,
            'subject' => $subject ? mb_substr($subject, 0, 250) : null,
            'ip' => request()->ip(),
        ]);
    }
}
