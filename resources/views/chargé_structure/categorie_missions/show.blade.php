@extends('chargé_structure.layout.master')

@section('content')
<main id="main" class="main">
<div class="container">
    <h1 class="mb-4">Détails de la Catégorie de Mission</h1>
    <div class="form-group mb-3">
        <h5>Nom</h5>
        <p class="form-control-plaintext border p-2">{{ $categorieMission->nom }}</p>
    </div>
    <a href="{{ route('categorie_missions.index') }}" class="btn btn-primary">Retour à la liste</a>
</div></main>
@endsection
