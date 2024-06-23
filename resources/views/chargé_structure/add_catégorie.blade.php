@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace OSCN chargé de structures et de missions")
@section('bigTitle', 'Gestion des catégories')
@section('title2','Liste des catégories')
@section('content')
<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card p-3">
                <div class="card-body">

                    <div class="container">

                        <form action="/Ajoute_catégorie" method="POST">
                            @csrf

                            <div class="form-group">
                                <label for="nom">Nom de la catégorie</label>
                                <input type="text" name="nom" class="form-control" id="nom" required>
                            </div>

                            <br>

                            <button type="submit" class="btn btn-success">Enregistrer</button>
                            <a href="/dashboard_administrateur" class="btn btn-secondary">Annuler</a>
                        </form>


                        <br>
                        <br>

                        <br>

                        <div class="pagetitle">
                            <h1>Liste des catégories</h1>

                        </div>


                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th>ID</th>

                                    <th>Nom</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($categories as $categorie)
                                    <tr>
                                        <td>{{ $categorie->id }}</td>
                                        <td>{{ $categorie->nom }}</td>
                                        <td>
                                            <a href="/Editer_catégorieview/{{ $categorie->id }}"
                                                class="btn btn-warning"><i class="bi bi-pencil"></i></a>
                                            <form action="/Supprimer_catégorie/{{ $categorie->id }}" method="POST"
                                                style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger"
                                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet acteur ?')"><i
                                                        class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach


                            </tbody>
                        </table>
                    </div>


                    <!-- End Table with stripped rows -->

                </div>
            </div>
        </div>
</section>
@endsection
