@extends('layout.masterBenevole')
@section('title1', 'Bienvenue dans votre espace OSCN chargé de structures et de missions')
@section('bigTitle', 'Gestion des missions')
@section('title2', 'Détails de la mission sélectionnée')
@section('content')
<section class="section">
    <div class="row">
        <div class="col-lg-12">


            <br>
            <div class="card p-3">




                <div class="card-body">


                    <table class="table datatable">

                        <tbody>
                            <tr>
                                <td>ID</td>
                                <td>{{ $mission->id }}</td>

                            <tr>

                            <tr>
                                <td>Structure</td>
                                <td>{{ $mission->structure->nom }}</td>

                            <tr>
                            <tr>
                                <td>Titre</td>
                                <td>{{ $mission->titre }}</td>

                            <tr>

                            <tr>
                                <td>Description</td>
                                <td>{{ $mission->description }}</td>

                            <tr>
                            <tr>
                                <td>Période</td>
                                <td>du {{ $mission->date_debut }} au {{ $mission->date_fin }} </td>

                            <tr>

                            <tr>
                                <td>Effectif</td>
                                <td>du {{ $mission->effectif }}</td>

                            <tr>

                            <tr>
                                <td>Effectif</td>
                                <td>du {{ $mission->effectif }}</td>

                            <tr>

                            <tr>
                                <td>Condition</td>
                                <td>
                                    @foreach ($mission->conditions as $condition)
                                        {{ $condition }}
                                    @endforeach
                                </td>
                            <tr>


                        </tbody>
                    </table>

                    <tr>
                        <td>

                            <a href="/update_statut_mission/{{ $mission->id }}/1"
                                class="btn btn-success">Accepter</a>

                        </td>

                        <td>
                            <a href="/update_statut_mission/{{ $mission->id }}/0"
                                class="btn btn-danger">Réfuser</a>

                        </td>
                    <tr>





                        <!-- End Default Table Example -->
                </div>
            </div>

        </div>
</section>
@endsection
