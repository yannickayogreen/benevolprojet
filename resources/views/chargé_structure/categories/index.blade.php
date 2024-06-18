@extends('chargé_structure.layout.master')
@section('content')

<main id="main" class="main">

    <h1 class="mb-4">Catégories</h1>
    <a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">Créer une Catégorie</a>
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <table class="table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $categorie)
                <tr>
                    <td>{{ $categorie->nom }}</td>
                    <td>
                        <a href="{{ route('categories.show', ['category'=>$categorie->id]) }}" class="btn btn-info btn-sm">Voir</a>
                        <a href="{{ route('categories.edit', ['category'=>$categorie->id]) }}" class="btn btn-warning btn-sm">Modifier</a>
                        <form action="{{ route('categories.destroy', ['category'=>$categorie->id]) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
  </main>
@endsection
