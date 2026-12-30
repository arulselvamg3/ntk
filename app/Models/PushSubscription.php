<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PushSubscription extends Model
{
    protected $fillable = ['owner_type', 'owner_id', 'endpoint', 'endpoint_hash', 'p256dh', 'auth', 'device', 'last_sent_at'];

    protected $casts = ['last_sent_at' => 'datetime'];

    public static function hashOf(string $endpoint): string
    {
        return hash('sha256', $endpoint);
    }
}
