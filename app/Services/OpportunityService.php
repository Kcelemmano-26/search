<?php

namespace App\Services;

use App\Models\Opportunity;
use App\Repositories\OpportunityRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class OpportunityService
{
    public function __construct(private readonly OpportunityRepositoryInterface $opportunities) {}

    public function search(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return $this->opportunities->paginate($filters, $perPage);
    }

    public function create(array $data): Opportunity
    {
        return $this->opportunities->create($data);
    }

    public function update(Opportunity $opportunity, array $data): Opportunity
    {
        return $this->opportunities->update($opportunity, $data);
    }

    public function delete(Opportunity $opportunity): bool
    {
        return $this->opportunities->delete($opportunity);
    }

    public function importScraped(array $items): int
    {
        $count = 0;

        foreach ($items as $item) {
            $this->opportunities->upsertScraped($item);
            $count++;
        }

        return $count;
    }
}
