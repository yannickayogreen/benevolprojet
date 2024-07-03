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
                        <div class="table">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td><strong> Nom : </strong></td>
                                        <td>{{ $user->nom }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong> Prenoms : </strong></td>
                                        <td>{{ $user->prenoms }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong> Date de naissance : </strong></td>
                                        <td>{{ $user->date_naissance->format('d-m-Y') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong> Ivoirien?:  </strong></td>
                                        <td>{{ $user->nationnalite == true ? 'Oui' : 'Non' }}</td>
                                    </tr>


                                    <tr>
                                        <td><strong> Ancien bénévole? :</strong></td>
                                        <td> {{ $user->old_benevole == true ? 'Oui' : 'Non' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong> Handicap? :</strong></td>
                                        <td>{{ $user->handicap == true ? 'Oui' : 'Non' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong> Ville : </strong></td>
                                        <td>{{ $user->ville }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong> Région : </strong></td>
                                        <td>{{ $user->region }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong> Contact : </strong></td>
                                        <td>{{ $user->contact }}</td>
                                    </tr>


                                    <div class="col-md-4">
                                        <h5>Situation professionnelle :</h5>
                                        <p id="pro" class="form-control-plaintext border p-2">
                                            {{ $user->situation_pro == null ? 'Aucune' : $user->situation_pro }}</p>
                                    </div>
                                </div>

                            </div>

                                    <tr>
                                        <td><strong> Diplôme : </strong></td>
                                        <td>  {{ $user->diplome == null ? 'Aucun' : $user->diplome }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong> Situation académique  : </strong></td>
                                        <td> {{ $user->situation_pro == null ? 'Aucune' : $user->situation_pro }}
                                        </td>
                                    </tr>


                                </tbody>
                            </table>
                        </div>

                    </div>
                    @if ($user->missions()->wherePivot('statut', 'EN COURS')->exists())
                        <div class=" card-footer">
                            <a href="{{ route('structure.missions.accept_user',['mission'=>$mission,'user'=>$user]) }}"
                                class="btn btn-success m-1">Accepter</a><a
                                href="{{ route('structure.missions.refuse_user',['mission'=>$mission,'user'=>$user]) }}" class="btn btn-danger m-1">Refuser</a>
                        </div>
                    @endif


                </div>
            </div>
    </section>
@endsection
