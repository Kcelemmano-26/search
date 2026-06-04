<?php

namespace App\Services;

use App\Models\Alert;
use App\Models\Opportunity;
use Illuminate\Support\Collection;

class AlertService
{
    public function matchingAlerts(Opportunity $opportunity): Collection
    {
        return Alert::query()
            ->where('active', true)
            ->when($opportunity->country, fn ($query) => $query->where(fn ($query) => $query->whereNull('country')->orWhere('country', $opportunity->country)))
            ->when($opportunity->city, fn ($query) => $query->where(fn ($query) => $query->whereNull('city')->orWhere('city', $opportunity->city)))
            ->where(fn ($query) => $query->whereNull('category_id')->orWhere('category_id', $opportunity->category_id))
            ->where(fn ($query) => $query->whereNull('online_event')->orWhere('online_event', $opportunity->online_event))
            ->get()
            ->filter(fn (Alert $alert) => blank($alert->keyword) || str_contains(strtolower($opportunity->title.' '.$opportunity->description), strtolower($alert->keyword)));
    }
}
