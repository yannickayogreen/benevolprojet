@extends('layout.masterlogin')
@section('content')

<main>
    <div class="w-100">

      <section class="section register d-flex f align-items-center justify-content-center ">
        <div class="w-100">
            <div class="row">
            <div class="navbar navbar-expand-lg " style="background-color: white">
                <div class="container">
                    <a class="navbar-brand" href="#">
                        <img src="{{ asset('assets/img/logo1.png') }}" alt="Logo" style="height: 60px;">
                    </a>

                    <div class="justify-content-end" id="navbarNav">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a class="btn btn-success" href="/login">Se connecter</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <br>
            <br>
          <div class="row justify-content-center">

            <div class="col-lg-12 col-md-6 d-flex flex-column align-items-center justify-content-center">
    <main>
        <div class="container">
            <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-8 col-md-6 d-flex flex-column align-items-center justify-content-center">

                            <div class="d-flex justify-content-center py-4">
                                <a href="index.html" class="logo d-flex align-items-center w-auto">
                                    <img src="assets/img/logo.png" alt="">
                                    <span class="d-none d-lg-block">EbuGroup</span>
                                </a>
                            </div><!-- End Logo -->

                            <div class="card mb-3">

                                <div class="card-body">

                                    <div class="pt-4 pb-2">
                                        <h5 class="card-title text-center pb-0 fs-4">Création de compte </h5>
                                        <p class="text-center small">veuillez entrer vos informations </p>
                                    </div>

                                    <div id="success-alert">
                                        @if (Session('success'))
                                            <div class="alert alert-success text-center alert-dismissible fade show"
                                                role="alert">
                                                <i class="bi bi-check-circle me-1"></i>
                                                {{ session('success') }}
                                            </div>
                                        @endif

                                        @if (Session('errors'))
                                            <div class="alert alert-danger text-center alert-dismissible fade show"
                                                role="alert">
                                                <i class="bi bi-exclamation-octagon me-1"></i>
                                                {{ session('errors') }}
                                            </div>
                                        @endif
                                    </div>

                                    <form action="{{ route('inscription') }}" method="post" class="row g-3">
                                        @csrf
                                        <div class="col-12">
                                            <label for="inputNom" class="form-label">Nom</label>
                                            <input type="text" name="nom"
                                                class="form-control @error('nom') is-invalid @enderror" id="inputNom"
                                                placeholder="Entrer votre nom" value="{{ old('nom') }}">
                                            @error('nom')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-12">
                                            <label for="inputPrenoms" class="form-label">Prénom</label>
                                            <input type="text" name="prenoms"
                                                class="form-control @error('prenoms') is-invalid @enderror"
                                                id="inputPrenoms" placeholder="Entrer votre prénom"
                                                value="{{ old('prenoms') }}">
                                            @error('prenoms')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-12">
                                            <label for="inputContact" class="form-label">Contact</label>
                                            <input type="text" name="contact"
                                                class="form-control @error('contact') is-invalid @enderror"
                                                id="inputContact" placeholder="Entrer votre numéro de téléphone"
                                                value="{{ old('contact') }}">
                                            @error('contact')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-12">
                                            <label for="inputLieuResidence" class="form-label">Lieu de résidence</label>
                                            <input type="text" name="lieu_residence"
                                                class="form-control @error('lieu_residence') is-invalid @enderror"
                                                id="inputLieuResidence" placeholder="Entrer votre lieu de résidence"
                                                value="{{ old('lieu_residence') }}">
                                            @error('lieu_residence')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-12">
                                            <label for="inputEmail" class="form-label">Email</label>
                                            <input type="email" name="email"
                                                class="form-control @error('email') is-invalid @enderror" id="inputEmail"
                                                placeholder="Entrer l'adresse email" value="{{ old('email') }}">
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-12">
                                            <label for="inputPassword" class="form-label">Mot de passe</label>
                                            <input type="password" name="password"
                                                class="form-control @error('password') is-invalid @enderror"
                                                id="inputPassword" placeholder="Entrer votre mot de passe">
                                            @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-12">
                                            <label for="inputPasswordConfirmation" class="form-label">Confirmer mot de
                                                passe</label>
                                            <input type="password" name="password_confirmation" class="form-control"
                                                id="inputPasswordConfirmation" placeholder="Confirmer votre mot de passe">
                                        </div>
                                        <div class="col-12">
                                            <label for="inputDateNaissance" class="form-label">Date de naissance</label>
                                            <input type="date" name="date_naissance"
                                                class="form-control @error('date_naissance') is-invalid @enderror"
                                                id="inputDateNaissance" value="{{ old('date_naissance') }}">
                                            @error('date_naissance')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-12">
                                            <label for="inputLieuNaissance" class="form-label">Lieu de naissance</label>
                                            <input type="text" name="lieu_naissance"
                                                class="form-control @error('lieu_naissance') is-invalid @enderror"
                                                id="inputLieuNaissance" placeholder="Entrer votre lieu de naissance"
                                                value="{{ old('lieu_naissance') }}">
                                            @error('lieu_naissance')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-12">
                                            <label for="inputCompetences" class="form-label">Compétences</label>
                                            @foreach ($categories as $categorie)
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="{{ $categorie->id }}" name="categories[]"
                                                        id="categorie{{ $categorie->id }}"
                                                        {{ in_array($categorie->id, old('categories', [])) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="categorie{{ $categorie->id }}">
                                                        {{ $categorie->nom }}
                                                    </label>
                                                </div>
                                            @endforeach
                                            @error('categories')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-12">
                                            <label for="inputSexe" class="form-label">Sexe</label>
                                            <div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="sexe"
                                                        id="sexeMasculin" value="Masculin"
                                                        {{ old('sexe') == 'Masculin' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="sexeMasculin">Masculin</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="sexe"
                                                        id="sexeFeminin" value="Feminin"
                                                        {{ old('sexe') == 'Feminin' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="sexeFeminin">Feminin</label>
                                                </div>
                                            </div>
                                            @error('sexe')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-12">
                                            <label for="inputNationalite" class="form-label">Êtes-vous ivoirien ?</label>
                                            <div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="nationalite"
                                                        id="nationaliteOui" value="Oui"
                                                        {{ old('nationalite') == 'Oui' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="nationaliteOui">Oui</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="nationalite"
                                                        id="nationaliteNon" value="Non"
                                                        {{ old('nationalite') == 'Non' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="nationaliteNon">Non</label>
                                                </div>
                                            </div>
                                            @error('nationalite')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-12">
                                            <label for="inputHandicap" class="form-label">Êtes-vous handicapé ?</label>
                                            <div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="handicap"
                                                        id="handicapOui" value="Oui"
                                                        {{ old('handicap') == 'Oui' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="handicapOui">Oui</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="handicap"
                                                        id="handicapNon" value="Non"
                                                        {{ old('handicap') == 'Non' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="handicapNon">Non</label>
                                                </div>
                                            </div>
                                            @error('handicap')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-12">
                                            <label for="inputPiece" class="form-label">Pièce fournie</label>
                                            <select name="piece"
                                                class="form-control @error('piece') is-invalid @enderror" id="inputPiece">
                                                <option value="">Choisir une pièce</option>
                                                <option value="CNI" {{ old('piece') == 'CNI' ? 'selected' : '' }}>CNI
                                                </option>
                                                <option value="Attestation d’identité"
                                                    {{ old('piece') == 'Attestation d’identité' ? 'selected' : '' }}>
                                                    Attestation d’identité</option>
                                                <option value="Extrait de Naissance"
                                                    {{ old('piece') == 'Extrait de Naissance' ? 'selected' : '' }}>Extrait
                                                    de Naissance</option>
                                                <option value="Passport"
                                                    {{ old('piece') == 'Passport' ? 'selected' : '' }}>Passport</option>
                                            </select>
                                            @error('piece')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-12">
                                            <label for="inputNumPiece" class="form-label">Numéro de pièce</label>
                                            <input type="text" name="num_piece"
                                                class="form-control @error('num_piece') is-invalid @enderror"
                                                id="inputNumPiece" placeholder="Entrez le numéro de votre pièce"
                                                value="{{ old('num_piece') }}">
                                            @error('num_piece')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-6 text-center">
                                            <button type="submit" class="btn btn-primary">Envoyer</button>
                                            <button type="reset" class="btn btn-secondary">Réinitialiser</button>
                                        </div>
                                    </form><!-- Vertical Form -->

                                </div>
                            </div>

                            <div class="credits">
                                <!-- All the links in the footer should remain intact. -->
                                <!-- You can delete the links only if you purchased the pro version. -->
                                <!-- Licensing information: https://bootstrapmade.com/license/ -->
                                <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/ -->
                                Designed by <a href="#">EbuGroupMade</a>
                            </div>

                        </div>
                    </div>
                </div>

            </section>

    </div>
  </main>

        </div>
    </main>
@endsection
