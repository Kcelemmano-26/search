<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScraperRun extends Model
{
    protected $fillable = ['source_id', 'source', 'status', 'items_found', 'items_imported', 'error_message', 'started_at', 'finished_at'];

    protected function casts(): array
    {
        return ['started_at' => 'datetime', 'finished_at' => 'datetime'];
    }

    public function sourceModel(): BelongsTo
    {
        return $this->belongsTo(Source::class, 'source_id');
    }
}
