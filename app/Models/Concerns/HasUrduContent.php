<?php

namespace App\Models\Concerns;

/**
 * Bilingual text: each translatable field has an English column and an *_ur column.
 * Views read display_name / display_description, which pick Urdu only when the site is
 * in Urdu and an Urdu value exists. Otherwise the English value is used.
 */
trait HasUrduContent
{
    protected function localized(string $field): ?string
    {
        $urdu = $this->getAttribute($field.'_ur');

        return app()->getLocale() === 'ur' && filled($urdu)
            ? $urdu
            : $this->getAttribute($field);
    }

    public function getDisplayNameAttribute(): ?string
    {
        return $this->localized('name');
    }

    public function getDisplayDescriptionAttribute(): ?string
    {
        return $this->localized('description');
    }
}
