@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des bénévoles de Côte d'Ivoire")

@section('bigTitle', 'Gestion des bénévoles')
@section('title2', "Parametrer un bénévole")
@section('content')
<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Modifier le bénévole</h5>


                    <div class="container">


                        <form action="/enroleur/update_benevole_enroleur/{{$user->id}}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">

                                <div class="col-6">

                                <label for="nom">Nom</label>
                                <input type="text" name="nom" class="form-control" id="nom"
                                    value="{{ old('nom', $user->nom) }}" required>
                            </div>

                            <div class="col-6">
                                <label for="prenoms">Prénoms</label>
                                <input type="text" name="prenoms" class="form-control" id="prenoms"
                                    value="{{ old('prenoms', $user->prenoms) }}" required>
                            </div>
                        </div>
                        <br>
                        <div class="row">

                            <div class="col-6">
                                <label for="email">Email</label>
                                <input type="email" name="email" class="form-control" id="email"
                                    value="{{ old('email', $user->email) }}" required>
                            </div>

                            <div class="col-6">
                                <label for="contact">Contact</label>
                                <input type="text" name="contact" class="form-control" id="contact"
                                    value="{{ old('contact', $user->contact) }}" required>
                            </div>

                        </div>
                        <br>



                            <br>
                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                            <a href="/enroleur/liste_benevoles" class="btn btn-secondary">Annuler</a>
                        </form>
                    </div>

                </div>
            </div>
        </div>
</section>




@endsection
