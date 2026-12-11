<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'logo',
    'url',
    'category',
    'title',
    'stats',
    'body',
    'quote',
    'author',
    'role',
    'approach',
    'impact',
    'sort_order',
    'is_published',
])]
class Testimonial extends Model
{
    protected function casts(): array
    {
        return [
            'stats' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order')->orderBy('id');
    }

    public function logoUrl(): ?string
    {
        if (! $this->logo) {
            return null;
        }

        return '/'.ltrim($this->logo, '/');
    }

    /**
     * @return array<string, mixed>
     */
    public function toCard(): array
    {
        $paragraphs = preg_split("/\r\n\r\n|\n\n/", trim((string) $this->quote)) ?: [];
        $paragraphs = array_values(array_filter(array_map('trim', $paragraphs)));

        return [
            'name' => $this->name,
            'logo' => $this->logoUrl(),
            'url' => $this->url,
            'category' => $this->category,
            'headline' => $this->title,
            'stats' => array_values($this->stats ?? []),
            'body' => $this->body,
            'quote' => count($paragraphs) > 1 ? $paragraphs : ($paragraphs[0] ?? null),
            'author' => $this->author,
            'role' => $this->role,
            'approach' => $this->approach,
            'impact' => $this->impact,
        ];
    }
}
