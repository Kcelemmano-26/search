<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Opportunity extends Model
{
    protected $fillable = [
        'category_id',
        'source_id',
        'title',
        'description',
        'category',
        'source',
        'source_url',
        'city',
        'country',
        'online_event',
        'start_date',
        'end_date',
        'organizer',
        'image_url',
        'application_deadline',
        'tags',
        'status',
        'dedupe_hash',
    ];

    protected function casts(): array
    {
        return [
            'online_event' => 'boolean',
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'application_deadline' => 'datetime',
            'tags' => 'array',
        ];
    }

    public function categoryModel(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function sourceModel(): BelongsTo
    {
        return $this->belongsTo(Source::class, 'source_id');
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['keyword'] ?? null, fn (Builder $query, string $keyword) => $query
                ->where(fn (Builder $query) => $query
                    ->where('title', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%")))
            ->when($filters['category'] ?? null, fn (Builder $query, string $category) => $query
                ->where(fn (Builder $query) => $query->where('category', $category)->orWhere('category_id', $category)))
            ->when($filters['country'] ?? null, fn (Builder $query, string $country) => $query->where('country', $country))
            ->when($filters['city'] ?? null, fn (Builder $query, string $city) => $query->where('city', $city))
            ->when($filters['date'] ?? null, fn (Builder $query, string $date) => $query->whereDate('start_date', $date))
            ->when(isset($filters['online_event']), fn (Builder $query) => $query->where('online_event', filter_var($filters['online_event'], FILTER_VALIDATE_BOOL)));
    }
}
