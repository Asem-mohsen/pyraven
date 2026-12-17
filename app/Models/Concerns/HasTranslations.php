<?php

namespace App\Models\Concerns;

/**
 * Columns listed in $translatable hold {"en": "...", "ar": "..."}.
 * $model->t('name') returns the current locale's text, falling back to English.
 */
trait HasTranslations
{
    public function initializeHasTranslations(): void
    {
        foreach ($this->translatable as $column) {
            $this->casts[$column] ??= 'array';
        }
    }

    public function t(string $column, ?string $locale = null): string
    {
        return tr($this->getAttribute($column), $locale);
    }
}
