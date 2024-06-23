@extends('layout.masterBenevole')
@section('title1', 'Zone administrateur')
@section('bigTitle', 'Gestin des acteurs')
@section('title2', "Modification d'un acteur")
@section('content')
<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title"></h5>


                    <div class="container">
                        <h1>Modifier l'acteur</h1>

                        <form action="/edit_acteur/{{ $acteur->id }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for="nom">Nom</label>
                                <input type="text" name="nom" class="form-control" id="nom"
                                    value="{{ old('nom', $acteur->nom) }}" required>
                            </div>

                            <div class="form-group">
                                <label for="prenoms">Prénoms</label>
                                <input type="text" name="prenoms" class="form-control" id="prenoms"
                                    value="{{ old('prenoms', $acteur->prenoms) }}" required>
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" name="email" class="form-control" id="email"
                                    value="{{ old('email', $acteur->email) }}" required>
                            </div>

                            <div class="form-group">
                                <label for="contact">Contact</label>
                                <input type="text" name="contact" class="form-control" id="contact"
                                    value="{{ old('contact', $acteur->contact) }}" required>
                            </div>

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
