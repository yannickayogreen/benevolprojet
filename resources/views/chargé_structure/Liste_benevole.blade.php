@extends('layout.masterBenevole')
@section('title1', 'Bienvenue dans votre espace OSCN chargé de structures et de missions')
@section('bigTitle', 'Gestion des bénévoles')
@section('title2', 'Liste des bénévoles')
@section('content')
    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card p-3">
                    <div class="card-body">
                        <h5 class="card-title"></h5>

                        <!-- Table with stripped rows -->
                        <div class="table-responsive">
                            <table class="table datatable">
                                <thead>
                                    <tr>

                                        <th>Nom/Prénoms</th>
                                        <th>Email</th>
                                        <th>Contact</th>

                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($acteurs as $acteur)
                                        <tr>

                                            <td>{{ $acteur->nom }} {{ $acteur->prenoms }}</td>
                                            <td>{{ $acteur->email }}</td>
                                            <td>{{ $acteur->contact }}</td>
                                            <!-- Assurez-vous que la relation est définie -->
                                            <td>

                                                <a href="charge-structur/editer_benevole/{{ $acteur->id }}" class="btn btn-warning"><i
                                                        class="bi bi-pencil"></i></a>
                                                <form action="/delete_acteur/{{ $acteur->id }}" method="POST"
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
