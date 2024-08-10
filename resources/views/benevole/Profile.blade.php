@extends('layout.masterBenevole')
@section('title1',"Bienvenue dans votre espace d'administration du portail des bénévoles de Côte d'Ivoire")
@section('bigTitle','Mon profil')
@section('title2',"Gestion de votre compte")
@section('content')
<section class="section profile">

    <div class="row">
        <div class="col-xl-4">

            <div class="card">
                <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">

                    <img src="{{ asset('storage/' . Auth::user()->photo) }}"  alt="Profile" class="rounded-circle">
                    <h2>{{ $user->nom }} {{ $user->prenoms }}</h2>
                </div>
            </div>

        </div>

        <div class="col-xl-8">


            <div class="card">
                <div class="card-body pt-3">
                    <!-- Bordered Tabs -->
                    <ul class="nav nav-tabs nav-tabs-bordered">

                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="tab"
                                data-bs-target="#profile-overview">Aperçu</button>
                        </li>

                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-edit">Editer un
                                Profile</button>
                        </li>

                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab"
                                data-bs-target="#profile-change-password">Changer mot de passe</button>
                        </li>

                    </ul>
                    <div class="tab-content pt-2">

                        <div class="tab-pane fade show active profile-overview" id="profile-overview">

                            <h5 class="card-title">Details Profile</h5>

                            <div class="row">
                                <div class="col-lg-3 col-md-4 label ">Nom</div>
                                <div class="col-lg-9 col-md-8">{{ $user->nom }} </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 col-md-4 label ">Prénom</div>
                                <div class="col-lg-9 col-md-8">{{ $user->prenoms }}</div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3 col-md-4 label">Date de naissance</div>
                                <div class="col-lg-9 col-md-8">{{ $user->age}}</div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3 col-md-4 label">Lieu de naissance</div>
                                <div class="col-lg-9 col-md-8">{{ $user->lieu_naissance }}</div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3 col-md-4 label">Contact</div>
                                <div class="col-lg-9 col-md-8">{{ $user->contact }}</div>
                            </div>

                            @if (Auth::user()->role_id==4)


                            <div class="row">
                                <div class="col-lg-3 col-md-4 label">Categorie de compétences</div>
                                <div class="col-lg-9 col-md-8">
                                    @if (count($user->categories)==0)
                                        Aucune categorie
                                    @else
                                    @foreach ($user->categories as $categorie)
                                        {{ $categorie->nom }},
                                    @endforeach
                                    @endif


                                </div>
                            </div>
                            @endif
                            <div class="row">
                                <div class="col-lg-3 col-md-4 label">Lieu de residence </div>
                                <div class="col-lg-9 col-md-8">{{ $user->region }} / {{ $user->ville }}</div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3 col-md-4 label">Email</div>
                                <div class="col-lg-9 col-md-8">{{ $user->email }}</div>
                            </div>

                        </div>

                        <div class="tab-pane fade profile-edit pt-3" id="profile-edit">
                            <!-- Profile Edit Form -->
                            <form method="POST" action="/update_profile_benevole"  enctype="multipart/form-data">
                                @csrf



                                <div class="row mb-3">
                                    <label for="fullName" class="col-md-4 col-lg-3 col-form-label"> Photo de profil </label>
                                    <div class="col-md-8 col-lg-9">
                                        <input name="photo" type="file" class="form-control" id="Nom"
                                           >
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="fullName" class="col-md-4 col-lg-3 col-form-label">Nom</label>
                                    <div class="col-md-8 col-lg-9">
                                        <input name="nom" type="text" class="form-control" id="Nom"
                                            value="{{ $user->nom }}">
                                    </div>
                                </div>


                                <div class="row mb-3">
                                    <label for="fullName" class="col-md-4 col-lg-3 col-form-label">Prenom</label>
                                    <div class="col-md-8 col-lg-9">
                                        <input name="prenoms" type="text" class="form-control" id="Prenom"
                                            value="{{ $user->prenoms }}">
                                    </div>
                                </div>


                                <div class="row mb-3">
                                    <label for="fullName" class="col-md-4 col-lg-3 col-form-label">Email</label>
                                    <div class="col-md-8 col-lg-9">
                                        <input name="email" type="text" class="form-control" id="Email"
                                            value="{{ $user->email }}">
                                    </div>
                                </div>


                                <div class="row mb-3">
                                    <label for="fullName" class="col-md-4 col-lg-3 col-form-label">Contact </label>
                                    <div class="col-md-8 col-lg-9">
                                        <input name="contact" type="text" class="form-control" id="Contact"
                                            value="{{ $user->contact }}">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="fullName" class="col-md-4 col-lg-3 col-form-label">Lieu de
                                        naissance</label>
                                    <div class="col-md-8 col-lg-9">
                                        <input name="lieu_naissance" type="text" class="form-control"
                                            id="lieu_naissance" value="{{$user->lieu_naissance}}">
                                    </div>
                                </div>

                                @if (Auth::user()->role_id==4)
                                <div class="row mb-3">
                                    <label for="fullName" class="col-md-4 col-lg-3 col-form-label">Sexe</label>
                                    <div class="col-md-8 col-lg-9">
                                        <div class="row">
                                            <div class="col">
                                                <input class="form-check-input" name="sexe" type="radio"
                                                    id="gridRadios1" value="Masculin"
                                                    {{ $user->sexe == 'Masculin' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="gridRadios1">
                                                    Masculin
                                                </label>
                                            </div>
                                            <div class="col">
                                                <input class="form-check-input" name="sexe" type="radio"
                                                    id="gridRadios2" value="Feminin"
                                                    {{ $user->sexe == 'Feminin' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="gridRadios2">
                                                    Feminin
                                                </label>
                                            </div>
                                        </div>

                                    </div>
                                </div>


                                <div class="row mb-3">
                                    <label for="fullName" class="col-md-4 col-lg-3 col-form-label">Etes Vous
                                        ivoiriens ?</label>
                                    <div class="col-md-8 col-lg-9">
                                        <div class="row">
                                            <div class="col">
                                                <input class="form-check-input" name="nationnalite"
                                                    type="radio" id="nationnalite1" value="Oui"
                                                    {{ $user->nationnalite == 'Oui' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="gridRadios11">
                                                    Oui
                                                </label>
                                            </div>
                                            <div class="col">
                                                <input class="form-check-input" name="nationnalite"
                                                    type="radio" id="nationnalite2" value="Non"
                                                    {{ $user->nationnalite == 'Non' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="gridRadios21">
                                                    Non
                                                </label>
                                            </div>

                                        </div>

                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="fullName" class="col-md-4 col-lg-3 col-form-label">Etes Vous
                                        scolarisé ?</label>
                                    <div class="col-md-8 col-lg-9">
                                        <div class="row">
                                            <div class="col">
                                                <input class="form-check-input" name="scolarise" type="radio"
                                                    id="scolarise1" value="Oui"
                                                    {{ $user->scolarise == 'Oui' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="gridRadios1">
                                                    Oui
                                                </label>
                                            </div>
                                            <div class="col">
                                                <input class="form-check-input" name="scolarise" type="radio"
                                                    id="scolarise2" value="Non"
                                                    {{ $user->scolarise == 'Non' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="gridRadios2">
                                                    Non
                                                </label>
                                            </div>

                                        </div>

                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="fullName" class="col-md-4 col-lg-3 col-form-label">Etes Vous
                                        handicapé ?</label>
                                    <div class="col-md-8 col-lg-9">
                                        <div class="row">
                                            <div class="col">
                                                <input class="form-check-input" name="handicap" type="radio"
                                                    id="handicap1" value="Oui"
                                                    {{ $user->handicap == 'Oui' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="gridRadios1">
                                                    Oui
                                                </label>
                                            </div>
                                            <div class="col">
                                                <input class="form-check-input" name="handicap" type="radio"
                                                    id="handicap2" value="Non"
                                                    {{ $user->handicap == 'Non' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="gridRadios2">
                                                    Non
                                                </label>
                                            </div>

                                        </div>

                                    </div>
                                </div>


                                <div class="row mb-3">
                                    <label for="fullName"
                                        class="col-md-4 col-lg-3 col-form-label">Catégorie de competences</label>
                                    <div class="col-md-8 col-lg-9">
                                        <div class="row ">
                                            <div class="col-sm-10 offset-sm-1">

                                                @foreach ($categories as $categorie)
                                                    <div class="row mb-3">
                                                        <div class="col-sm-10 offset-sm-1">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox"
                                                                    value="{{$categorie->id}}" name="categories[]"
                                                                    id="competence_{{$categorie->id}}" @if ($user->categories->contains('nom',$categorie->nom))
                                                                        checked
                                                                    @endif>
                                                                <label class="form-check-label" for="competence_{{$categorie->id}}">
                                                                    {{$categorie->nom}}
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach



                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="fullName" class="col-lg-3 col-md-4 label">Pièce
                                            fournie</label>
                                        <div class="col-lg-9 col-md-8">
                                            <select name="piece" class="form-control" id="Pièce">
                                                <option value="" disabled
                                                    {{ is_null($user->piece) ? 'selected' : '' }}>Choisir une pièce
                                                </option>
                                                <option value="CNI"
                                                    {{ $user->piece == 'CNI' ? 'selected' : '' }}>CNI</option>
                                                <option value="Attestation d’identité"
                                                    {{ $user->piece == 'Attestation d’identité' ? 'selected' : '' }}>
                                                    Attestation d’identité</option>
                                                <option value="Extrait de Naissance"
                                                    {{ $user->piece == 'Extrait de Naissance' ? 'selected' : '' }}>
                                                    Extrait de Naissance</option>
                                                <option value="Passport"
                                                    {{ $user->piece == 'Passport' ? 'selected' : '' }}>Passport
                                                </option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="company" class="col-md-4 col-lg-3 col-form-label">Numero de
                                            pièce</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="num_piece" type="text" class="form-control"
                                                id="company" value="{{ $user->num_piece }}">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <label for="fullName" class="col-lg-3 col-md-4 label">Situation
                                            Proféssionnelle</label>
                                        <div class="col-lg-9 col-md-8">
                                            <select name="situation_pro" class="form-control" id="Situation">
                                                <option value=" " disabled
                                                    {{ is_null($user->situation_pro) ? 'selected' : '' }}>Choisir
                                                    une proposition</option>
                                                <option value="Travailleur"
                                                    {{ $user->situation_pro == 'Travailleur' ? 'selected' : '' }}>
                                                    Travailleur</option>
                                                <option value="Etudiant"
                                                    {{ $user->situation_pro == 'Etudiant' ? 'selected' : '' }}>
                                                    Etudiant</option>
                                                <option value="Elève"
                                                    {{ $user->situation_pro == 'Elève' ? 'selected' : '' }}>Elève
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    @endif

                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary">Sauvegarder</button>
                                    </div>
                            </form>
                            <!-- End Profile Edit Form -->

                        </div>
                    </div>

                        <div class="tab-pane fade pt-3" id="profile-change-password">
                            <!-- Change Password Form -->
                            <form method="POST" action="/update_password">
                                @csrf

                              <div class="row mb-3">
                                <label for="currentPassword" class="col-md-4 col-lg-3 col-form-label">Ancien mot de passe</label>
                                <div class="col-md-8 col-lg-9">
                                  <input name="ancien_password" type="password" class="form-control" id="currentPassword">
                                </div>
                              </div>

                              <div class="row mb-3">
                                <label for="nouveau_password" class="col-md-4 col-lg-3 col-form-label">Nouveau mot de passe</label>
                                <div class="col-md-8 col-lg-9">
                                  <input name="password" type="password" class="form-control" id="nouveau_password">
                                </div>
                              </div>

                              <div class="row mb-3">
                                <label for="password_confirmation" class="col-md-4 col-lg-3 col-form-label">Confirmer mot de passe</label>
                                <div class="col-md-8 col-lg-9">
                                  <input name="password_confirmation" type="password" class="form-control" id="password_confirmation">
                                </div>
                              </div>

                              <div class="text-center">
                                <button type="submit" class="btn btn-primary">Change Password</button>
                              </div>
                            </form><!-- End Change Password Form -->

                          </div>

                    </div><!-- End Bordered Tabs -->

                </div>
            </div>

        </div>
    </div>
</section>
@endsection
