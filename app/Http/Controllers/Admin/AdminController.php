<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

abstract class AdminController extends Controller
{
    /** Store an uploaded file (replacing the old one) and return its path, or the old path. */
    protected function upload(Request $request, string $field, string $dir, ?string $old = null): ?string
    {
        if ($request->boolean("remove_{$field}") && $old) {
            Storage::disk('public')->delete($old);
            $old = null;
        }
        if (! $request->hasFile($field)) {
            return $old;
        }
        if ($old) {
            Storage::disk('public')->delete($old);
        }

        return $request->file($field)->store($dir, 'public');
    }

    /** Build a slug that is unique in the model's table. */
    protected function uniqueSlug(string $modelClass, ?string $slug, string $fallback, ?int $ignoreId = null): string
    {
        $base = Str::slug($slug ?: $fallback) ?: Str::lower(Str::random(8));
        $candidate = $base;
        $i = 2;
        while ($modelClass::where('slug', $candidate)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $candidate = $base.'-'.$i++;
        }

        return $candidate;
    }

    protected function deleteFiles(Model $model, array $fields): void
    {
        foreach ($fields as $f) {
            if ($model->{$f}) {
                Storage::disk('public')->delete($model->{$f});
            }
        }
    }
}
