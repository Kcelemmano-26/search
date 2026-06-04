<?php

namespace App\Repositories;

use Illuminate\Support\Collection;

interface SourceRepositoryInterface
{
    public function active(): Collection;
}
