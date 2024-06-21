@extends('layout.masterBenevole')

@section('content')
    <div class="container">
        <h1 class="mb-4">Détails de l'utilisateur</h1>

    <div class="card">
        <div class="card-header">
            <h3>{{ $user->nom }} {{ $user->prenoms }}</h3>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th scope="row">Nom</th>
                        <td>{{ $user->nom }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Prénoms</th>
                        <td>{{ $user->prenoms }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Date de naissance</th>
                        <td>{{ $user->date_naissance->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Lieu de naissance</th>
                        <td>{{ $user->lieu_naissance }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Sexe</th>
                        <td>{{ $user->sexe }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Nationalité</th>
                        <td>{{ $user->nationnalite ? 'Oui' : 'Non' }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Contact</th>
                        <td>{{ $user->contact }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Contact secondaire</th>
                        <td>{{ $user->contact2 }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Pièce d'identité</th>
                        <td>{{ $user->piece }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Numéro de pièce</th>
                        <td>{{ $user->num_piece }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Lieu de résidence</th>
                        <td>{{ $user->lieu_residence }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Handicap</th>
                        <td>{{ $user->handicap ? 'Oui' : 'Non' }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Scolarisé</th>
                        <td>{{ $user->scolarise ? 'Oui' : 'Non' }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Diplôme</th>
                        <td>{{ $user->diplome }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Situation professionnelle</th>
                        <td>{{ $user->situation_pro }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Situation académique</th>
                        <td>{{ $user->situation_acad }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Langue</th>
                        <td>{{ $user->langue }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Disponibilité</th>
                        <td>{{ $user->disponibilite }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Ancien bénévole</th>
                        <td>{{ $user->old_benevole ? 'Oui' : 'Non' }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Email</th>
                        <td>{{ $user->email }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    </div>
@endsection
