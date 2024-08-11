<div class="w-100">

    <style>
        span {

            color: red;
        }
    </style>

    @if (!empty($successMessage))
        <div class="alert alert-success">
            {{ $successMessage }}
        </div>
    @endif

    <div class="stepwizard">
        <div class="stepwizard-row setup-panel">
            <div class="stepwizard-step">
                <a href="#step-1" type="button"
                    class="btn btn-circle btn-lg {{ $currentStep != 1 ? 'btn-default' : 'btn-success' }} ">1</a>
                <p>Info Personnel</p>
            </div>
            <div class="stepwizard-step">
                <a href="#step-2" type="button"
                    class="btn btn-circle {{ $currentStep != 2 ? 'btn-default' : 'btn-success' }}">2</a>
                <p>Info supplémentaire</p>
            </div>
            <div class="stepwizard-step">
                <a href="#step-3" type="button"
                    class="btn btn-circle {{ $currentStep != 3 ? 'btn-default' : 'btn-success' }}">3</a>
                <p>Info pièces administratives</p>
            </div>
            <div class="stepwizard-step">
                <a href="#step-4" type="button"
                    class="btn btn-circle {{ $currentStep != 4 ? 'btn-default' : 'btn-success' }}"
                    disabled="disabled">4</a>
                <p>Révision</p>
            </div>
        </div>
    </div>
    <br>

    <form wire:submit.prevent="submitForm" enctype="multipart/form-data">
        @csrf

        <!-- Step 1 -->
        @if ($currentStep == 1)
            <div class="step" id="step1">
                <div class="row">
                    <div class="col-md-6">
                        <label for="nom" class="form-label"><strong> Nom(s)</strong><span> *</span> </label>
                        <input type="text" wire:model="nom" class="form-control" id="nom"
                            placeholder="Saisissez votre nom">
                        @error('nom')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="prenoms" class="form-label"><strong>Prénom(s)</strong>  </strong><span> *</span></label>
                        <input type="text" wire:model="prenoms" class="form-control" id="prenoms"
                            placeholder="Saisissez votre prénom">
                        @error('prenoms')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-6">
                        <label for="age" class="form-label"><strong> Votre age</strong> </strong><span> *</span> </label>
                        <select type="text" wire:model="age" class="form-control"
                        id="inputAddress" required>
                        <option value="">Choisissez un age </option>
                        @for($i=14 ;$i<80 ;$i++)
                            <option value="{{ $i }}">{{ $i }} ans</option>
                        @endfor
                    </select>

                    <div x-data="{ age: @entangle('age') }">
                        <div x-show="age == 14" id="parentFields">
                            <br />
                            <div class="form-group">
                                <label for="parentName">Nom et prenom du garant </strong><span> *</span> </label>
                                <input type="text" wire:model="parentName" id="parentName" class="form-control" placeholder="Saisissez nom et prénom du garant" />
                            </div>
                            <br />
                            <div class="form-group">
                                <label for="parentSurname">Numéro de CNI du garant  </strong><span> *</span></label>
                                <input type="text" wire:model="cniparent" id="cniparent" class="form-control" placeholder="Saisissez numéro de CNI du garant" />
                            </div>
                            <br />
                            <div class="form-group">
                                <label for="parentSurname">Téléphone du garant </strong><span> *</span></label>
                                <input type="text" wire:model="télephoneparent" id="cniparent" class="form-control" placeholder="Saisissez téléphone du garant  " />
                            </div>

                        </div>
                    </div>
                    </div>


                    <div class="col-md-6">
                        <label for="lieu_naissance" class="form-label"> <strong>Lieu de naissance </strong><span> *</span> </strong></label>
                        <input type="text" wire:model="lieu_naissance" class="form-control" id="lieu_naissance"
                            placeholder="Saisissez votre lieu de naissance">
                        @error('lieu_naissance')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-6">
                        <label for="contact" class="form-label"><strong>Contact </strong> </strong><span> *</span> </label>
                        <input type="text" wire:model="contact" class="form-control" id="contact"
                            placeholder="Saisissez votre contact">
                        @error('contact')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <br>
                    <div class="col-md-4">
                        <label for="sexe" class="form-label"> <strong>Sexe </strong> </strong><span> *</span></label>
                        <div class="row">
                            <div class="col">
                                <input class="form-check-input" wire:model="sexe" type="radio" id="gridRadios1"
                                    value="Masculin" checked>
                                <label class="form-check-label" for="gridRadios1">
                                    Masculin
                                </label>
                            </div>
                            <div class="col">
                                <input class="form-check-input" wire:model="sexe" type="radio" id="gridRadios2"
                                    value="Feminin">
                                <label class="form-check-label" for="gridRadios2">
                                    Feminin
                                </label>
                            </div>
                        </div>
                        @error('sexe')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <br>
                <div class="col-12 text-center">
                    <button type="button" class="btn btn-success  btn-lg" wire:click="increaseStep">Suivant</button>
                </div>
            </div>
        @endif

        <!-- Step 2 -->
        @if ($currentStep == 2)
            <div class="step" id="step2">

                <div class="col-12">
                    <label for="password" class="form-label"> <strong>Email </strong> </strong><span> *</span> </label>
                    <input type="email" wire:model="email" class="form-control" id="password"
                        placeholder="Saisissez votre email" required>
                    @error('email')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>
                <br>
                <div class="col-12">
                    <h5 for="password" class="text-center"><strong>Lieu de residence</strong>  </strong><span> *</span></h5>
                    <div class="row  mt-3">
                        <div class="col-md-6">
                            <label for="inputAddress" class="form-label"><strong>Région </strong> </strong><span> *</span></label>
                            <select type="text" wire:model="region"
                                wire:change="updatelisteVille($event.target.value)" class="form-control"
                                id="inputAddress" required>
                                <option value="">Choisissez une région </option>

                                @foreach ($regions as $region)
                                    <option value="{{ $region->id }}">{{ $region->labelle }}</option>
                                @endforeach
                            </select>
                            @error('region')
                            <span class="error">{{ $message }}</span>
                        @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="inputAddress" class="form-label"> <strong> Ville</strong> </strong><span> *</span></label>
                            <select type="text" wire:model="ville" class="form-control" >
                                <option value="">Choisissez une ville </option>

                                @foreach ($cities as $city)
                                    <option value="{{$city->labelle}}">{{ $city->labelle}}</option>
                                @endforeach
                            </select>
                            @error('ville')
                            <span class="error">{{ $message }}</span>
                        @enderror
                        </div>
                    </div>
                </div>

                <div class="row  mt-3">
                    <div class="col-md-6">
                        <label for="password" class="form-label"><strong>Mot de passe </strong> </strong><span> *</span> </label>
                        <input type="password" wire:model="password" class="form-control" id="password"
                            placeholder="Saisissez votre mot de passe">
                        @error('password')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label"><strong>Confirmer mot de passe</strong> </strong><span> *</span>
                        </label>
                        <input type="password" wire:model="password_confirmation" class="form-control"
                            id="password_confirmation" placeholder="Confirmer votre mot de passe">
                        @error('password_confirmation')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="row  mt-3">
                    <div class="col-md-6">
                        <label for="email" class="form-label"><strong>Avez-vous la nationalité ivoirienne  ? </strong> </strong><span> *</span></label>

                        <div class="row">
                            <div class="col">
                                <input class="form-check-input" type="radio" wire:model="nationnalite"
                                    id="gridRadios3" value="Oui" checked>
                                <label class="form-check-label" for="gridRadios3">Oui</label>
                            </div>
                            <div class="col">
                                <input class="form-check-input" type="radio" wire:model="nationnalite"
                                    id="gridRadios4" value="Non">
                                <label class="form-check-label" for="gridRadios4">Non</label>

                            </div>

                        </div>
                        @error('nationnalite')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>


                    <div class="col-md-6">
                        <label for="handicap" class="form-label"><strong>Êtes-vous en situation de handicap ?</strong> <span class="error">(*)</span></label>
                        <div class="row">
                            <div class="col">
                                <input class="form-check-input" type="radio" wire:model="handicap" id="gridRadios3" value="Oui">
                                <label class="form-check-label" for="gridRadios3">Oui</label>
                            </div>
                            <div class="col">
                                <input class="form-check-input" type="radio" wire:model="handicap" id="gridRadios4" value="Non">
                                <label class="form-check-label" for="gridRadios4">Non</label>
                            </div>
                        </div>
                        @error('handicap')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div x-data="{ handicap: @entangle('handicap') }">
                        <div x-show="handicap === 'Oui'" id="parentFieldss">
                            <br />
                            <div class="col-md-6">
                                <label for="type_handicap" class="form-label"><strong>Type de handicap </strong> <span class="error">(*)</span></label>
                                <select wire:model="type_handicap" class="form-control">
                                    <option value="">Choisir un type de handicap </option>
                                    <option value="Handicap physique ou moteur">Handicap physique ou moteur </option>
                                    <option value="Handicap sensoriel">Handicap sensoriel</option>
                                    <option value="Handicap psychique ou mental">Handicap psychique ou mental </option>

                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <br>

                <div class="row">
                    <div class="col-12">
                        <label for="inputNanme4" class="form-label"><strong>Compétences </strong> </strong><span> *</span> </label>
                        @foreach ($categories as $categorie)
                        <div class="row mb-3">
                            <div class="col-sm-10 offset-sm-1">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="{{ $categorie->id }}" name="categories[]"
                                        wire:model="selectedCategories" id="categorie_{{ $categorie->id }}">
                                    <label class="form-check-label" for="categorie_{{ $categorie->id }}">
                                        {{ $categorie->nom }}
                                    </label>
                                </div>
                            </div>
                        </div>
                        @endforeach



                        <div class="col-md-12">
                            <label for="type_handicap" class="form-label"><strong>Situation professionnelle </strong> <span class="error">(*)</span></label>
                            <select wire:model="situation_pro" class="form-control">
                                <option value="">Choisir une situation proféssionnelle </option>
                                <option value="Elève">Elève </option>
                                <option value="Etudiant">Etudiant</option>
                                <option value="Travailleur">Travailleur </option>
                                <option value="Sans emploi"> Sans emploi </option>
                            </select>
                        </div>

                    </div>
                </div>

                <br>
                <div class="col-12 text-center">
                    <button type="button" class="btn btn-secondary" wire:click="decreaseStep">Précédent</button>
                    <button type="button" class="btn btn-success" wire:click="increaseStep">Suivant</button>
                </div>
            </div>
        @endif

        @if ($currentStep == 3)
            <div class="step" id="step2">
                <div class="row">
                    <div class="col-md-6">
                        <label for="inputAddress" class="form-label"><strong>Pièce d'identité </strong></label>
                        <select type="text" wire:model="piece" class="form-control" id="inputAddress">
                            <option value="">Choisissez une pièce </option>
                            <option value="CNI"> CNI </option>
                            <option value="Attestation d’identité">Attestation d’identité </option>
                            <option value="Extrait de Naissance">Extrait de Naissance </option>
                            <option value="Passport"> Passport </option>
                        </select>
                        @error('piece')
                        <span class="error">{{ $message }}</span>
                    @enderror
                    </div>


                    <div class="col-md-6">
                        <label for="inputAddress" class="form-label"><strong>Numero de pièce </strong> </label>
                        <input type="text" wire:model="num_piece" class="form-control" id="inputAddress"
                            placeholder="Saisissez le numéro votre piece">
                            @error('num_piece')
                            <span class="error">{{ $message }}</span>
                        @enderror
                        </div>

                </div>
                <div class="row">
                    <div class="col-md-6">

                        <label for="inputPiece" class="form-label"><strong>Télecharger votre pièce </strong>
                        </label>
                        <input type="file" wire:model="piece_joint" class="form-control" id="inputPiece"
                            placeholder="">
                            @error('piece_joint')
                    <span class="error">{{ $message }}</span>
                @enderror

                    </div>

                    <div class="col-md-6">
                        <label for="inputCV" class="form-label"><strong>Télecharger votre CV</strong> </label>
                        <input type="file" wire:model="CV" class="form-control" id="inputCV"
                            placeholder="">
                            @error('CV')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>


                <br>
                <div class="col-12 text-center">
                    <button type="button" class="btn btn-secondary" wire:click="decreaseStep">Précédent</button>
                    <button type="button" class="btn btn-success" wire:click="increaseStep">Suivant</button>
                </div>
            </div>
        @endif

        <!-- Step 3 -->
        @if ($currentStep == 4)
            <div class="step" id="step3">
                <div class="col-12">
                    <h5 for="password" class="text-center"><strong>Verifier les informations</strong> </h5>
                    <div class="table">
                        <table class="table">
                            <tbody>

                                <tr>
                                    <td><strong>Nom(s) :</strong></td>
                                    <td>
                                        {{ $nom }}
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Prénom(s) :</strong></td>
                                    <td>
                                        {{ $prenoms }}
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong> Age :</strong></td>
                                    <td>
                                        {{ $age }}
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Lieu de naissance :</strong></td>
                                    <td>
                                        {{ $lieu_naissance }}
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Sexe :</strong></td>
                                    <td>
                                        {{ $sexe }}
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Email :</strong></td>
                                    <td>
                                        {{ $email }}
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Contact :</strong></td>
                                    <td>
                                        {{ $contact }}
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Lieu de résidence :</strong></td>
                                    <td>
                                        @foreach ($regions as $regions)
                                            @if ($region==$regions->id)
                                                {{ $regions->labelle }}/ {{ $ville }}
                                            @endif
                                        @endforeach
                                    </td>
                                </tr>

                                <tr>
                                    <td><strong>Handicapé ? :</strong></td>
                                    <td>
                                        {{ $handicap }}
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Catégories de compétences :</strong></td>
                                    <td>
                                        <ul>
                                        @foreach ($categories as $cat)
                                            @foreach ($selectedCategories as $categorie)
                                                @if ($cat->id==$categorie)
                                                    <li>{{$cat->nom}}</li>
                                                @endif
                                            @endforeach
                                        @endforeach

                                        </ul>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
                <br>
                <div class="col-12 text-center">
                    <button type="button" class="btn btn-secondary" wire:click="decreaseStep">Précédent</button>
                    <button type="submit" class="btn btn-success">Envoyer</button>
                </div>
            </div>
        @endif
    </form>
</div>

<script src="{{asset('assets/js/flowbite.js')}}"></script>


