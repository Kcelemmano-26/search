<?php

namespace App\Repositories;

use App\Models\Source;
use Illuminate\Support\Collection;

class EloquentSourceRepository implements SourceRepositoryInterface
{
    public function active(): Collection
    {
        return Source::query()->where('status', 'active')->orderBy('name')->get();
    }
}
