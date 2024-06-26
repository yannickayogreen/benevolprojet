@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des Structures")
@section('bigTitle', 'Gestion des missions')
@section('title2', "Consultez les informations de l'utilisateur postulant pour votre mission")
@section('content')
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card p-3">
                    <div class="pagetitle d-flex justify-content-between align-items-center">
                        <a href="{{ url()->previous() }}" type="button" class="btn btn-outline-secondary"><i
                                class="bi bi-arrow-left m-1"></i> retour
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="row mb-5">
                            <div class="col-md-6">
                                <h5>Nom:</h5>
                                <p id="nom" class="form-control-plaintext border p-2">{{ $user->nom }}</p>
                            </div>
                            <div class="col-md-6">
                                <h5>Prenoms:</h5>
                                <p id="prenoms" class="form-control-plaintext border p-2">{{ $user->prenoms }}</p>
                            </div>
                        </div>
                        <div class="row mb-5">
                            <div class="col-md-4">
                                <h5>Date de naissance:</h5>
                                <p id="date" class="form-control-plaintext border p-2">
                                    {{ $user->date_naissance->format('d-m-Y') }}</p>
                            </div>
                            <div class="col-md-4">
                                <h5>Sexe:</h5>
                                <p id="sexe" class="form-control-plaintext border p-2">{{ $user->sexe }}</p>
                            </div>
                            <div class="col-md-4">
                                <h5>Ivoirien?:</h5>
                                <p id="nationalite" class="form-control-plaintext border p-2">
                                    {{ $user->nationnalite == true ? 'Oui' : 'Non' }}</p>
                            </div>
                        </div>
                        <div class="row mb-5">
                            <div class="col-md-4">
                                <h5>Contact:</h5>
                                <p id="contact" class="form-control-plaintext border p-2">{{ $user->contact }}</p>
                            </div>
                            {{-- <div class="col-md-4">
                                <h5>Deuxième contact:</h5>
                                <p id="contact2" class="form-control-plaintext border p-2">
                                    {{ $user->contact2 == null ? 'Aucun' : $user->contact2 }}</p>
                            </div> --}}
                            <div class="col-md-4">
                                <h5>Région:</h5>
                                <p id="region" class="form-control-plaintext border p-2">{{ $user->region }}
                                </p>
                            </div>
                            <div class="col-md-4">
                                <h5>Ville:</h5>
                                <p id="region" class="form-control-plaintext border p-2">{{ $user->ville }}
                                </p>
                            </div>
                        </div>
                        <div class="row mb-5">
                            <div class="col-md-4">
                                <h5>Scolarisé? :</h5>
                                <p id="scolarise" class="form-control-plaintext border p-2">
                                    {{ $user->scolarise == true ? 'Oui' : 'Non' }}</p>
                            </div>
                            <div class="col-md-4">
                                <h5>Handicap? :</h5>
                                <p id="handicap" class="form-control-plaintext border p-2">
                                    {{ $user->handicap == true ? 'Oui' : 'Non' }}</p>
                            </div>
                            <div class="col-md-4">
                                <h5>Ancien bénévole? :</h5>
                                <p id="old_benevole" class="form-control-plaintext border p-2">
                                    {{ $user->old_benevole == true ? 'Oui' : 'Non' }}</p>
                            </div>
                        </div>
                        <div class="row mb-5">
                            <div class="col-md-4">
                                <h5>Diplôme :</h5>
                                <p id="diplome" class="form-control-plaintext border p-2">
                                    {{ $user->diplome == null ? 'Aucun' : $user->diplome }}</p>
                            </div>
                            <div class="col-md-4">
                                <h5>Situation académique :</h5>
                                <p id="acad" class="form-control-plaintext border p-2">
                                    {{ $user->situation_acad == null ? 'Aucune' : $user->situation_acad }}</p>
                            </div>
                            <div class="col-md-4">
                                <h5>Situation professionnelle :</h5>
                                <p id="pro" class="form-control-plaintext border p-2">
                                    {{ $user->situation_pro == null ? 'Aucune' : $user->situation_pro }}</p>
                            </div>
                        </div>
                        <div class="row mb-5">
                            <div class="col-md-6">
                                <h5>Langue :</h5>
                                <p id="langue" class="form-control-plaintext border p-2">{{ $user->langue }}</p>
                            </div>
                            <div class="col-md-6">
                                <h5>Email :</h5>
                                <p id="email" class="form-control-plaintext border p-2">
                                    {{ $user->email == null ? 'Aucune' : $user->email }}</p>
                            </div>
                        </div>
                    </div>
                    @if ($user->missions()->wherePivot('statut', 'EN COURS')->exists())
                        <div class=" card-footer">
                            <a href="{{ route('structure.missions.accept_user',['mission'=>$mission,'user'=>$user]) }}"
                                class="btn btn-success m-1">Accepter</a><a
                                href="{{ route('structure.missions.refuse_user',['mission'=>$mission,'user'=>$user]) }}" class="btn btn-danger m-1">Refuser</a>
                        </div>
                    @endif
                    @if ($mission->statut == 'EN COURS')
                        <div class="card-footer">
                            <a href="{{route('structure.missions.choose',['mission'=>$mission,'user'=>$user])}}" class="btn btn-primary">Choisir comme chef d'équipe</a>
                        </div>
                    @endif
                </div>
            </div>
    </section>
@endsection
