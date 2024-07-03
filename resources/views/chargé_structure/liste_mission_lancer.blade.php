@extends('layout.masterBenevole')
@section('title1', 'Bienvenue dans votre espace OSCN chargé de structures et de missions')
@section('bigTitle', 'Gestion des missions')
@section('title2', 'Missions à lancer')
@section('content')



<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card p-3">
                <div class="card-body">
                    <div class="table-responsive">
                    <table class="table datatable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Entreprise</th>
                                <th>Intitulé</th>
                                <th>Lieu</th>
                                <th>periode</th>

                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($missions as $mission)
                                <tr>

                                    <td>{{ $mission->id }}</td>
                                    <td>{{ $mission->structure->nom ?? 'Inconnu' }}</td>
                                    <td>{{ $mission->titre }} </td>
                                    <td>{{ $mission->lieu }} </td>
                                    <td> {{ $mission->date_debut->format('d/m/Y') }} au
                                        {{ $mission->date_fin->format('d/m/Y') }}</td>
                                        <td>
                                            @if ($mission->statut == "LANCEE")
                                                <a href="{{route('structure.missions.launch',['mission' => $mission])}}" class="btn btn-success btn-sm mr-2">
                                                    <i class="bi bi-rocket-takeoff"></i> Lancer la mission
                                                </a>
                                                <a href="/update_statut_mission/{{ $mission->id }}/1" class="btn btn-sm btn-warning mr-2">
                                                    <i class="bi bi-clock"></i> REPORTER
                                                </a>

                                                <a href="/update_statut_mission/{{ $mission->id }}/0" class="btn btn-sm btn-danger mr-2">
                                                    <i class="bi bi-x-circle"></i> ANNULER
                                                </a>
                                            @endif
                                            <a href="/detail_mission/{{ $mission->id }}" class="btn btn-primary btn-sm">
                                                <i class="bi bi-eye-fill"></i>
                                            </a>
                                        </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
                </div>
            </div>

        </div>
</section>


@endsection
