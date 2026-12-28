<?php

namespace App\Models;

use App\Support\Access;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = ['name', 'description', 'permissions'];

    protected function casts(): array
    {
        return ['permissions' => 'array'];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function allows(string $permission): bool
    {
        return in_array($permission, $this->permissions ?? [], true);
    }

    /** Short human summary, e.g. "Schemes, Videos & speeches +3". */
    public function getSummaryAttribute(): string
    {
        $modules = collect($this->permissions ?? [])->map(fn ($p) => explode('.', $p)[0])->unique()
            ->map(fn ($m) => Access::moduleLabel($m))->values();

        if ($modules->isEmpty()) {
            return 'No access';
        }

        return $modules->take(3)->implode(', ').($modules->count() > 3 ? ' +'.($modules->count() - 3) : '');
    }
}
