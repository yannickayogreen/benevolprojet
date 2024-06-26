@extends('layout.masterBenevole')
@section('title1', 'Bienvenue dans votre espace OSCN chargé de structures et de missions')
@section('bigTitle', 'Gestion des missions')
@section('title2', 'Missions en attente')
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
                                    <th>Structure</th>
                                    <th>Intitulé</th>
                                    <th>Lieu</th>
                                    <th>periode</th>

                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($Mission as $mission)
                                    <tr>

                                        <td>{{ $loop->index+1 }}</td>
                                        <td>{{ $mission->structure->nom ?? 'Inconnu' }}</td>
                                        <td>{{ $mission->titre }} </td>
                                        <td>{{ $mission->lieu }} </td>
                                        <td> {{ $mission->date_debut->format('d/m/Y') }} au
                                            {{ $mission->date_fin->format('d/m/Y') }}</td>
                                        <td>
                                            <a class="btn btn-primary"
                                            href="/detail_mission/{{ $mission->id }}"><i
                                                class="bi bi-eye-fill "></i></a></td>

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
