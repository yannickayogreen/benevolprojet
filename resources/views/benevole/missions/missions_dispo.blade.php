@extends('layout.masterBenevole')
@section('title1', "Portail des bénévoles de Côte d'Ivoire - Gestion des missions")
@section('bigTitle', 'Gestion des missions')
@section('title2', 'Consultez les missions proposées pour votre catégorie de compétences')
@section('content')
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body p-3">
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nom de la structure</th>
                                    <th>Intitulé</th>
                                    <th>Lieu</th>
                                    <th>Période</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($missions as $mission)
                                    <tr>
                                        <td>{{ $loop->index + 1 }}</td>
                                        <td>{{ $mission->structure->nom }}</td>
                                        <td>{{ $mission->titre }}</td>
                                        <td>{{ $mission->lieu }}</td>
                                        <td>Du {{ $mission->date_debut->format('d-m-Y') }} au
                                            {{ $mission->date_fin->format('d-m-Y') }}</td>
                                        <td><a class="btn btn-warning m-1"
                                                href="{{ route('missions.show_mission', $mission->id) }}"><strong><i
                                                        class="bi bi-info"></i></strong></a>
                                            @if (!$user->missions->contains('id', $mission->id))
                                                <a class="btn btn-success m-1"
                                                    href="{{ route('missions.postuler', $mission->id) }}"><i
                                                        class="bi bi-file-text"></i></a>
                                            @else
                                                <a class="btn btn-danger m-1"
                                                    href="{{ route('missions.depostuler', $mission->id) }}"><i
                                                        class="bi bi-x-circle"></i></a></a>
                                            @endif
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
