@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des bénévoles de Côte d'Ivoire")

@section('bigTitle', 'Gestion des acteurs')
@section('title2', "Parametrer un acteur")
@section('content')
<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Modifier l'acteur</h5>


                    <div class="container">


                        <form action="/edit_acteur/{{ $acteur->id }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">

                                <div class="col-6">

                                <label for="nom">Nom</label>
                                <input type="text" name="nom" class="form-control" id="nom"
                                    value="{{ old('nom', $acteur->nom) }}" required>
                            </div>

                            <div class="col-6">
                                <label for="prenoms">Prénoms</label>
                                <input type="text" name="prenoms" class="form-control" id="prenoms"
                                    value="{{ old('prenoms', $acteur->prenoms) }}" required>
                            </div>
                        </div>
                        <br>
                        <div class="row">

                            <div class="col-6">
                                <label for="email">Email</label>
                                <input type="email" name="email" class="form-control" id="email"
                                    value="{{ old('email', $acteur->email) }}" required>
                            </div>

                            <div class="col-6">
                                <label for="contact">Contact</label>
                                <input type="text" name="contact" class="form-control" id="contact"
                                    value="{{ old('contact', $acteur->contact) }}" required>
                            </div>

                        </div>
                        <br>
                            <div class="form-group">
                                <label for="role_id">Rôle</label>
                                <select name="role_id" class="form-control" id="role_id" required>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}"
                                            {{ $acteur->role_id == $role->id ? 'selected' : '' }}>
                                            {{ $role->nom }}</option>
                                    @endforeach
                                </select>
                            </div>


                            <br>
                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                            <a href="/Liste_acteur" class="btn btn-secondary">Annuler</a>
                        </form>
                    </div>

                </div>
            </div>
        </div>
</section>




@endsection
