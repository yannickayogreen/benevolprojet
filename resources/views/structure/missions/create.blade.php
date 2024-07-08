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
                                    <label for="effectif">Effectif souhaité</label>
                                    <input type="number" class="form-control @error('effectif') is-invalid @enderror"
                                        id="effectif" name="effectif" value="{{ old('effectif') }}" required>
                                    @error('effectif')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Conditions (Checkboxes) -->
                                <div class="row mt-3">
                                    <label for="catégories">Domaines de compétences </label>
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
                                            <label class="form-check-label" for="condition1">Handicapé(e)</label>
                                        </div>
                                        <div class="form-check mt-2">
                                            <input class="form-check-input @error('conditions') is-invalid @enderror"
                                                type="checkbox" id="condition2" name="types[]" value="Non">
                                            <label class="form-check-label" for="condition2">Non-handicapé(e)</label>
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
                                    <label for="conditions">Voulez-vous (uniquement) des personnes de sexe ?</label>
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
                                                type="checkbox" id="condition3" name="sexe[]" value="Mixte">
                                            <label class="form-check-label" for="condition3">Mixte</label>
                                        </div>
                                        @error('conditions')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>


                                    <h5 class="text-center" > <strong> Spécification de la mission </strong> </h5>


                                    <label for="conditions">Tous les âges  ?</label>
                                    <br>

                                    <div class="row">
                                        <br>
                                        <div class="col">
                                            <input class="form-check-input @error('conditions') is-invalid @enderror"
                                                type="radio" id="conditionOui" name="specification_age" value="oui" checked>
                                            <label class="form-check-label" for="conditionOui">Oui</label>
                                        </div>
                                        <div class="col">
                                            <input class="form-check-input @error('conditions') is-invalid @enderror"
                                                type="radio" id="conditionNon" name="specification_age" value="non">
                                            <label class="form-check-label" for="conditionNon">Non</label>
                                        </div>
                                </div>


                                <br>
                                <div id="conditionalDiv" style="display: none;">

                                    <label for="conditions">Limite d'âge ?</label>
                                    <br>
                                    <div class="row">
                                    <div class="col">
                                        <div class="form-check mt-2">
                                            <h6 class="text-center" >De </h6>
                                            <select type="text" name="age_debut" class="form-control"
                                            id="inputAddress" required>

                                            <option value=""> Choisir un âge </option>
                                            @for($i=14 ;$i<80 ;$i++)
                                                <option value="{{ $i }}">{{ $i }} ans</option>
                                            @endfor
                                        </select>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-check mt-2">
                                            <h6 class="text-center" >à</h6>
                                            <select type="text" name="age_fin" class="form-control"
                                            id="inputAddress" required>
                                            <option value=""> Choisir un âge </option>
                                            @for($i=14 ;$i<80 ;$i++)
                                                <option value="{{ $i }}">{{ $i }} ans</option>
                                            @endfor
                                        </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <label for="conditions">Niveau scolaire quelconque  ?</label>
                                    <br>

                                    <div class="row">
                                        <br>
                                        <div class="col">
                                            <input class="form-check-input @error('conditions') is-invalid @enderror"
                                                type="radio" id="scolaireOui" name="scolaireOui" value="oui" checked>
                                            <label class="form-check-label" for="conditionOui">Oui</label>
                                        </div>
                                        <div class="col">
                                            <input class="form-check-input @error('conditions') is-invalid @enderror"
                                                type="radio" id="scolaireNon" name="scolaireOui" value="non">
                                            <label class="form-check-label" for="conditionNon">Non</label>
                                        </div>
                                </div>
                                <br>
                                <div id="scolaireid" style="display: none;">

                                    <label for="conditions">Limite de niveau ?</label>
                                    <br>
                                    <div class="row">
                                    <div class="col">
                                        <div class="form-check mt-2">
                                            <h6 class="text-center" >De </h6>
                                            <select type="text" name="niveau_debut" class="form-control"
                                            id="inputAddress" required>
                                            <option value=""> Choisir un niveau </option>
                                                <option value="Cours preparatoire">Cours preparatoires</option>
                                                <option value="Cours élémentaires">Cours élémentaires</option>
                                                <option value="Cours moyens">Cours moyens</option>
                                                <option value="Secondaire prémier cycle">Secondaire prémier cycle</option>
                                                <option value="Secondaire sécond cycle">Secondaire sécond cycle</option>
                                                <option value="Université et grande école">Université et grande école</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-check mt-2">
                                            <h6 class="text-center" >à</h6>
                                            <select type="text" name="niveau_fin" class="form-control"
                                            id="inputAddress" required>
                                            <option value=""> Choisir un niveau </option>
                                                <option value="Cours preparatoire">Cours preparatoires (CP1 - CP2)</option>
                                                <option value="Cours élémentaires">Cours élémentaires (CE1 - CE2)</option>
                                                <option value="Cours moyens">Cours moyens (CM1-CM2)</option>
                                                <option value="Secondaire prémier cycle">Secondaire prémier cycle (6ème - 3ème)</option>
                                                <option value="Secondaire sécond cycle">Secondaire sécond cycle (2nde - Terminale)</option>
                                                <option value="Université et grande école">Université et grande école (1ère année - Doctorat)</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <br>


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

    <script>


        document.addEventListener('DOMContentLoaded', function () {
            const conditionOui = document.getElementById('scolaireOui');
            const conditionNon = document.getElementById('scolaireNon');
            const conditionalDiv = document.getElementById('scolaireid');

            function toggleConditionalDiv() {
                if (conditionNon.checked) {
                    conditionalDiv.style.display = 'block';
                } else {
                    conditionalDiv.style.display = 'none';
                }
            }

            // Ajouter des écouteurs d'événements aux boutons radio
            conditionOui.addEventListener('change', toggleConditionalDiv);
            conditionNon.addEventListener('change', toggleConditionalDiv);

            // Appeler la fonction pour régler l'état initial
            toggleConditionalDiv();
        });

        document.addEventListener('DOMContentLoaded', function () {
            const conditionOui = document.getElementById('conditionOui');
            const conditionNon = document.getElementById('conditionNon');
            const conditionalDiv = document.getElementById('conditionalDiv');

            function toggleConditionalDiv() {
                if (conditionNon.checked) {
                    conditionalDiv.style.display = 'block';
                } else {
                    conditionalDiv.style.display = 'none';
                }
            }

            // Ajouter des écouteurs d'événements aux boutons radio
            conditionOui.addEventListener('change', toggleConditionalDiv);
            conditionNon.addEventListener('change', toggleConditionalDiv);

            // Appeler la fonction pour régler l'état initial
            toggleConditionalDiv();
        });
    </script>

@endsection
