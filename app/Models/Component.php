<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Component extends Model
{
    protected $fillable = [
        'title',
        'category',
        'summary',
        'content',
        'image_path',
        'specifications',
    ];

    protected function casts(): array
    {
        return [
            'specifications' => 'array',
        ];
    }

    public function localizedTitle(): string
    {
        return $this->arabicEntry()['title'] ?? $this->title;
    }

    public function localizedCategory(): string
    {
        return $this->arabicEntry()['category'] ?? $this->category;
    }

    public function localizedSummary(): string
    {
        $parts = explode('|', $this->summary, 2);
        $index = app()->isLocale('ar') && isset($parts[1]) ? 1 : 0;

        return trim($parts[$index]);
    }

    public function localizedContent(): string
    {
        $sections = preg_split(
            '/\R{2,}(?=العربية(?:\R|$))/u',
            trim($this->content),
            2
        );

        $english = preg_replace('/^ENGLISH\R*/u', '', $sections[0] ?? '');
        $arabic = isset($sections[1])
            ? preg_replace('/^العربية\R*/u', '', $sections[1])
            : '';

        return app()->isLocale('ar') && $arabic !== '' ? $arabic : $english;
    }

    public function localizedSpecifications(): array
    {
        $specifications = $this->specifications ?? [];

        if (! app()->isLocale('ar')) {
            return $specifications;
        }

        $translations = $this->arabicEntry()['specifications'] ?? [];
        $localized = [];

        foreach ($specifications as $label => $value) {
            $translation = $translations[$label] ?? [];

            $localized[$translation['label'] ?? $label] = $translation['value'] ?? $value;
        }

        return $localized;
    }

    private function arabicEntry(): array
    {
        if (! app()->isLocale('ar')) {
            return [];
        }

        $entries = trans('components.entries');

        return is_array($entries) ? ($entries[$this->title] ?? []) : [];
    }
}
