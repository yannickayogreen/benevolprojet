@extends('structure.inclusion.main')
@section('title', 'Détails de la Mission')
@section('content')
    <div class="container">
        <h2 class="mb-4">Informations sur la mission</h2>
        <div class="card">
            <div class="card-header">
                Détails de la Mission
            </div>
            <div class="card-body">
                <!-- Nom et Prénom -->
                <div class="row mt-3 mb-3">
                    <div class="col-md-6">
                        <h5>Nom</h5>
                        <p id="nom" class="form-control-plaintext border p-2">{{ $mission->reference['nom'] }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>Prénom</h5>
                        <p id="prenom" class="form-control-plaintext border p-2">{{ $mission->reference['prenoms'] }}</p>
                    </div>
                </div>

                <!-- Contact et Email -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5>Contact</h5>
                        <p id="contact" class="form-control-plaintext border p-2">{{ $mission->reference['contact'] }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>Email</h5>
                        <p id="email" class="form-control-plaintext border p-2">{{ $mission->reference['email'] }}</p>
                    </div>
                </div>

                <!-- Description -->
                <div class="form-group mb-3">
                    <h5>Titre</h5>
                    <p id="lieu" class="form-control-plaintext border p-2">{{ $mission->titre }}</p>
                </div>
                <div class="form-group mb-3">
                    <h5>Description</h5>
                    <p id="description" class="form-control-plaintext border p-2">{{ $mission->description }}</p>
                </div>

                <!-- Lieu et Dates -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <h5>Lieu</h5>
                        <p id="lieu" class="form-control-plaintext border p-2">{{ $mission->lieu }}</p>
                    </div>
                    <div class="col-md-4">
                        <h5>Date de début</h5>
                        <p id="date_debut" class="form-control-plaintext border p-2">
                            {{ $mission->date_debut->format('d-m-Y') }}</p>
                    </div>
                    <div class="col-md-4">
                        <h5>Date de fin</h5>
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
                    <h5>Conditions</h5>
                    @foreach ($mission->conditions as $condition)
                        <p class="form-control-plaintext border p-2">{{ $condition }}</p>
                    @endforeach
                </div>
                <div>
                    <h5>Liste des bénévoles</h5>
                </div>
                @if (count($mission->participations) == 0)
                    <div class="d-flex flex-sm-column justify-content-center align-items-center">
                        <div class="text-center mt-3">
                            Aucun bénévole proposé pour le moment
                        </div>
                    </div>
                @else
                    <div class="accordion" id="participation">
                        @foreach ($mission->participations as $participation)
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#{{ $participation->user_id }}" aria-expanded="true"
                                        aria-controls="{{ $participation->user_id }}">
                                        {{ $participation->user->nom }} {{ $participation->user->prenoms }} @if ($mission->user_id !=null && $mission->user_id == $participation->user_id)
                                            <strong>(Bénévole-chef)</strong>
                                        @endif
                                    </button>
                                </h2>
                                <div id="{{ $participation->user_id }}" class="accordion-collapse collapse"
                                    data-bs-parent="#participation">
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
                                                                {{ $participation->user->nom }}</p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <h5>Prénoms</h5>
                                                            <p class="form-control-plaintext border p-2">
                                                                {{ $participation->user->prenoms }}</p>
                                                        </div>
                                                    </div>

                                                    <!-- Email -->
                                                    <div class="form-group mb-3">
                                                        <h5>Email</h5>
                                                        <p class="form-control-plaintext border p-2">
                                                            {{ $participation->user->email }}</p>
                                                    </div>

                                                    <!-- Date de Naissance et Lieu de Naissance -->
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <h5>Date de Naissance</h5>
                                                            <p class="form-control-plaintext border p-2">
                                                                {{ $participation->user->date_naissance->format('d-m-Y') }}
                                                            </p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <h5>Lieu de Naissance</h5>
                                                            <p class="form-control-plaintext border p-2">
                                                                {{ $participation->user->lieu_naissance }}</p>
                                                        </div>
                                                    </div>

                                                    <!-- Lieu de Résidence -->
                                                    <div class="form-group mb-3">
                                                        <h5>Lieu de Résidence</h5>
                                                        <p class="form-control-plaintext border p-2">
                                                            {{ $participation->user->lieu_residence }}</p>
                                                    </div>

                                                    <!-- Sexe et Handicap -->
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <h5>Sexe</h5>
                                                            <p class="form-control-plaintext border p-2">
                                                                {{ $participation->user->sexe }}</p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <h5>Handicap</h5>
                                                            <p class="form-control-plaintext border p-2">
                                                                {{ $participation->user->handicap }}</p>
                                                        </div>
                                                    </div>

                                                    <!-- Nationalité -->
                                                    <div class="form-group mb-3">
                                                        <h5>Nationalité</h5>
                                                        <p class="form-control-plaintext border p-2">
                                                            {{ $participation->user->nationalite }}</p>
                                                    </div>

                                                    <!-- Pièce et Numéro de Pièce -->
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <h5>Pièce d'Identité</h5>
                                                            <p class="form-control-plaintext border p-2">
                                                                {{ $participation->user->piece }}</p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <h5>Numéro de Pièce</h5>
                                                            <p class="form-control-plaintext border p-2">
                                                                {{ $participation->user->num_piece }}</p>
                                                        </div>
                                                    </div>

                                                    <!-- Compétences -->
                                                    <div class="form-group mb-3">
                                                        <h5>Compétences</h5>
                                                        @if ($participation->user->competences && count($participation->user->competences) > 0)
                                                            @foreach ($participation->user->competences as $competence)
                                                                <p class="form-control-plaintext border p-2">
                                                                    {{ $competence }}</p>
                                                            @endforeach
                                                        @else
                                                            <p class="form-control-plaintext border p-2">Aucune compétence
                                                                spécifiée.</p>
                                                        @endif
                                                    </div>
                                                </div>
                                                @if ($mission->user_id == null)
                                                    <div class="card-footer">
                                                        <button type="button" class="btn btn-primary"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#{{ $participation->user_id }}chef">
                                                            Choisir comme bénévole-chef
                                                        </button>
                                                    </div>
                                                @endif

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if ($mission->user_id == null)
                                <div class="modal fade" id="{{ $participation->user_id }}chef" tabindex="-1"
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
                                                Voulez vous choisir <strong>{{ $participation->user->nom }}
                                                    {{ $participation->user->prenoms }}</strong> Comme bénévole
                                                chef?(Attention, vous ne pourrez plus changer!)
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Non</button>

                                                <a href="{{ route('structure.missions.choose', ['mission' => $mission->id, 'user' => $participation->user_id]) }}"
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
