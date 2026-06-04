<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Source extends Model
{
    protected $fillable = ['name', 'url', 'status', 'scraping_frequency', 'last_scraped_at'];

    protected function casts(): array
    {
        return ['last_scraped_at' => 'datetime'];
    }

    public function opportunities(): HasMany
    {
        return $this->hasMany(Opportunity::class);
    }

    public function scraperRuns(): HasMany
    {
        return $this->hasMany(ScraperRun::class);
    }
}
