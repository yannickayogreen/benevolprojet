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
                        <h2 class="card-title text-center">Titre mission : {{ $mission->titre }}</h2>


                        <div class="container">
                            <form action="{{ route('missions.pointage.store') }}" method="POST">
                                @csrf

<input type="hidden" name="mission_id" value="{{ $mission->id}}" class="form-control" id="contact">


<div class="col">
                                        <h5 for="date_naissance" class="form-label"><strong>Date de pointage</strong> </h5>

                                        <input type="date" name="date" class="form-control" id="contact"
                                            placeholder="selectionner la date" required>
                                        @error('date_naissance')
                                            <span class="error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <br>

                                    <h5 for="catégories">   <strong>Liste des benevoles (Cocher les présents) </strong></h5>

                                    <div class="form-group">
                                        <div style="max-height: 200px; overflow-y: auto; border: 1px solid #ccc; padding: 10px;">
                                            @foreach ($benevoles as $benevole)
                                                <div class="form-check mt-2">
                                                    <input class="form-check-input @error('categories') is-invalid @enderror"
                                                           type="checkbox" id="condition_{{ $benevole->id }}" name="benevole[]" value="{{ $benevole->id }}" >
                                                    <label class="form-check-label"
                                                           for="condition_{{ $benevole->id }}">{{ $benevole->nom }} {{ $benevole->prenoms }}</label>
                                                </div>
                                            @endforeach


                                        </div>
                                    </div>


                                </div>

                            </br>

                            <button type="submit" class="btn btn-success">Enregistrer le pointage</button>
                            </form>
                        </div>

                        <br>
                        <br>

                        <br>


                        <div class="pagetitle">
                            <h1>Liste de présences</h1>

                        </div>


                        <table class="table datatable">

                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Date de Pointage</th>
                                        <th>Nombre de présents</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($groupedPointages as $key => $pointages)
                                        @php
                                            $firstPointage = $pointages->first();
                                            list($missionId, $datePointage) = explode('|', $key);
                                            $nombrePresents = $pointages->count();
                                        @endphp
                                        <tr>
                                            <td>{{ $missionId }}</td>
                                            <td>{{ $datePointage }}</td>
                                            <td>{{ $nombrePresents }}</td>
                                            <td>
                                                <a href="{{ route('pointages.show', ['id' => $firstPointage->id]) }}" class="btn btn-primary btn-sm">Voir liste</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>


                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection
