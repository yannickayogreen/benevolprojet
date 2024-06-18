@extends('chargé_structure.layout.master')
@section('content')
<main id="main" class="main">
    <h1 class="mb-4">Créer une Catégorie de Mission</h1>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('categorie_missions.store') }}" method="POST">
        @csrf
        <div class="form-group mb-3">
            <label for="nom">Nom</label>
            <input type="text" class="form-control" id="nom" name="nom" value="{{ old('nom') }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Créer</button>
    </form>
</div></main>
@endsection
