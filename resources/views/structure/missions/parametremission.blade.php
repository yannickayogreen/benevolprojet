@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des Structures")
@section('bigTitle', 'Gestion des missions')
@section('title2', "Parametrer les missions")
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
                                    Vous n'avez proposé aucune mission cloturée
                                </div>

                            </div>
                        @else
                            <table  class="table datatable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Intitulé</th>
                                        <th>Lieu</th>
                                        <th>Effectif</th>
                                        <th>Période</th>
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
                                            <td>Du {{ $mission->date_debut->format('d-m-Y') }} au
                                                {{ $mission->date_fin->format('d-m-Y') }}</td>
                                            <td>
                                                @if ($mission->statut == "EN ATTENTE")
                                                <span class="badge bg-warning text-dark fs-6"><i class="bi bi-exclamation-triangle"></i> en attente de validation</span>
                                                      @endif
                                            <td>
                                               <a class="btn btn-primary btn-sm"
                                                    href="{{ route('structure.missions.editer', $mission->id) }}"><i
                                                        class="bi bi-pen"> Editer </i></a>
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
