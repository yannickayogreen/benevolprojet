@extends('layout.masterBenevole')
@section('title1', "Portail des bénévoles de Côte d'Ivoire - Gestion des missions")
@section('bigTitle', 'Gestion des missions')
@section('title2', 'Consultez les détails de la mission sélectionnée')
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
                                        <p type="button" class="btn btn-primary btn-sm"><i class="bi-hand-thumbs-up"> Mission cloturée</i></p>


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
                <div class="card-footer">
                    @if ($mission->statut == 'ACCEPTEE')
                        @if (!$user->missions->contains('id', $mission->id))
                            <a class="btn btn-success m-2"
                                href="{{ route('missions.postuler', $mission->id) }}">Postuler</a>
                        @else
                            <a class="btn btn-danger m-2"
                                href="{{ route('missions.depostuler', $mission->id) }}">Dépostuler</a>
                        @endif
                    @endif
                    @if ($mission->statut == 'EN COURS' || $mission->statut == 'TERMINEE')
                        <h3 class="text-center">Bénévoles choisis pour la mission </h3>
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nom</th>
                                    <th>Prénoms</th>
                                    <th>Sexe</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mission->users as $user)
                                    <tr>
                                        <td>{{ $loop->index + 1 }}</td>
                                        <th>{{ $user->nom }}</th>
                                        <th>{{ $user->prenoms }}</th>
                                        <th>{{ $user->sexe }}</th>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>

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
