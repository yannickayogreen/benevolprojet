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

                        <a href="{{ route('structure.missions.index') }}" type="button" class="btn btn-outline-secondary"><i
                                class="bi bi-arrow-left m-1"></i> retour à la liste
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-3 mt-3">
                            <h5>Statut:</h5>
                            <p id="lieu" class="form-control-plaintext border p-2">{{ $mission->statut }}</p>
                        </div>
                        <div class="form-group mb-3">
                            <h5>Titre:</h5>
                            <p id="lieu" class="form-control-plaintext border p-2">{{ $mission->titre }}</p>
                        </div>
                        <div class="form-group mb-3">
                            <h5>Description:</h5>
                            <p id="description" class="form-control-plaintext border p-2">{{ $mission->description }}</p>
                        </div>

                        <!-- Lieu et Dates -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <h5>Lieu:</h5>
                                <p id="lieu" class="form-control-plaintext border p-2">{{ $mission->lieu }}</p>
                            </div>
                            <div class="col-md-4">
                                <h5>Date de début:</h5>
                                <p id="date_debut" class="form-control-plaintext border p-2">
                                    {{ $mission->date_debut->format('d-m-Y') }}</p>
                            </div>
                            <div class="col-md-4">
                                <h5>Date de fin:</h5>
                                <p id="date_fin" class="form-control-plaintext border p-2">
                                    {{ $mission->date_fin->format('d-m-Y') }}</p>
                            </div>
                        </div>

                        <!-- Effectif -->
                        <div class="form-group mb-3">
                            <h5>Effectif</h5>
                            <p id="effectif" class="form-control-plaintext border p-2">{{ $mission->effectif }} bénévoles
                            </p>
                        </div>

                        <!-- Conditions -->
                        <div class="form-group mb-3">
                            <h5>Categories:</h5>
                            <ul>
                                @foreach ($mission->categories as $categorie)
                                    <li>{{ $categorie->nom }}</li>
                                @endforeach
                            </ul>

                        </div>
                        <div class="form-group mb-3">
                            <h5>Conditions:</h5>
                            <ul>
                                @foreach ($mission->conditions as $condition)
                                    <li>{{ $condition }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @if ($mission->statut != 'REFUSEE')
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
                                                <th>{{ $user->nom }}</th>
                                                <th>{{ $user->prenoms }}</th>
                                                <th>{{ $user->sexe }}</th>
                                                <th><a href="{{ route('structure.missions.show_user', ['mission' => $mission, 'user' => $user]) }}"
                                                        class="btn btn-primary m-1">Voir plus</a>
                                                    @if ($user->missions()->wherePivot('statut', 'EN COURS')->exists())
                                                        <a href="{{ route('structure.missions.accept_user', ['mission' => $mission, 'user' => $user]) }}"
                                                            class="btn btn-success m-1">Accepter</a><a
                                                            href="{{ route('structure.missions.refuse_user', ['mission' => $mission, 'user' => $user]) }}"
                                                            class="btn btn-danger m-1">Refuser</a>
                                                    @endif
                                                    @if ($mission->statut == 'EN COURS')
                                                        <div class="card-footer">
                                                            <a href="{{ route('structure.missions.choose', ['mission' => $mission, 'user' => $user]) }}"
                                                                class="btn btn-primary">Choisir comme chef d'équipe</a>
                                                        </div>
                                                    @endif
                                                </th>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        @endif

                        @if ($mission->statut == 'ACCEPTEE')
                            <div class="card-footer">
                                <a href="{{route('structure.missions.launch')}}" class="btn btn-success">Lancer la mission</a>
                            </div>
                        @endif
                        @if ($mission->statut == 'EN COURS')
                            <div class="card-footer">
                                <a href="{{route('structure.missions.launch')}}" class="btn btn-danger">Terminer la mission</a>
                            </div>
                        @endif


                    </div>


                    <!-- End Default Table Example -->
                </div>
            </div>

        </div>
    </section>


@endsection
