<?php

namespace App\Repositories;

use App\Models\Category;
use App\Models\Opportunity;
use App\Models\Source;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class EloquentOpportunityRepository implements OpportunityRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return Opportunity::query()
            ->with(['categoryModel', 'sourceModel'])
            ->filter($filters)
            ->latest('start_date')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $data): Opportunity
    {
        return Opportunity::create($this->normalize($data));
    }

    public function update(Opportunity $opportunity, array $data): Opportunity
    {
        $opportunity->update($this->normalize($data, $opportunity));

        return $opportunity->refresh();
    }

    public function delete(Opportunity $opportunity): bool
    {
        return (bool) $opportunity->delete();
    }

    public function upsertScraped(array $data): Opportunity
    {
        $normalized = $this->normalize($data);

        return Opportunity::updateOrCreate(
            ['dedupe_hash' => $normalized['dedupe_hash']],
            $normalized
        );
    }

    private function normalize(array $data, ?Opportunity $opportunity = null): array
    {
        $categoryName = Arr::get($data, 'category');
        $sourceName = Arr::get($data, 'source');

        if ($categoryName && empty($data['category_id'])) {
            $category = Category::firstOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName]
            );
            $data['category_id'] = $category->id;
        }

        if ($sourceName && empty($data['source_id'])) {
            $source = Source::firstOrCreate(
                ['name' => $sourceName],
                ['url' => Arr::get($data, 'source_url', '#'), 'status' => 'active', 'scraping_frequency' => 'daily']
            );
            $data['source_id'] = $source->id;
        }

        $data['dedupe_hash'] = $data['dedupe_hash']
            ?? $opportunity?->dedupe_hash
            ?? hash('sha256', strtolower(trim(($data['source_url'] ?? '').'|'.($data['title'] ?? ''))));

        return $data;
    }
}
