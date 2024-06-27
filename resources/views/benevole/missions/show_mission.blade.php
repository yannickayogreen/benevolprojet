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

                        <a href="{{ url()->previous() }}" type="button" class="btn btn-outline-secondary"><i
                                class="bi bi-arrow-left m-1"></i> retour à la liste
                        </a>
                    </div>
                    <!-- End Page Title -->
                    <div class="card-body">
                        <div class="form-group mb-3 mt-3">
                            <h5>Titre:</h5>
                            <p id="lieu" class="form-control-plaintext border p-2">{{ $mission->titre }}</p>
                        </div>
                        <div class="form-group mb-3">
                            <h5>Description:</h5>
                            <p id="description" class="form-control-plaintext border p-2">{{ $mission->description }}
                            </p>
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
                        <div class="form-group mb-3">
                            <h5>Effectif</h5>
                            <p id="effectif" class="form-control-plaintext border p-2">{{ $mission->effectif }}
                                bénévoles</p>
                        </div>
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
                </div>
            </div>
        </div>
    </section>
@endsection
