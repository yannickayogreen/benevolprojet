@extends('chargé_structure.layout.master')

@section('content')
<main id="main" class="main">
    <h1 class="mb-4">Détails de la Catégorie</h1>
    <div class="form-group">
        <h5>Nom</h5>
        <p class="form-control-plaintext border p-2">{{ $categorie->nom }}</p>
    </div>
    <a href="{{ route('categories.index') }}" class="btn btn-primary">Retour à la liste</a></main>
@endsection
