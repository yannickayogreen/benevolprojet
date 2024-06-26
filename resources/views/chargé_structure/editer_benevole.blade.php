@extends('layout.masterBenevole')
@section('title1', 'Bienvenue dans votre espace OSCN chargé de structures et de missions')
@section('bigTitle', 'Gestion des bénévoles')
@section('title2', 'editer un bénévole')
@section('content')

<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card p-3">
                <div class="pagetitle d-flex justify-content-between align-items-center">


                    <a href="{{ url()->previous() }}"  type="button" class="btn btn-outline-secondary"><i
                        class="bi bi-arrow-left m-1"></i> retour à la liste
                </a>
            </div>


                <div class="card-body">
                    <div class="col-12">
                        <br>
                        <h4 for="password" class="text-center"><strong>Modifier les informations d'un bénévole</strong> </h4>
                        <br>

                        <form action="/edit_benevole/{{ $acteur->id }}" method="POST">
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

                            <br>
                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                            <a href="/liste_benevole_structure" class="btn btn-secondary">Annuler</a>
                        </form>
                    </div>

                </div>
            </div>
        </div>
</section>




@endsection

