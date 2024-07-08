@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des Structures")
@section('bigTitle', 'Gestion des missions')
@section('title2', "Toutes les missions validées par l OSCN")
@section('content')


    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card p-3">
                    <div class="card-body">
                        <h5 class="card-title">Liste des missions</h5>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="/template_structure" type="text" name="generer_nbre" class="btn btn-success btn-sm">Télécharger template de rapport</a>


  </div>
  <br>
                        @if (count($missions) == 0)
                            <div class="d-flex flex-sm-column justify-content-center align-items-center">
                                <div class="text-center mt-3">
                                    Vous n'avez proposé aucune mission
                                </div>

                            </div>
                        @else
                            <table  class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Intitulé</th>
                                        <th>Lieu</th>
                                        <th>Effectif</th>
                                        <th>Statut</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($missions as $mission)
                                        <tr>
                                            <td>{{ $loop->index + 1 }}</td>
                                            <td>{{ $mission->titre }}</td>
                                            <td>{{ $mission->lieu }}</td>
                                            <td>{{ $mission->effectif }}</td>
                                            <td>

                                                @if ($mission->statut == "EN COURS")

                                                <span class="badge bg-warning"><i class="bi bi bi-clock me-1"></i> En cours d'exécution</span>

                                                @endif
                                                @if ($mission->statut == "ACCEPTEE")

                                                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Valider</span>
                                                @endif
                                            <td>
                                                <a class="btn btn-primary btn-sm"
                                                    href="{{ route('structure.missions.show', $mission->id) }}"><i
                                                        class="bi bi-eye-fill"> Voir plus</i></a>
                                                                @if ($mission->statut == "EN COURS")

                                                                <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#reportModal-{{ $mission->id }}">
                                                                    <i class="bi bi-file-earmark-text"> Terminer la mission </i>
                                                                </button>
                                                                <!-- Modal -->
<div class="modal fade" id="reportModal-{{ $mission->id }}" tabindex="-1" aria-labelledby="reportModalLabel-{{ $mission->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reportModalLabel-{{ $mission->id }}">Soumettre un Rapport pour la Mission {{ $mission->id }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{route('structure.missions.stop',['mission' => $mission])}}" method="POST" enctype="multipart/form-data">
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

                                                                @endif
                                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        @endif





                        <!-- End Default Table Example -->
                    </div>
                </div>

            </div>
    </section>


@endsection
