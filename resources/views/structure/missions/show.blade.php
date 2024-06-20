@extends('structure.inclusion.main')
@section('title', 'Détails de la Mission')
@section('content')
    <div class="container">
        <div class="card">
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
                    <p id="effectif" class="form-control-plaintext border p-2">{{ $mission->effectif }} bénévoles</p>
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
                <div>
                    <h5>Liste des bénévoles</h5>
                </div>
                @if (count($mission->users) == 0)
                @if (count($mission->users) == 0)
                    <div class="d-flex flex-sm-column justify-content-center align-items-center">
                        <div class="text-center mt-3">
                            Aucun bénévole proposé pour le moment
                        </div>
                    </div>
                @else
                    <div class="accordion" id="user">
                        @foreach ($mission->users as $user)
                    <div class="accordion" id="user">
                        @foreach ($mission->users as $user)
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#{{ $user->id }}" aria-expanded="true"
                                        aria-controls="{{ $user->id }}">
                                        {{ $user->nom }} {{ $user->prenoms }}
                                    </button>
                                </h2>
                                <div id="{{ $user->user_id }}" class="accordion-collapse collapse"
                                    data-bs-parent="#user">
                                <div id="{{ $user->user_id }}" class="accordion-collapse collapse"
                                    data-bs-parent="#user">
                                    <div class="accordion-body">
                                        <div class="container">
                                            <h2 class="mb-4">Détails du bénévole</h2>
                                            <div class="card">
                                                <div class="card-body pt-3">
                                                    <!-- Nom et Prénoms -->
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <h5>Nom</h5>
                                                            <p class="form-control-plaintext border p-2">
                                                                {{ $user->user->nom }}</p>
                                                                {{ $user->user->nom }}</p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <h5>Prénoms</h5>
                                                            <p class="form-control-plaintext border p-2">
                                                                {{ $user->user->prenoms }}</p>
                                                                {{ $user->user->prenoms }}</p>
                                                        </div>
                                                    </div>

                                                    <!-- Email -->
                                                    <div class="form-group mb-3">
                                                        <h5>Email</h5>
                                                        <p class="form-control-plaintext border p-2">
                                                            {{ $user->user->email }}</p>
                                                            {{ $user->user->email }}</p>
                                                    </div>

                                                    <!-- Date de Naissance et Lieu de Naissance -->
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <h5>Date de Naissance</h5>
                                                            <p class="form-control-plaintext border p-2">
                                                                {{ $user->user->date_naissance->format('d-m-Y') }}
                                                                {{ $user->user->date_naissance->format('d-m-Y') }}
                                                            </p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <h5>Lieu de Naissance</h5>
                                                            <p class="form-control-plaintext border p-2">
                                                                {{ $user->user->lieu_naissance }}</p>
                                                                {{ $user->user->lieu_naissance }}</p>
                                                        </div>
                                                    </div>

                                                    <!-- Lieu de Résidence -->
                                                    <div class="form-group mb-3">
                                                        <h5>Lieu de Résidence</h5>
                                                        <p class="form-control-plaintext border p-2">
                                                            {{ $user->user->lieu_residence }}</p>
                                                            {{ $user->user->lieu_residence }}</p>
                                                    </div>

                                                    <!-- Sexe et Handicap -->
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <h5>Sexe</h5>
                                                            <p class="form-control-plaintext border p-2">
                                                                {{ $user->user->sexe }}</p>
                                                                {{ $user->user->sexe }}</p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <h5>Handicap</h5>
                                                            <p class="form-control-plaintext border p-2">
                                                                {{ $user->user->handicap }}</p>
                                                                {{ $user->user->handicap }}</p>
                                                        </div>
                                                    </div>

                                                    <!-- Nationalité -->
                                                    <div class="form-group mb-3">
                                                        <h5>Nationalité</h5>
                                                        <p class="form-control-plaintext border p-2">
                                                            {{ $user->user->nationalite }}</p>
                                                            {{ $user->user->nationalite }}</p>
                                                    </div>

                                                    <!-- Pièce et Numéro de Pièce -->
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <h5>Pièce d'Identité</h5>
                                                            <p class="form-control-plaintext border p-2">
                                                                {{ $user->user->piece }}</p>
                                                                {{ $user->user->piece }}</p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <h5>Numéro de Pièce</h5>
                                                            <p class="form-control-plaintext border p-2">
                                                                {{ $user->user->num_piece }}</p>
                                                                {{ $user->user->num_piece }}</p>
                                                        </div>
                                                    </div>

                                                    <!-- Compétences -->
                                                    <div class="form-group mb-3">
                                                        <h5>Compétences</h5>
                                                        @if ($user->user->competences && count($user->user->competences) > 0)
                                                            @foreach ($user->user->competences as $competence)
                                                        @if ($user->user->competences && count($user->user->competences) > 0)
                                                            @foreach ($user->user->competences as $competence)
                                                                <p class="form-control-plaintext border p-2">
                                                                    {{ $competence }}</p>
                                                            @endforeach
                                                        @else
                                                            <p class="form-control-plaintext border p-2">Aucune compétence
                                                                spécifiée.</p>
                                                        @endif
                                                    </div>
                                                </div>


                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if ($mission->user_id == null)
                                <div class="modal fade" id="{{ $user->user_id }}chef" tabindex="-1"
                                <div class="modal fade" id="{{ $user->user_id }}chef" tabindex="-1"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="exampleModalLabel">Choix du bénévole chef
                                                </h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                Voulez vous choisir <strong>{{ $user->user->nom }}
                                                    {{ $user->user->prenoms }}</strong> Comme bénévole
                                                Voulez vous choisir <strong>{{ $user->user->nom }}
                                                    {{ $user->user->prenoms }}</strong> Comme bénévole
                                                chef?(Attention, vous ne pourrez plus changer!)
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Non</button>

                                                <a href="{{ route('structure.missions.choose', ['mission' => $mission->id, 'user' => $user->user_id]) }}"
                                                <a href="{{ route('structure.missions.choose', ['mission' => $mission->id, 'user' => $user->user_id]) }}"
                                                    class="btn btn-primary">Oui</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif

            </div>
            <div class="card-footer">
                <a href="{{ route('structure.missions.index') }}" class="btn btn-secondary">Retour à la liste</a>
            </div>
        </div>
    </div>
@endsection
