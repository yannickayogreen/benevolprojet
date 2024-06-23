@extends('layout.masterBenevole')
@section('title1', 'Bienvenue dans votre espace OSCN chargé de structures et de missions')
@section('bigTitle', 'Gestion des missions')
@section('title2', 'Missions refusées')
@section('content')



    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card p-3">
                    <div class="card-body">

                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Entreprise</th>
                                    <th>Intitulé</th>
                                    <th>Lieu</th>
                                    <th>periode</th>
                                    <th>effectif</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($Mission as $mission)
                                    <tr>

                                        <td>{{ $mission->id }}</td>
                                        <td>{{ $mission->structure->nom ?? 'Inconnu' }}</td>
                                        <td>{{ $mission->titre }} </td>
                                        <td>{{ $mission->lieu }} </td>
                                        <td> {{ $mission->date_debut->format('d/m/Y') }} au
                                            {{ $mission->date_fin->format('d/m/Y') }}</td>
                                        <td>{{ $mission->effectif }}</td> <!-- Assurez-vous que la relation est définie -->

                                    </tr>
                                @endforeach

                            </tbody>
                        </table>







                        <!-- End Default Table Example -->
                    </div>
                </div>

            </div>
    </section>



@endsection
