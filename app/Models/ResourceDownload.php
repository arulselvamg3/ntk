<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResourceDownload extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['resource_id', 'cadre_id'];

    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }

    public function cadre()
    {
        return $this->belongsTo(Cadre::class);
    }
}
