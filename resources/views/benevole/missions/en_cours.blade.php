@extends('layout.masterBenevole')
@section('title1', "Portail des bénévoles de Côte d'Ivoire - Gestion des missions")
@section('bigTitle', 'Gestion des missions')
@section('title2', 'Consultez les missions auquelles vous participez et qui sont en cours')
@section('content')
    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card p-3">
                    <div class="card-body">

                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Intitulé</th>
                                    <th>Lieu</th>
                                    <th>Période</th>
                                    <th>Effectif</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($missions as $mission)
                                    <tr>
                                        <td>{{ $loop->index + 1 }}</td>
                                        <td>{{ $mission->titre }}</td>
                                        <td>{{ $mission->lieu }}</td>
                                        <td>Du {{ $mission->date_debut->format('d-m-Y') }} au
                                            {{ $mission->date_fin->format('d-m-Y') }}</td>
                                        <td>{{ $mission->effectif }}</td>
                                        <td><a class="btn btn-primary"
                                                href="{{ route('missions.show_mission', $mission->id) }}"><i
                                                    class="bi bi-info"></i></a></td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
    </section>

@endsection
