@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des bénévoles de Côte d'Ivoire")
@section('bigTitle', 'Gestion des missions')
@section('title2', 'Liste des missions (VIP)')
@section('content')
<section class="section">
    <div class="row">
        <div class="col-lg-12">


            <div class="card p-3">
                <div class="pagetitle d-flex justify-content-between align-items-center">


                    <a href="{{ url()->previous() }}"  type="button" class="btn btn-outline-secondary"><i
                        class="bi bi-arrow-left m-1"></i> retour à la liste
                </a>



                </div>
                <div class="card-body">
                    <div class="col-12">
                        <br>
                        <h4 for="password" class="text-center"><strong>Détail des informations</strong> </h4>
                        <br>
                        <div class="table">
                            <table class="table">

                            <tbody>

                                <tr>
                                    <td><strong> Nom </strong></td>
                                    <td>{{ $structure->nom }}</td>
                                </tr>
                                <tr>
                                    <td><strong> Domaine </strong></td>
                                    <td>{{ $structure->domaine }}</td>
                                </tr>
                                <tr>
                                    <td><strong> Lieu </strong></td>
                                    <td>{{ $mission->lieu }}</td>
                                </tr>
                                <tr>
                                    <td><strong> Date de début</strong></td>
                                    <td>{{ $mission->date_debut->format('d-m-Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong> Date de fin</strong></td>
                                    <td>{{ $mission->date_fin->format('d-m-Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Effectif</strong></td>
                                    <td>{{ $mission->effectif }}</td>
                                </tr>

                                <tr>
                                    <td><strong>Categories</strong></td>
                                    <td>
                                        <ul>
                                            @foreach ($mission->categories as $categorie)
                                                <li>{{ $categorie->nom }}</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                </tr>


                                <tr>
                                    <td><strong>Conditions</strong></td>
                                    <td>
                                        <ul>
                                            @foreach ($mission->conditions as $condition)
                                                <li>{{ $condition }}</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                </tr>



                                </tr>
                            </tbody>
                        </table>

                    </div>
                </div>
                @if ($mission->statut=="EN ATTENTE")
                <div class="card-footer">
                    <tr>
                        <td>

                            <a href="/update_statut_mission/{{ $mission->id }}/1" class="btn btn-success">Accepter</a>

                        </td>

                        <td>
                            <a href="/update_statut_mission/{{ $mission->id }}/0" class="btn btn-danger">Réfuser</a>

                        </td>
                    <tr>
                </div>
                @endif

                    <!-- Lieu et Dates -->


                    <!-- Effectif -->

                    <!-- Conditions -->






                </div>


                <!-- End Default Table Example -->
            </div>
        </div>

    </div>
</section>
@endsection
