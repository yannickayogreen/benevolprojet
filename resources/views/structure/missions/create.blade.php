@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des Structures")
@section('bigTitle', 'Gestion des missions')
@section('title2', 'Proposez votre mission')
@section('content')
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card p-3">
                    <div class="card-body">
                        <div class="container">
                            <form action="{{ route('structure.missions.create') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="lieu">Titre de la mission</label>
                                    <input type="text" class="form-control @error('titre') is-invalid @enderror"
                                        id="titre" name="titre" value="{{ old('titre') }}" required maxlength="255">
                                    @error('titre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group mt-3">
                                    <label for="description">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" required>{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Lieu et Dates -->
                                <div class="row mt-3">
                                    <div class="form-group col-md-4">
                                        <label for="lieu">Lieu</label>
                                        <input type="text" class="form-control @error('lieu') is-invalid @enderror"
                                            id="lieu" name="lieu" value="{{ old('lieu') }}" required
                                            maxlength="255">
                                        @error('lieu')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="date_debut">Date de début</label>
                                        <input type="date" class="form-control @error('date_debut') is-invalid @enderror"
                                            id="date_debut" name="date_debut" value="{{ old('date_debut') }}" required>
                                        @error('date_debut')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="date_fin">Date de fin</label>
                                        <input type="date" class="form-control @error('date_fin') is-invalid @enderror"
                                            id="date_fin" name="date_fin" value="{{ old('date_fin') }}" required>
                                        @error('date_fin')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Effectif -->
                                <div class="form-group mt-3">
                                    <label for="effectif">Effectif</label>
                                    <input type="number" class="form-control @error('effectif') is-invalid @enderror"
                                        id="effectif" name="effectif" value="{{ old('effectif') }}" required>
                                    @error('effectif')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Conditions (Checkboxes) -->
                                <div class="row mt-3">
                                    <label for="catégories">Catégories</label>
                                    <div class="form-group">
                                        @foreach ($categories as $categorie)
                                            <div class="form-check mt-2">
                                                <input class="form-check-input @error('categories') is-invalid @enderror"
                                                    type="checkbox" id="condition_{{ $categorie->id }}" name="categories[]"
                                                    value="{{ $categorie->id }}">
                                                <label class="form-check-label"
                                                    for="condition_{{ $categorie->id }}">{{ $categorie->nom }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <label for="conditions">Conditions</label>
                                    <div class="form-group col-md-6">
                                        <div class="form-check mt-2">
                                            <input class="form-check-input @error('conditions') is-invalid @enderror"
                                                type="checkbox" id="condition1" name="options[]" value="Transport">
                                            <label class="form-check-label" for="condition1">Transport</label>
                                        </div>
                                        <div class="form-check mt-2">
                                            <input class="form-check-input @error('conditions') is-invalid @enderror"
                                                type="checkbox" id="condition2" name="options[]" value="Hébergement">
                                            <label class="form-check-label" for="condition2">Hébergement</label>
                                        </div>
                                        <div class="form-check mt-2">
                                            <input class="form-check-input @error('conditions') is-invalid @enderror"
                                                type="checkbox" id="condition3" name="options[]" value="Restauration">
                                            <label class="form-check-label" for="condition3">Restauration</label>
                                        </div>
                                        @error('conditions')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-6">
                                        <div class="form-check mt-2">
                                            <input class="form-check-input @error('conditions') is-invalid @enderror"
                                                type="checkbox" id="condition1" name="options[]" value="Allocation">
                                            <label class="form-check-label" for="condition1">Allocation</label>
                                        </div>
                                        <div class="form-check mt-2">
                                            <input class="form-check-input @error('conditions') is-invalid @enderror"
                                                type="checkbox" id="condition2" name="options[]"
                                                value="Matériels de travail">
                                            <label class="form-check-label" for="condition2">Matériels de travail</label>
                                        </div>
                                        <div class="form-check mt-2">
                                            <input class="form-check-input @error('conditions') is-invalid @enderror"
                                                type="checkbox" id="condition3" name="options[]" value="Assurance">
                                            <label class="form-check-label" for="condition3">Assurance (individuel
                                                accident, ou maladie, ou
                                                autre,…)</label>
                                        </div>
                                        @error('conditions')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>


                                <div class="row mt-3">
                                    <label for="conditions">Voulez-vous des personnes en situation d'handicape ? </label>
                                    <div class="form-group col-md-6">
                                        <div class="form-check mt-2">
                                            <input class="form-check-input @error('conditions') is-invalid @enderror"
                                                type="checkbox" id="condition1" name="types[]" value="Oui">
                                            <label class="form-check-label" for="condition1">Handicapé</label>
                                        </div>
                                        <div class="form-check mt-2">
                                            <input class="form-check-input @error('conditions') is-invalid @enderror"
                                                type="checkbox" id="condition2" name="types[]" value="Non">
                                            <label class="form-check-label" for="condition2">Non handicapé</label>
                                        </div>
                                        <div class="form-check mt-2">
                                            <input class="form-check-input @error('conditions') is-invalid @enderror"
                                                type="checkbox" id="condition3" name="types[]" value="Mixte">
                                            <label class="form-check-label" for="condition3">Mixte</label>
                                        </div>
                                        @error('conditions')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>


                                <div class="row mt-3">
                                    <label for="conditions">voulez-vous des personnes de sexe ?</label>
                                    <div class="form-group col-md-6">
                                        <div class="form-check mt-2">
                                            <input class="form-check-input @error('conditions') is-invalid @enderror"
                                                type="checkbox" id="condition1" name="sexe[]" value="Masculin">
                                            <label class="form-check-label" for="condition1">Masculin</label>
                                        </div>
                                        <div class="form-check mt-2">
                                            <input class="form-check-input @error('conditions') is-invalid @enderror"
                                                type="checkbox" id="condition2" name="sexe[]" value="Feminin">
                                            <label class="form-check-label" for="condition2">Féminin</label>
                                        </div>
                                        <div class="form-check mt-2">
                                            <input class="form-check-input @error('conditions') is-invalid @enderror"
                                                type="checkbox" id="condition3" name="sexe[]" value="Mix">
                                            <label class="form-check-label" for="condition3">Mixte</label>
                                        </div>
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
