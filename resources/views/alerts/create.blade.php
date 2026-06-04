@extends('layouts.app', ['title' => 'Créer une alerte'])

@section('content')
<h1 class="h3 mb-4">Créer une alerte</h1>

<form class="bg-white border rounded p-3" method="post" action="{{ route('alerts.store') }}">
    @csrf
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input class="form-control" type="email" name="email" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Mot-clé</label>
            <input class="form-control" name="keyword">
        </div>
        <div class="col-md-4">
            <label class="form-label">Catégorie</label>
            <select class="form-select" name="category_id">
                <option value="">Toutes</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Pays</label>
            <input class="form-control" name="country">
        </div>
        <div class="col-md-4">
            <label class="form-label">Ville</label>
            <input class="form-control" name="city">
        </div>
        <div class="col-md-4">
            <label class="form-label">Type</label>
            <select class="form-select" name="online_event">
                <option value="">Tous</option>
                <option value="1">En ligne</option>
                <option value="0">Présentiel</option>
            </select>
        </div>
        <div class="col-12">
            <button class="btn btn-primary">Enregistrer</button>
        </div>
    </div>
</form>
@endsection
