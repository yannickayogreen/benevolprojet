@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des bénévoles de Côte d'Ivoire")
@section('bigTitle', 'Gestion des missions')
@section('title2', 'Parametrer mission (VIP)')
@section('content')
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card p-3">
                    <div class="card-body">
                        <div class="container">
                            <form action="{{ route('update_mission_vip', $mission->id) }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="lieu">Titre de la mission</label>
                                    <input type="text" class="form-control @error('titre') is-invalid @enderror"
                                        id="titre" name="titre" value="{{ $mission->titre }}" required
                                        maxlength="255">
                                    @error('titre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group mt-3">
                                    <label for="description">Description</label>
                                    <input class="form-control @error('description') is-invalid @enderror"
                                        value="{{ $mission->description }}" id="description" name="description"
                                        required>{{ old('description') }}</input>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Lieu et Dates -->
                                <div class="row mt-3">
                                    <div class="form-group col-md-4">
                                        <label for="lieu">Lieu</label>
                                        <input type="text" value="{{ $mission->lieu }}"
                                            class="form-control @error('lieu') is-invalid @enderror" id="lieu"
                                            name="lieu" value="{{ old('lieu') }}" required maxlength="255">
                                        @error('lieu')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="date_debut">Date de début</label>
                                        <input type="date" class="form-control @error('date_debut') is-invalid @enderror"
                                            id="date_debut"
                                            name="date_debut"value="{{ $mission->date_debut ? $mission->date_debut->format('Y-m-d') : '' }}"
                                            required>
                                        @error('date_debut')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="date_fin">Date de fin</label>
                                        <input type="date" class="form-control @error('date_fin') is-invalid @enderror"
                                            id="date_fin"
                                            name="date_fin"value="{{ $mission->date_fin ? $mission->date_fin->format('Y-m-d') : '' }}"
                                            required>
                                        @error('date_fin')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Effectif -->
                                <div class="form-group mt-3">
                                    <label for="effectif">Effectif</label>
                                    <input type="number" class="form-control @error('effectif') is-invalid @enderror"
                                        id="effectif" name="effectif" value="{{ $mission->effectif }}" required>
                                    @error('effectif')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Conditions (Checkboxes) -->
                                <div class="row mt-3">
                                    <label for="catégories">Catégories</label>
                                    <div class="form-group">

                                        @foreach ($categories as $categorie)
                                            <div class="row mb-3">
                                                <div class="col-sm-10 offset-sm-1">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="{{ $categorie->id }}" name="categories[]"
                                                            id="competence_{{ $categorie->id }}"
                                                            @if ($mission->categories->contains('nom', $categorie->nom)) checked @endif>
                                                        <label class="form-check-label"
                                                            for="competence_{{ $categorie->id }}">
                                                            {{ $categorie->nom }}
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <label for="conditions">Conditions</label>
                                    @php
                                        // Récupération des conditions disponibles
                                        $allConditions = [
                                            'Transport',
                                            'Hébergement',
                                            'Restauration',
                                            'Allocation',
                                            'Matériels de travail',
                                            'Assurance',
                                        ];

                                        // Conditions déjà sélectionnées pour la mission
                                        $selectedConditions = $mission->conditions;
                                    @endphp
                                    <div class="form-group col-md-6">
                                        @foreach ($allConditions as $condition)
                                            <div class="form-check mt-2">
                                                <input class="form-check-input @error('conditions') is-invalid @enderror"
                                                    type="checkbox" id="condition_{{ $loop->index }}" name="conditions[]"
                                                    value="{{ $condition }}"
                                                    {{ in_array($condition, $selectedConditions) ? 'checked' : '' }}>
                                                <label class="form-check-label"
                                                    for="condition_{{ $loop->index }}">{{ $condition }}</label>
                                            </div>
                                        @endforeach
                                        @error('conditions')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>


                                <!-- Submit Button -->
                                <div class="d-flex justify-content-center align-items-center mt-3 mb-3">
                                    <button type="submit" class="btn btn-primary w-75">Soumettre</button>
                                </div>
                            </form>
                        </div>



                        <!-- End Default Table Example -->
                    </div>
                </div>

            </div>
    </section>

@endsection
