@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des Structures")
@section('bigTitle', 'Gestion des missions')
@section('title2', "Toutes les missions validées par l OSCN")
@section('content')


    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card p-3">
                    <div class="card-body">
                        <h5 class="card-title">Liste des missions</h5>
                        @if (count($missions) == 0)
                            <div class="d-flex flex-sm-column justify-content-center align-items-center">
                                <div class="text-center mt-3">
                                    Vous n'avez proposé aucune mission
                                </div>

                            </div>
                        @else
                            <table  class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Intitulé</th>
                                        <th>Lieu</th>
                                        <th>Effectif</th>
                                        <th>Statut</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($missions as $mission)
                                        <tr>
                                            <td>{{ $loop->index + 1 }}</td>
                                            <td>{{ $mission->titre }}</td>
                                            <td>{{ $mission->lieu }}</td>
                                            <td>{{ $mission->effectif }}</td>
                                            <td>

                                                @if ($mission->statut == "EN COURS")

                                                <span class="badge bg-warning"><i class="bi bi bi-clock me-1"></i> En cours d'exécution</span>

                                                @endif
                                                @if ($mission->statut == "ACCEPTEE")

                                                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Valider</span>
                                                @endif
                                            <td>
                                                <a class="btn btn-primary btn-sm"
                                                    href="{{ route('structure.missions.show', $mission->id) }}"><i
                                                        class="bi bi-eye-fill"> Voir plus</i></a>
                                                        @if ($mission->statut == "ACCEPTEE")
                                                            <a href="{{route('structure.missions.launch',['mission' => $mission])}}" class="btn btn-success btn-sm"><i
                                                                class="bi bi-rocket-takeoff"> Lancer la mission </i></a>
                                                                @endif
                                                                @if ($mission->statut == "EN COURS")
                                                            <a href="{{route('structure.missions.stop',['mission' => $mission])}}" class="btn btn-danger btn-sm"> <i
                                                                class="bi bi-hand-thumbs-up"> Terminer la mission </i></a>
                                                                @endif
                                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        @endif





                        <!-- End Default Table Example -->
                    </div>
                </div>

            </div>
    </section>


@endsection
