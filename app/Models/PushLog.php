<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PushLog extends Model
{
    protected $fillable = ['type', 'title', 'body', 'url', 'audience', 'sent', 'failed', 'sent_by'];
}
