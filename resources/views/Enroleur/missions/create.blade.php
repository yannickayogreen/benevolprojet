@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des Enroleur")
@section('bigTitle', 'Gestion des missions')
@section('title2', 'Proposez votre mission')
@section('content')
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card p-3">
                    <div class="card-body">
                        <div class="container">
                            <form action="{{ route('enroleur.missions.create') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="lieu"><strong>Titre de la mission </strong></label>
                                    <input type="text" class="form-control @error('titre') is-invalid @enderror"
                                        id="titre" name="titre" value="{{ old('titre') }}" required maxlength="255">
                                    @error('titre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group mt-3">
                                    <label for="description"><strong>Description </strong></label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" required>{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Lieu et Dates -->
                                <div class="row mt-3">
                                    <div class="form-group col-md-4">
                                        <label for="lieu"><strong>Lieu </strong></label>
                                        <input type="text" class="form-control @error('lieu') is-invalid @enderror"
                                            id="lieu" name="lieu" value="{{ old('lieu') }}" required
                                            maxlength="255">
                                        @error('lieu')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="date_debut"><strong>Date de début </strong></label>
                                        <input type="date" class="form-control @error('date_debut') is-invalid @enderror"
                                            id="date_debut" name="date_debut" value="{{ old('date_debut') }}" required>
                                        @error('date_debut')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="date_fin"> <strong>Date de fin </strong></label>
                                        <input type="date" class="form-control @error('date_fin') is-invalid @enderror"
                                            id="date_fin" name="date_fin" value="{{ old('date_fin') }}" required>
                                        @error('date_fin')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Effectif -->
                                <div class="form-group mt-3">
                                    <label for="effectif"> <strong>Effectif souhaité </strong></label>
                                    <input type="number" class="form-control @error('effectif') is-invalid @enderror"
                                        id="effectif" name="effectif" value="{{ old('effectif') }}" required>
                                    @error('effectif')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Conditions (Checkboxes) -->
                                <div class="row mt-3">
                                    <label for="catégories"> <strong>Domaines de compétences </strong> </label>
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
                                    <label for="conditions"><strong>Conditions </strong></label>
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
                                <br>

                                <div class="row">
                                    <div class="col-md-6">
                                    <label for="conditions"><strong>Voulez-vous des personnes en situation d'handicap ?</strong> </label>

                                        <select type="text" name="types" class="form-control"
                                            id="inputAddress" >
                                            <option value=""> Choisir un type </option>
                                                <option value="Oui">Handicapé(e)</option>
                                                <option value="Non">Non-handicapé(e)</option>
                                                <option value="Mixte">Mixte</option>
                                              </select>


                                        @error('conditions')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>




                                <div class="col-md-6">
                                    <label for="conditions"><strong>Voulez-vous (uniquement) des personnes de sexe ? </strong></label>

                                        <select type="text" name="sexe" class="form-control"
                                            id="inputAddress" >
                                            <option value=""> Choisir un sexe </option>
                                                <option value="Masculin">Masculin</option>
                                                <option value="Feminin">Féminin</option>
                                                <option value="Mixte">Mixte</option>
                                              </select>

                                        @error('conditions')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>


                                </div>

                                <br>
                                    <h5 class="text-center" > <strong> Spécification de la mission </strong> </h5>


                                    <label for="conditions"><strong>Tous les âges  ?</strong></label>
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

                                    <label for="conditions"><strong>Limite d'âge ? </strong></label>
                                    <br>
                                    <div class="row">
                                    <div class="col">
                                        <div class="form-check mt-2">
                                            <h6 class="text-center" >De </h6>
                                            <select type="text" name="age_debut" class="form-control"
                                            id="inputAddress" >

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
                                            id="inputAddress" >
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
                            <label for="conditions"><strong>Niveau scolaire quelconque  ? </strong></label>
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
                                            id="inputAddress" >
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
                                    <div class="col">
                                        <div class="form-check mt-2">
                                            <h6 class="text-center" >à</h6>
                                            <select type="text" name="niveau_fin" class="form-control"
                                            id="inputAddress" >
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
                            </div>
                                <br>

                                <div class="row">
                                    <label for="conditions"><strong>Situation professionnelle </strong></label>
                                    <div class="form-group col-md-6">
                                        <div class="form-check mt-2">
                                            <input class="form-check-input @error('conditions') is-invalid @enderror"
                                                type="checkbox" id="condition1" name="situation_pro[]" value="Eleve">
                                            <label class="form-check-label" for="condition1">Elève</label>
                                        </div>
                                        <div class="form-check mt-2">
                                            <input class="form-check-input @error('conditions') is-invalid @enderror"
                                                type="checkbox" id="condition2" name="situation_pro[]" value="Etudiant">
                                            <label class="form-check-label" for="condition2">Etudiant</label>
                                        </div>

                                        <div class="form-check mt-2">
                                            <input class="form-check-input @error('conditions') is-invalid @enderror"
                                                type="checkbox" id="condition3" name="situation_pro[]" value="Travailleur">
                                            <label class="form-check-label" for="condition3">Travailleur</label>
                                        </div>
                                        @error('conditions')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-6">
                                        <div class="form-check mt-2">
                                            <input class="form-check-input @error('conditions') is-invalid @enderror"
                                                type="checkbox" id="condition1" name="situation_pro[]" value="Sans emploi">
                                            <label class="form-check-label" for="condition1">Sans emploi</label>
                                        </div>

                                        @error('conditions')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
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
