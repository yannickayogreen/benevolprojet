@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des bénévoles de Côte d'Ivoire")
@section('bigTitle', 'Gestion des structures')
@section('title2', 'parametrer les structures ')
@section('content')
    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card p-3">
                    <div class="card-body">
                        <h5 class="card-title">Liste des structures </h5>

                        <div class="table-responsive">

                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nom</th>
                                    <th>Domaine</th>
                                    <th>Lien</th>
                                    <th>numéro d'enregistrement</th>
                                    <th>Contacts</th>
                                    <th>Date de création</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($structures as $structure)
                                    <tr>
                                        <td>{{ $structure->id }}</td>
                                        <td>{{ $structure->nom }}</td>
                                        <td>{{ $structure->domaine }}</td>
                                        <td>{{ $structure->lien }} </td>
                                        <td>{{ $structure->num_enregistrement }}</td>
                                        <td>{{ $structure->contacts }} </td>
                                        <td>{{ $structure->created_at->format('d/m/Y') }} </td>
                                        <td>

                                            <div class="btn-group mr-2" role="group" aria-label="First group">
                                                <a href="#" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                            </div>
                                            <div class="btn-group mr-2" role="group" aria-label="Second group">
                                                <form action="#" method="POST" style="display:inline-block;">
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

                    </div>
                </div>
            </div>
    </section>


@endsection
