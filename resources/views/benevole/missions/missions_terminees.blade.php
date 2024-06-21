@extends('layout.masterBenevole')
@section('content')
<main id="main" class="main">
    <h1>Missions Terminées</h1>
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
                    <td><a class="btn btn-primary me-1"
                            href="{{ route('missions.show_mission', $mission->id) }}">Informations</a><a
                            class="btn btn-success"
                            href="{{ route('missions.postuler', $mission->id) }}">Postuler</a></td>

                </tr>
            @endforeach
        </tbody>
    </table>
</main>
@endsection