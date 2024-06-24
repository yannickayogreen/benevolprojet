<div class="w-100">

    <style>

        span{

        color: red;
        }

        </style>

    @if(!empty($successMessage))
    <div class="alert alert-success">
       {{ $successMessage }}
    </div>
    @endif

    <div class="stepwizard">
        <div class="stepwizard-row setup-panel">
            <div class="stepwizard-step">
                <a href="#step-1" type="button" class="btn btn-circle {{ $currentStep != 1 ? 'btn-default' : 'btn-success' }}">1</a>
                <p>Info Personnel</p>
            </div>
            <div class="stepwizard-step">
                <a href="#step-2" type="button" class="btn btn-circle {{ $currentStep != 2 ? 'btn-default' : 'btn-success' }}">2</a>
                <p>Info supplémentaire</p>
            </div>
            <div class="stepwizard-step">
                <a href="#step-3" type="button" class="btn btn-circle {{ $currentStep != 3 ? 'btn-default' : 'btn-success' }}">3</a>
                <p>Info compétences</p>
            </div>
            <div class="stepwizard-step">
                <a href="#step-4" type="button" class="btn btn-circle {{ $currentStep != 4 ? 'btn-default' : 'btn-success' }}" disabled="disabled">4</a>
                <p>Révision</p>
            </div>
        </div>
    </div>
<br>

    <form wire:submit.prevent="submitForm">
        @csrf

        <!-- Step 1 -->
        @if($currentStep == 1)
            <div class="step" id="step1">
                <div class="row">
                <div class="col-md-6">
                    <label for="nom" class="form-label">Nom </label>
                    <input type="text" wire:model="nom" class="form-control" id="nom" placeholder="Entrer votre nom" required>
                    @error('nom') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="col-md-6">
                    <label for="prenoms" class="form-label">Prénom </label>
                    <input type="text" wire:model="prenoms" class="form-control" id="prenoms" placeholder="Entrer votre prénom" required>
                    @error('prenoms') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>
            <br>
                <div class="row">
                <div class="col-md-6">
                    <label for="date_naissance" class="form-label">Date de naissance </label>
                    <input type="date" wire:model="date_naissance" class="form-control" id="contact" placeholder="Entrer votre date de naissance" required>
                    @error('date_naissance') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="col-md-6">
                    <label for="lieu_naissance" class="form-label">Lieu de naissance</label>
                    <input type="text" wire:model="lieu_naissance" class="form-control" id="lieu_naissance" placeholder="Entrer votre lieu de naissance" required>
                    @error('lieu_naissance') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>
            <br>
            <div class="row">
            <div class="col-md-6">
                <label for="contact" class="form-label">Contact</label>
                <input type="text" wire:model="contact" class="form-control" id="contact" placeholder="Entrer votre contact" required>
                @error('contact') <span  class="error">{{ $message }}</span> @enderror
            </div>

            <br>
                <div class="col-md-4">
                    <label for="sexe" class="form-label">Sexe</label>
                    <div class="row">
                        <div class="col">
                          <input class="form-check-input" wire:model="sexe" type="radio"  id="gridRadios1" value="Masculin" checked>
                          <label class="form-check-label" for="gridRadios1">
                            Masculin
                          </label>
                        </div>
                        <div class="col">
                          <input class="form-check-input" wire:model="sexe" type="radio"  id="gridRadios2" value="Feminin"  >
                          <label class="form-check-label" for="gridRadios2">
                            Feminin
                          </label>
                        </div>
                      </div>
                      @error('sexe') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>

                <br>
                <div class="col-12 text-center">
                    <button type="button" class="btn btn-success  btn-lg" wire:click="increaseStep">Suivant</button>
                </div>
            </div>
        @endif

        <!-- Step 2 -->
        @if($currentStep == 2)
            <div class="step" id="step2">

                <div class="col-12">
                    <label for="password" class="form-label">Email </label>
                    <input type="password" wire:model="email" class="form-control" id="password" placeholder="Entrer votre mot de passe">
                    @error('email') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="col-12">
                        <label for="password" class="form-label">Lieu de residence </label>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="inputAddress" class="form-label">Région</label>
                                <select type="text" wire:model="region"class="form-control" id="inputAddress" required>
                                  <selected value="" >Choisir une région </selected>
                                     @foreach($regions as $region)
                                         <option value="{{ $region->id }}">{{ $region->labelle }}</option>
                                        @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="inputAddress" class="form-label">Ville</label>
                                <select type="text" wire:model="ville"class="form-control" id="inputAddress" required>
                                  <selected value="" >Choisir une ville </selected>
                                  @foreach($cities as $city)
                                  <option value="{{ $city->id }}">{{ $city->labelle }}</option>
                              @endforeach
                                </select>
                            </div>
                          </div>
                        </div>
                <div class="row">
                    <div class="col-md-6">
                        <label for="password" class="form-label">Mot de passe </label>
                        <input type="password" wire:model="password" class="form-control" id="password" placeholder="Entrer votre mot de passe">
                        @error('password') <span class="error">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label">Confirmer mot de passe </label>
                        <input type="password" wire:model="password_confirmation" class="form-control" id="password_confirmation" placeholder="Confirmer votre mot de passe">
                        @error('password_confirmation') <span class="error">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="row">
                <div class="col-md-6">
                    <label for="email" class="form-label">Etes-vous ivoirien ?</label>

                    <div class="row">
                        <div class="col">
                            <input class="form-check-input" type="radio" wire:model="nationnalite" id="gridRadios3" value="Oui" checked>
                            <label class="form-check-label" for="gridRadios3">Oui</label>
                        </div>
                        <div class="col">
                            <input class="form-check-input" type="radio" wire:model="nationnalite" id="gridRadios4" value="Non">
                            <label class="form-check-label" for="gridRadios4">Non</label>

                        </div>

                      </div>
                    @error('nationalite') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Etes-vous handicapé ?  </label>
                    <div class="row">
                        <div class="col">
                            <input class="form-check-input" type="radio" wire:model="handicap" id="gridRadios3" value="Oui"  checked>
                            <label class="form-check-label" for="gridRadios3">Oui</label>
                        </div>
                        <div class="col">
                            <input class="form-check-input" type="radio" wire:model="handicap" id="gridRadios4" value="Non">
                            <label class="form-check-label" for="gridRadios4">Non</label>

                        </div>

                      </div>
                    @error('nationalite') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>
            <br>

            <div class="row">
                <div class="col-12">
                    <label for="inputNanme4" class="form-label">Compétences </label>
                    @foreach ($categories as $categorie)


                    <div class="row mb-3 ">

                        <div class="col-sm-10 offset-sm-1">
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="{{$categorie->id}}" wire:model="competences"  id="gridCheck1">
                            <label class="form-check-label" for="gridCheck1">
                                {{$categorie->nom}}
                            </label>
                          </div>
                        </div>
                      </div>
                    @endforeach


                  </div>
            </div>

            <br>
                <div class="col-12 text-center">
                    <button type="button" class="btn btn-secondary" wire:click="decreaseStep">Précédent</button>
                    <button type="button" class="btn btn-success" wire:click="increaseStep">Suivant</button>
                </div>
            </div>
        @endif

        @if($currentStep == 3)
        <div class="step" id="step2">
        <div class="row">
            <div class="col-md-6">
                <label for="inputAddress" class="form-label">Pièce fournie</label>
                <select type="text" wire:model="piece"class="form-control" id="inputAddress" required>
                  <selected value="" >Choisir une pièce </selected>
                  <option value="CNI"> CNI </option>
                  <option value="Attestation d’identité" >Attestation d’identité </option>
                  <option value="Extrait de Naissance" >Extrait de Naissance </option>
                  <option value="Passport"> Passport </option>
                </select>
            </div>

            <div class="col-md-6">
                <label for="inputAddress"  class="form-label">Numero de pièce </label>
                <input type="text" wire:model="num_piece"  class="form-control" id="inputAddress" placeholder="Entrez le numéro votre piece" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">

                <label for="inputAddress"  class="form-label">Télecharger votre pièce </label>
                <input type="file" wire:model="num_piece"  class="form-control" id="inputAddress" placeholder="Entrez le numéro votre piece" required>

            </div>

            <div class="col-md-6">
                <label for="inputAddress"  class="form-label">Télecharger votre CV </label>
                <input type="file" wire:model="num_piece"  class="form-control" id="inputAddress" placeholder="Entrez le numéro votre piece" required>

            </div>
        </div>

            <div class="col-12">
                <label for="password" class="form-label">Mot de passe </label>
                <input type="password" wire:model="password" class="form-control" id="password" placeholder="Entrer votre mot de passe">
                @error('password') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="col-12">
                <label for="password_confirmation" class="form-label">Confirmer mot de passe </label>
                <input type="password" wire:model="password_confirmation" class="form-control" id="password_confirmation" placeholder="Confirmer votre mot de passe">
                @error('password_confirmation') <span class="error">{{ $message }}</span> @enderror
            </div>
        <br>
            <div class="col-12 text-center">
                <button type="button" class="btn btn-secondary" wire:click="decreaseStep">Précédent</button>
                <button type="button" class="btn btn-success" wire:click="increaseStep">Suivant</button>
            </div>
        </div>
    @endif

        <!-- Step 3 -->
        @if($currentStep == 4)
            <div class="step" id="step3">
                <div class="col-12">
                    <h5>Réviser vos informations</h5>
                    <p><strong>Nom :</strong> {{ $nom }}</p>
                    <p><strong>Prénom :</strong> {{ $prenoms }}</p>
                    <p><strong>Email :</strong> {{ $email }}</p>
                    <p><strong>Contact :</strong> {{ $contact }}</p>
                    <p><strong>Lieu de résidence :</strong> {{ $lieu_residence }}</p>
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

<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
