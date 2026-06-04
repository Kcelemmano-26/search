<?php

namespace App\Repositories;

use App\Models\Opportunity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface OpportunityRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function create(array $data): Opportunity;

    public function update(Opportunity $opportunity, array $data): Opportunity;

    public function delete(Opportunity $opportunity): bool;

    public function upsertScraped(array $data): Opportunity;
}
