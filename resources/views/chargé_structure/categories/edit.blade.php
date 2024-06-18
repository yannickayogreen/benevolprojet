@extends('chargé_structure.layout.master')

@section('content')
<main id="main" class="main">
    <h1 class="mb-4">Modifier la Catégorie</h1>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>
        </div>
    @endif
    <form action="{{ route('categories.update', ['category'=>$categorie->id]) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="nom">Nom</label>
            <input type="text" class="form-control" id="nom" name="nom" value="{{ old('nom', $categorie->nom) }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </form></main>
@endsection
