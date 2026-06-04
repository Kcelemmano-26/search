@extends('layouts.app', ['title' => 'Administration'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Tableau de bord</h1>
    <form method="post" action="{{ route('admin.duplicates.remove') }}">
        @csrf
        <button class="btn btn-outline-danger">Supprimer les doublons</button>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="bg-white border rounded p-3"><div class="text-muted">Total</div><div class="h3">{{ $stats['total_opportunities'] }}</div></div></div>
    <div class="col-md-3"><div class="bg-white border rounded p-3"><div class="text-muted">Ajoutées aujourd'hui</div><div class="h3">{{ $stats['opportunities_today'] }}</div></div></div>
    <div class="col-md-3"><div class="bg-white border rounded p-3"><div class="text-muted">Sources actives</div><div class="h3">{{ $stats['active_sources'] }}</div></div></div>
    <div class="col-md-3"><div class="bg-white border rounded p-3"><div class="text-muted">Réussite scrapers</div><div class="h3">{{ $stats['scraper_success_rate'] }}%</div></div></div>
</div>

<section class="bg-white border rounded p-3 mb-4">
    <h2 class="h5">Lancer un scraping</h2>
    <form class="row g-2" method="post" action="{{ route('admin.scrapers.run') }}">
        @csrf
        <div class="col-md-8">
            <select class="form-select" name="source">
                <option value="">Toutes les sources actives</option>
                @foreach ($sources as $source)
                    <option value="{{ $source->name }}">{{ $source->name }} ({{ $source->status }})</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <button class="btn btn-primary w-100">Lancer</button>
        </div>
    </form>
</section>

<div class="row g-3">
    <div class="col-md-6">
        <section class="bg-white border rounded p-3">
            <h2 class="h5">Par catégorie</h2>
            @foreach ($stats['by_category'] as $row)
                <div class="d-flex justify-content-between border-bottom py-2"><span>{{ $row->category ?? 'Non classée' }}</span><strong>{{ $row->total }}</strong></div>
            @endforeach
        </section>
    </div>
    <div class="col-md-6">
        <section class="bg-white border rounded p-3">
            <h2 class="h5">Par pays</h2>
            @foreach ($stats['by_country'] as $row)
                <div class="d-flex justify-content-between border-bottom py-2"><span>{{ $row->country }}</span><strong>{{ $row->total }}</strong></div>
            @endforeach
        </section>
    </div>
</div>

<section class="bg-white border rounded p-3 mt-4">
    <h2 class="h5">Logs récents</h2>
    <div class="table-responsive">
        <table class="table table-sm align-middle">
            <thead><tr><th>Source</th><th>Statut</th><th>Trouvées</th><th>Importées</th><th>Erreur</th><th>Fin</th></tr></thead>
            <tbody>
            @foreach ($stats['recent_runs'] as $run)
                <tr>
                    <td>{{ $run->source ?? 'Toutes' }}</td>
                    <td>{{ $run->status }}</td>
                    <td>{{ $run->items_found }}</td>
                    <td>{{ $run->items_imported }}</td>
                    <td class="text-danger small">{{ str($run->error_message)->limit(80) }}</td>
                    <td>{{ $run->finished_at }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
