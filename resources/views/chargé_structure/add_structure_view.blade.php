@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace OSCN chargé de structures et de missions")
@section('bigTitle', 'Gestion des structures')
@section('title2','Liste des structures en attentes de validation')
@section('content')
<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Ajouter une structure </h5>


                    <div class="container">


                        <form action="/add_structrue_post" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('POST')



                            <h5 for="password" class="text-center"><strong>Information de la structure</strong> </h5>
                            <div class="row">
                            <div class="col-md-6">
                                <label for="nom" class="form-label">Nom</label>
                                <input type="text" class="form-control" id="nom" name="nomstructure" required>
                            </div>
                            <div class="col-md-6">
                                <label for="domaine" class="form-label">Domaine</label>
                                <input type="text" class="form-control" id="domaine" name="domaine" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="lien" class="form-label">Lien</label>
                                <input type="text" class="form-control" id="lien" name="lien" >
                            </div>
                            <div class="col-md-6">
                                <label for="num_enregistrement" class="form-label">Numero Enregistrement</label>
                                <input type="file" class="form-control" id="num_enregistrement" name="num_enregistrement" required>
                            </div>

                        </div>
                            <div class="col-12">
                                <label for="contacts" class="form-label">Contacts</label>
                                <input type="text" class="form-control" id="contacts" name="contactstructure" required>
                            </div>
                            <br>
                            <h5 for="password" class="text-center"><strong>Information de l'administrateur </strong> </h5>
                            <br>

                            <div class="row">
                                <div class="col-md-6">
                                    <label for="nom" class="form-label"><strong> Nom</strong> </label>
                                    <input type="text" name="nom" class="form-control" id="nom"
                                        placeholder="Entrer votre nom" required>
                                    @error('nom')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="prenoms" class="form-label"><strong>Prénom </strong> </label>
                                    <input type="text" name="prenoms" class="form-control" id="prenoms"
                                        placeholder="Entrer votre prénom" required>
                                    @error('prenoms')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="date_naissance" class="form-label"><strong>Date de naissance</strong> </label>
                                    <input type="date" name="date_naissance" class="form-control" id="contact"
                                        placeholder="Entrer votre date de naissance" required>
                                    @error('date_naissance')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="lieu_naissance" class="form-label"> <strong>Lieu de naissance </strong></label>
                                    <input type="text" name="lieu_naissance" class="form-control" id="lieu_naissance"
                                        placeholder="Entrer votre lieu de naissance" required>
                                    @error('lieu_naissance')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <br>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="contact" class="form-label"><strong>Contact </strong></label>
                                    <input type="text" name="contact" class="form-control" id="contact"
                                        placeholder="Entrer votre contact" required>
                                    @error('contact')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="sexe" class="form-label"> <strong>Sexe </strong></label>
                                    <div class="row">
                                        <div class="col">
                                            <input class="form-check-input" name="sexe" type="radio" id="gridRadios1"
                                                value="Masculin" checked>
                                            <label class="form-check-label" for="gridRadios1">
                                                Masculin
                                            </label>
                                        </div>
                                        <div class="col">
                                            <input class="form-check-input" name="sexe" type="radio" id="gridRadios2"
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
                                        <input type="email" name="email" class="form-control" id="password"
                                            placeholder="Entrer votre email" required>
                                        @error('email')
                                            <span class="error">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row  mt-3">
                                    <div class="col-md-6">
                                        <label for="password" class="form-label"><strong>Mot de passe </strong></label>
                                        <input type="password" name="password" class="form-control" id="password"
                                            placeholder="Entrer votre mot de passe">
                                        @error('password')
                                            <span class="error">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="password_confirmation" class="form-label"><strong>Confirmer mot de passe</strong>
                                        </label>
                                        <input type="password" name="password_confirmation" class="form-control"
                                            id="password_confirmation" placeholder="Confirmer votre mot de passe">
                                        @error('password_confirmation')
                                            <span class="error">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>


                            <br>
                            <br>



                            <button type="submit" class="btn btn-primary btn-xl">Enregistrer</button>

                        </form>
                    </div>

                </div>
            </div>
        </div>
</section>




@endsection
