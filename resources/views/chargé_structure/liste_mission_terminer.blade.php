@extends('layout.masterBenevole')
@section('title1', 'Bienvenue dans votre espace OSCN chargé de structures et de missions')
@section('bigTitle', 'Gestion des missions')
@section('title2', 'Missions terminées')
@section('content')


<style>
    .rating {
    display: flex;
    direction: row-reverse;
    font-size: 2rem;
    justify-content: center;
}

/* Masquer les inputs radio */
.rating input {
    display: none;
}

/* Étoiles par défaut (blanches) */
.rating label {
    color: gold; /* Couleur blanche pour les étoiles par défaut */
    cursor: pointer;
    transition: color 0.2s ease-in-out;
}

/* Étoiles dorées lorsqu'on survole ou que l'input est coché */
.rating input:hover ~ label,
.rating input:checked ~ label,
.rating input:checked:hover ~ label {
    color: rgb(182, 182, 182);
}

/* Étoiles dorées pour les étoiles cochées */
.rating input:checked ~ label {
    color: rgb(182, 182, 182);
}

/* Pour afficher les étoiles en doré uniquement quand l'input est survolé ou coché */
.rating input:checked ~ label:hover,
.rating input:checked ~ label:hover ~ label {
    color: gold;
}

/* Pour afficher les étoiles en doré jusqu'à l'étoile survolée */
.rating input:hover ~ label {
    color: gold;
}

    </style>

<section class="section">
    <div class="row">
        <div class="col-lg-12">


            <div class="card p-3">
                <div class="card-body">
                    <h5 class="card-title">Liste des missions  </h5>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="/template_oscn" type="text" name="generer_nbre" class="btn btn-success btn-sm">Télécharger template de rapport</a>


</div>
<br>

                    <table class="table datatable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Entreprise</th>
                                <th>Intitulé</th>
                                <th>Lieu</th>
                                <th>periode</th>
                                <th>effectif</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($Mission as $mission)
                                <tr>

                                    <td>{{ $mission->id }}</td>
                                    <td>{{ $mission->structure->nom ?? 'Inconnu' }}</td>
                                    <td>{{ $mission->titre }} </td>
                                    <td>{{ $mission->lieu }} </td>
                                    <td> {{ $mission->date_debut->format('d/m/Y') }} au
                                        {{ $mission->date_fin->format('d/m/Y') }}</td>
                                    <td>{{ $mission->effectif }}</td>
                                    <!-- Assurez-vous que la relation est définie -->
                                    <td>
                                        <a href="/detail_mission/{{ $mission->id }}" class="btn btn-primary"><i
                                            class="bi bi-eye-fill"></i></a>
                                            <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#evaluateModal-{{ $mission->id }}">
                                                <i class="bi bi-pencil-fill"> évaluer la mission </i>
                                            </button>

                                            <button type="button" class="btn btn-danger btn-sm"  data-bs-toggle="modal" data-bs-target="#reportModal-{{ $mission->id }}">
                                                <i class="bi bi-door-closed-fill"> cloturer mission </i>
                                            </button>


                                    </td>
                                </tr>

                                <div class="modal fade" id="reportModal-{{ $mission->id }}" tabindex="-1" aria-labelledby="reportModalLabel-{{ $mission->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="reportModalLabel-{{ $mission->id }}">Soumettre un Rapport pour la Mission {{ $mission->id }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="/joindre_rapport/{{$mission->id}}" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="mb-3">
                                                        <label for="report_file" class="form-label">Joindre votre rapport</label>
                                                        <input type="file" name="report_file" id="report_file" class="form-control" required>
                                                        @error('report_file')
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <button type="submit" class="btn btn-primary">Soumettre le Rapport</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="evaluateModal-{{ $mission->id }}" tabindex="-1" aria-labelledby="evaluateModalLabel-{{ $mission->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="evaluateModalLabel-{{ $mission->id }}">Évaluation de la Mission {{ $mission->id }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="{{ route('structure.missions.evaluate', $mission) }}" method="POST">
                                                    @csrf
                                                    <div class="mb-3">
                                                        <label for="mission_rating" class="form-label">Évaluation de la Mission</label>
                                                        <div class="rating">
                                                            @for ($i = 1; $i <= 5; $i++)
                                                            <label for="mission_rating_{{ $i }}">&#9733;</label>
                                                            <input type="radio" name="mission_rating" id="mission_rating_{{ $i }}" value="{{ $i }}" />

                                                        @endfor
                                                        </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="structure_rating" class="form-label">Évaluation de la Structure d’Accueil</label>
                                                        <div class="rating">
                                                            @for ($i = 1; $i <= 5; $i++)
                                                            <label for="structure_rating_{{ $i }}">&#9733;</label>
                                                                <input type="radio" name="structure_rating" id="structure_rating_{{ $i }}" value="{{ $i }}" />
                                                             @endfor
                                                        </div>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary">Soumettre l'Évaluation</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </tbody>
                    </table>







                    <!-- End Default Table Example -->
                </div>
            </div>

        </div>
</section>



@endsection
