@extends('layouts.app', ['title' => 'Alertes'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Alertes</h1>
    <a class="btn btn-primary" href="{{ route('alerts.create') }}">Nouvelle alerte</a>
</div>

<div class="bg-white border rounded">
    @foreach ($alerts as $alert)
        <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
            <div>
                <strong>{{ $alert->email }}</strong>
                <div class="text-muted small">{{ $alert->keyword }} {{ $alert->country }} {{ $alert->city }}</div>
            </div>
            <form method="post" action="{{ route('alerts.destroy', $alert) }}">
                @csrf
                @method('delete')
                <button class="btn btn-sm btn-outline-danger">Supprimer</button>
            </form>
        </div>
    @endforeach
</div>

<div class="mt-4">{{ $alerts->links() }}</div>
@endsection
