@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des bénévoles de Côte d'Ivoire")
@section('bigTitle', 'Gestion des acteurs')
@section('title2', "Ajouter un acteur")
@section('content')
    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Ajouter un acteur</h5>



                        <!-- Table with stripped rows -->
                        <div class="container">


                            <form action="/Ajoute_acteur" method="POST">
                                @csrf


                                    <div class="row">
                                <div class="col-6">
                                    <label for="nom">Nom</label>
                                    <input type="text" name="nom" class="form-control" id="nom"
                                        value="{{ old('nom') }}" required>
                                </div>
                                <div class="col-6">
                                    <label for="prenoms">Prénoms</label>
                                    <input type="text" name="prenoms" class="form-control" id="prenoms"
                                        value="{{ old('prenoms') }}" required>
                                </div>


                            </div>
                            <br>
                            <div class="row">

                                <div class="col-6">
                                    <label for="email">Email</label>
                                    <input type="email" name="email" class="form-control" id="email"
                                        value="{{ old('email') }}" required>
                                </div>

                                <div class="col-6">
                                    <label for="contact">Contact</label>
                                    <input type="text" name="contact" class="form-control" id="contact"
                                        value="{{ old('contact') }}" required>
                                </div>
                            </div>
                            <br>
                                <div class="form-group">
                                    <label for="role_id">Rôle</label>
                                    <select name="role_id" class="form-control" id="role_id" required>
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->id }}"
                                                {{ old('role_id') == $role->id ? 'selected' : '' }}>{{ $role->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <br>
                                <div class="row">

                                    <div class="col-6">
                                        <label for="email">Mot de passe</label>
                                        <input type="password" name="password" class="form-control" id="email"
                                            value="{{ old('email') }}" required>
                                    </div>

                                    <div class="col-6">
                                        <label for="contact">Confirmer mot de passe</label>
                                        <input type="password" name="password_confirmation" class="form-control" id="contact"
                                            value="{{ old('contact') }}" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12">
                                        <label for="inputNanme4" class="form-label"><strong>Compétences </strong> </label>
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


                                    </div>
                                </div>
                                <br>

                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                                <a href="/dashboard_administrateur" class="btn btn-secondary">Annuler</a>
                            </form>
                        </div>
                        <!-- End Table with stripped rows -->

                    </div>
                </div>
            </div>
    </section>




@endsection
