@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des bénévoles de Côte d'Ivoire")
@section('bigTitle', 'Gestion des acteurs')
@section('title2', 'Liste des benevoles (VIP)')
@section('content')
    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card p-3">
                    <div class="card-body">
                        <h5 class="card-title">Liste des benevoles</h5>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="/export_benevole" type="text" name="generer_nbre" class="btn btn-success btn-sm">Télécharger la liste de bénévoles</a>


            </div>

        <br/>

                        <div class="table-responsive">
                        <!-- Table h stripped rows -->
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nom/Prénoms</th>
                                    <th>Région</th>
                                    <th>Ville</th>
                                    <th>Role</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($benevoles as $acteur)
                                    <tr>
                                        <td>{{ $acteur->id }}</td>
                                        <td>{{ $acteur->nom }} {{$acteur->prenoms}}</td>
                                        <td>{{ $acteur->region }}</td>
                                        <td>{{ $acteur->ville }}</td>
                                        <td>{{ $acteur->role->nom }}</td> <!-- Assurez-vous que la relation est définie -->
                                        <td>
                                            <a class="btn btn-primary btn-sm"
                                            href="/viewdetailbenevole/{{ $acteur->id}}"><i
                                                class="bi bi-eye-fill"> </i></a>
                                            <div class="btn-group mr-2" role="group" aria-label="First group">
                                                <a href="/editer_benevole/{{ $acteur->id}}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                            </div>
                                            <div class="btn-group ml-2" role="group" aria-label="Second group">
                                                <form action="/delete_acteur/{{ $acteur->id}}" method="POST" style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>

                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                        <!-- End Table with stripped rows -->

                    </div>
                </div>
            </div>
    </section>


@endsection
