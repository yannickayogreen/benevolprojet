    <div class="w-100">
        <style>
            .error {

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
                    <p>Info structure</p>
                </div>
                <div class="stepwizard-step">
                    <a href="#step-2" type="button"
                        class="btn btn-circle {{ $currentStep != 2 ? 'btn-default' : 'btn-success' }}">2</a>
                    <p>Info administrateur</p>
                </div>

                <div class="stepwizard-step">
                    <a href="#step-4" type="button"
                        class="btn btn-circle {{ $currentStep != 3 ? 'btn-default' : 'btn-success' }}"
                        disabled="disabled">3</a>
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
                            <label for="nom" class="form-label"><strong> Nom </strong> </label>
                            <input type="text" wire:model="nomstructure" class="form-control" id="nom"
                                placeholder="Entrer le nom de la structure">
                            @error('nomstructure')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="prenoms" class="form-label"><strong>Contact  </strong> </label>
                            <input type="number" wire:model="contactstructure" class="form-control" id="prenoms"
                                placeholder="Entrer le contact de la structure">
                            @error('contactstructure')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-6">
                            <label for="date_naissance" class="form-label"><strong>Lien du site</strong> </label>
                            <input type="text" wire:model="lien" class="form-control" id="contact"
                                placeholder="Entrer le lien du site">
                            @error('lien')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="domaine" class="form-label"> <strong>Domaine de travail </strong></label>
                            <input type="text" wire:model="domaine" class="form-control" id="lieu_naissance"
                                placeholder="Entrer le nom d' un domaine">
                            @error('domaine')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <br>
                    <div class="row">


                            <div class="col-md-12">
                                <label for="constitution_officiel" class="form-label"><strong>Document de constitution officiel de l'organisation </strong></label>
                                <input type="file" wire:model="constitution_officiel" class="form-control" id="contact"
                                    placeholder="Entrer votre contact">
                                @error('constitution_officiel')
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

                    <div class="row">
                        <div class="col-md-6">
                            <label for="nom" class="form-label"><strong> Nom</strong> </label>
                            <input type="text" wire:model="nom" class="form-control" id="nom"
                                placeholder="Entrer votre nom">
                            @error('nom')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="prenoms" class="form-label"><strong>Prénom </strong> </label>
                            <input type="text" wire:model="prenoms" class="form-control" id="prenoms"
                                placeholder="Entrer votre prénom">
                            @error('prenoms')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-6">
                            <label for="age" class="form-label"><strong>L'age</strong> </label>
                            <select type="text" wire:model="age" class="form-control"
                            id="inputAddress" required>
                            <option value=""> Choisir un age </option>
                            @for($i=14 ;$i<80 ;$i++)
                                <option value="{{ $i }}">{{ $i }} ans</option>
                            @endfor
                        </select>
                    </div>
                        <div class="col-md-6">
                            <label for="lieu_naissance" class="form-label"> <strong>Lieu de naissance </strong></label>
                            <input type="text" wire:model="lieu_naissance" class="form-control" id="lieu_naissance"
                                placeholder="Entrer votre lieu de naissance">
                            @error('lieu_naissance')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <br>
                    <div class="row">
                        <div class="col-md-6">
                            <label for="contact" class="form-label"><strong>Contact </strong></label>
                            <input type="text" wire:model="contact" class="form-control" id="contact"
                                placeholder="Entrer votre contact">
                            @error('contact')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="sexe" class="form-label"> <strong>Sexe </strong></label>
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

                        <br>
                        <div class="row  mt-3">
                            <div class="col-md-12">
                                <label for="password" class="form-label"><strong>Entrer votre l'email </strong></label>
                                <input type="email" wire:model="email" class="form-control" id="password"
                                    placeholder="Entrer votre mot de passe">
                                @error('email')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row  mt-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label"><strong>Mot de passe </strong></label>
                                <input type="password" wire:model="password" class="form-control" id="password"
                                    placeholder="Entrer votre mot de passe">
                                @error('password')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label"><strong>Confirmer mot de passe</strong>
                                </label>
                                <input type="password" wire:model="password_confirmation" class="form-control"
                                    id="password_confirmation" placeholder="Confirmer votre mot de passe">
                                @error('password_confirmation')
                                    <span class="error">{{ $message }}</span>
                                @enderror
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
                <div class="step" id="step3">
                    <div class="col-12">

                        <div class="table">
                            <br>
                            <h5 for="password" class="text-center"><strong>Information de la structure</strong> </h5>
                            <br>
                            <table class="table">

                                <tbody>

                                    <tr>
                                        <td><strong>Nom de la structure :</strong></td>
                                        <td>
                                            {{ $nomstructure }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Lien du site de la structure :</strong></td>
                                        <td>
                                            {{ $lien }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Domaine d'étude:</strong></td>
                                        <td>
                                            {{ $domaine }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Contact de la structure :</strong></td>
                                        <td>
                                            {{ $contactstructure }}
                                        </td>
                                    </tr>

                                </tbody>
                            </table>
                                    <br>

                                    <h5 for="password" class="text-center"><strong>Information de l'administrateur</strong> </h5>
                                    <br>
                                    <table class="table">

                                        <tbody>
                                    <tr>
                                        <td><strong>Nom :</strong></td>
                                        <td>
                                            {{ $nom }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Prénom :</strong></td>
                                        <td>
                                            {{ $prenoms }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Date de naissance :</strong></td>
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

</div>
