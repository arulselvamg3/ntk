<?php

namespace App\Models\Concerns;

/**
 * Content columns come in pairs: `title` (English) and `title_ta` (Tamil).
 * tr('title') returns the visitor's language, falling back to the other one.
 */
trait HasTranslations
{
    public function tr(string $field): ?string
    {
        $en = $this->getAttribute($field);
        $ta = $this->getAttribute($field.'_ta');

        return app()->getLocale() === 'ta' ? ($ta ?: $en) : ($en ?: $ta);
    }

    /** Multi-line text field as an array of non-empty lines, in the visitor's language. */
    public function trLines(string $field): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $this->tr($field)))));
    }
}
