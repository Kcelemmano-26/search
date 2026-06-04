@extends('layouts.app', ['title' => 'Recherche'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Recherche avancée</h1>
    <a class="btn btn-outline-primary" href="{{ route('alerts.create') }}">Créer une alerte</a>
</div>

<form class="row g-3 bg-white border rounded p-3 mb-4" method="get">
    <div class="col-md-4">
        <label class="form-label">Mot-clé</label>
        <input class="form-control" name="keyword" value="{{ $filters['keyword'] ?? '' }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Catégorie</label>
        <select class="form-select" name="category">
            <option value="">Toutes</option>
            @foreach ($categories as $category)
                <option value="{{ $category->name }}" @selected(($filters['category'] ?? '') === $category->name)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label">Pays</label>
        <input class="form-control" name="country" value="{{ $filters['country'] ?? '' }}">
    </div>
    <div class="col-md-2">
        <label class="form-label">Ville</label>
        <input class="form-control" name="city" value="{{ $filters['city'] ?? '' }}">
    </div>
    <div class="col-md-2">
        <label class="form-label">Date</label>
        <input class="form-control" type="date" name="date" value="{{ $filters['date'] ?? '' }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Type</label>
        <select class="form-select" name="online_event">
            <option value="">Tous</option>
            <option value="1" @selected(($filters['online_event'] ?? '') === '1')>En ligne</option>
            <option value="0" @selected(($filters['online_event'] ?? '') === '0')>Présentiel</option>
        </select>
    </div>
    <div class="col-md-2 d-flex align-items-end">
        <button class="btn btn-primary w-100">Rechercher</button>
    </div>
</form>

<div class="row g-3">
    @forelse ($opportunities as $opportunity)
        <div class="col-md-6 col-lg-4">
            <article class="card h-100">
                @if ($opportunity->image_url)
                    <img class="card-img-top object-fit-cover" style="height: 150px" src="{{ $opportunity->image_url }}" alt="">
                @endif
                <div class="card-body">
                    <span class="badge text-bg-secondary mb-2">{{ $opportunity->category ?? 'Opportunité' }}</span>
                    <h2 class="h5">{{ $opportunity->title }}</h2>
                    <p class="text-muted small mb-2">{{ $opportunity->city }} {{ $opportunity->country }}</p>
                    <p class="small">{{ str($opportunity->description)->limit(140) }}</p>
                    <a class="btn btn-sm btn-outline-primary" href="{{ $opportunity->source_url }}" target="_blank" rel="noopener">Voir la source</a>
                </div>
            </article>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">Aucune opportunité trouvée.</div>
        </div>
    @endforelse
</div>

<div class="mt-4">{{ $opportunities->links() }}</div>
@endsection
