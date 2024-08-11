@extends('layout.masterBenevole')
@section('title1', 'Bienvenue dans votre espace OSCN chargé de structures et de missions')
@section('bigTitle', 'Gestion des missions')
@section('title2', 'Détails de la mission sélectionnée')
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

                                    <td><strong> Statut </strong></td>
                                    <td>
                                        @if ($mission->statut == "EN ATTENTE")
                                        <p type="button" class="btn btn-warning btn-sm"><i class="bi bi-clock"></i> en attente de validation</p>
                                        @endif

                                        @if ($mission->statut == "REFUSEE")
                                        <p type="button" class="btn btn-danger btn-sm"><i class="bi bi-x-circle"> refuser</i></p>
                                        @endif

                                        @if ($mission->statut == "ACCEPTEE")
                                        <p type="button" class="btn btn-success btn-sm"><i class=" bi bi-check-circle"> valider</i></p>


                                        @endif
                                        @if ($mission->statut == "EN COURS")
                                        <p type="button" class="btn btn-warning btn-sm"><i class=" bi bi-clock"> en cours d'exécution</i></p>
                                        @endif

                                        @if ($mission->statut == "LANCEE")
                                        <p type="button" class="btn btn-success btn-sm"><i class="bi bi-rocket-takeoff"> à exécuté</i></p>
                                        @endif




                                        @if ($mission->statut == "TERMINEE")
                                        <p type="button" class="btn btn-primary btn-sm"><i class="bi-hand-thumbs-up"> Mission terminée</i></p>


                                        @endif




                                        </td>
                                </tr>
                                <tr>
                                    <td><strong> Titre </strong></td>
                                    <td>{{ $mission->titre }}</td>
                                </tr>
                                <tr>
                                    <td><strong> Description </strong></td>
                                    <td>{{ $mission->description }}</td>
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
                                    <td><strong>Compétences</strong></td>
                                    <td>
                                        <ul>
                                            @foreach ($mission->categories as $categorie)
                                                <li>{{ $categorie->nom }}</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                </tr>


                                <tr>
                                    <td><strong>voulez-vous des personnes de sexe ?</strong></td>
                                    <td>{{ $mission->sexe }}</td>
                                </tr>

                                <tr>
                                    <td><strong>Voulez-vous des personnes en situation d'handicap ?</strong></td>
                                    <td>{{ $mission->types }}</td>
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

                                @if($mission->rapport_chef_equipe != null)
                                <tr>
                                    <td><strong>le rapport du chef d'equipe</strong></td>

                                    <td><a href="/voir_rapport/{{$mission->id}}" class="btn btn-primary btn-sm"><i class="bi bi-eye-fill">Voir document</i></a></td>

                                </tr>
                                @endif
                                @if($mission->rapport_structure !=  null)

                                <tr>
                                    <td><strong>le rapport de la structure</strong></td>
                                    <td><a href="/voir_rapport/{{$mission->id}}" class="btn btn-primary btn-sm"><i class="bi bi-eye-fill">Voir document</i></a></td>

                                </tr>
                                @endif

                                @if($mission->rapport_oscn != null)
                                <tr>
                                    <td><strong>le rapport de l'OSCN</strong></td>
                                    <td><a href="/voir_rapport/{{$mission->id}}" class="btn btn-primary btn-sm"><i class="bi bi-eye-fill">Voir document</i></a></td>
                                </tr>
                                @endif

                                @if($mission->mission_note !=null)
                                <tr>
                                    <td><strong>Note de la mission</strong></td>
                                    <td>{{ $mission->mission_note }} / 5</td>
                                </tr>

                                @endif

                                @if($mission->structure_note  != null)
                                <tr>
                                    <td><strong>Note de la structure </strong></td>
                                    <td>{{ $mission->structure_note }} /5</td>

                                </tr>
                                @endif


                                @if($mission->statut=="TERMINEE")

                                <tr>
                                    <td><strong>Nombre de postulant </strong></td>
                                    <td>{{ $nombrepostulant }} / {{ $mission->effectif }} </td>

                                </tr>

                                <tr>
                                    <td><strong>Nombre de bénévoles retenus </strong></td>
                                    <td>{{ $acceptedUserCount }} /{{ $mission->effectif }}</td>

                                </tr>


                                <tr>
                                    <td><strong>Nombre de bénévoles rejetés </strong></td>
                                    <td>{{$refuseUserCount }} /{{ $mission->effectif }}</td>

                                </tr>


                                <tr>
                                    <td><strong>Nombre de bénévoles présents </strong></td>
                                    <td>{{ $totalUsersPresent }} /{{ $mission->effectif }}</td>

                                </tr>





                                @endif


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
