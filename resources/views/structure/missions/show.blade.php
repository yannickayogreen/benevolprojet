@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des Structures")
@section('bigTitle', 'Gestion des missions')
@section('title2', 'Consultez la mission sélectionnée')
@section('content')


    <section class="section">
        <div class="row">
            <div class="col-lg-12">


                <div class="card p-3">
                    <div class="pagetitle d-flex justify-content-between align-items-center">

                        @if ($mission->statut == "EN ATTENTE")
                        <a href="{{ route('structure.missions.index') }}" type="button" class="btn btn-outline-secondary"><i
                            class="bi bi-arrow-left m-1"></i> retour à la liste
                    </a>
                        @endif

                        @if ($mission->statut == "REFUSEE")
                        <a href="{{ route('structure.missions.refusee') }}" type="button" class="btn btn-outline-secondary"><i
                            class="bi bi-arrow-left m-1"></i> retour à la liste
                    </a>
                        @endif

                        @if ($mission->statut == "ACCEPTEE")
                        <a href="{{ route('structure.missions.acceptee') }}" type="button" class="btn btn-outline-secondary"><i
                            class="bi bi-arrow-left m-1"></i> retour à la liste
                    </a>
                        @endif

                        @if ($mission->statut == "EN COURS")
                        <a href="{{ route('structure.missions.acceptee') }}" type="button" class="btn btn-outline-secondary"><i
                            class="bi bi-arrow-left m-1"></i> retour à la liste
                    </a>
                        @endif

                        @if ($mission->statut == "CLOTUREE")
                        <a href="{{ route('structure.missions.terminee') }}" type="button" class="btn btn-outline-secondary"><i
                            class="bi bi-arrow-left m-1"></i> retour à la liste
                    </a>
                        @endif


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
                                        <td><strong> Personnes en situation d'handicape ?</strong></td>

                                            <td>{{ $mission->types }}</td>

                                    </tr>
                                    <tr>
                                        <td><strong> Personnes de sexe ?</strong></td>

                                            <td>{{ $mission->sexe }}</td>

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

                                    @if ($mission->statut == "TERMINEE")

                                    <tr>
                                        <td><strong>Votre Rapport</strong></td>
                                        <td><a href="/voir_rapport/{{$mission->id}}" class="btn btn-primary btn-sm"><i class="bi bi-eye-fill">Voir document</i></a>

                                    </tr>
                                    @endif

                                    </tr>
                                </tbody>
                            </table>

                        </div>
                    </div>

                        <!-- Lieu et Dates -->


                        <!-- Effectif -->

                        <!-- Conditions -->

                         <br>



                        @if ($mission->statut != "REFUSEE" && $mission->statut !="EN ATTENTE" && $mission->statut !="TERMINEE" && $mission->statut !="CLOTUREE")
                            <div>
                                <h5>Liste des bénévoles</h5>
                            </div>
                            @if (count($mission->users) == 0)
                                <p class="text-center">Aucun bénévole n'a postulé pour le moment</p>
                            @else
                                <table class="table datatable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Nom</th>
                                            <th>Prénoms</th>
                                            <th>Sexe</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($mission->users as $user)
                                            <tr>
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td>{{ $user->nom }}</td>
                                                <td>{{ $user->prenoms }}</td>
                                                <td>{{ $user->sexe }}</td>
                                                <td><a href="{{ route('structure.missions.show_user', ['mission' => $mission, 'user' => $user]) }}"
                                                        class="btn btn-primary m-1">Voir plus</a>
                                                    @if ($user->missions()->wherePivot('statut', 'EN COURS')->exists())
                                                        <a href="{{ route('structure.missions.accept_user', ['mission' => $mission, 'user' => $user]) }}"
                                                            class="btn btn-success m-1">Accepter</a><a
                                                            href="{{ route('structure.missions.refuse_user', ['mission' => $mission, 'user' => $user]) }}"
                                                            class="btn btn-danger m-1">Refuser</a>
                                                    @endif
                                                    @if ($mission->statut == 'EN COURS')
                                                    @if($mission->chef !=1)
                                                    <a href="{{ route('structure.missions.choose', ['mission' => $mission, 'user' => $user]) }}"
                                                        class="btn btn-success">Choisir comme chef</a>
                                                        @endif
                                                    @endif


                                                </th>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        @endif




                    </div>
                    <!-- End Default Table Example -->
                </div>
            </div>

        </div>
    </section>


@endsection
