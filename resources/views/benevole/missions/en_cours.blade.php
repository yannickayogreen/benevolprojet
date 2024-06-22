@extends('layout.masterBenevole')
@section('content')


    <main id="main" class="main">

        <div class="card p-3">
            <div class="pagetitle">

                <h1><i class="bi bi-hourglass-split"></i>Missions en cours</h1>

            </div>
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
                                <td><a class="btn btn-warning"
                                        href="{{ route('missions.show_mission', $mission->id) }}"><i class="bi bi-info"></i></a></td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
@endsection
