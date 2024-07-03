@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des bénévoles de Côte d'Ivoire")

@section('bigTitle', 'Gestion des structures')
@section('title2', "Parametrer une structure")
@section('content')
<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Editer structure </h5>


                    <div class="container">


                        <form action="/structures/{{$structure->id}}" method="POST">
                            @csrf
                            @method('PUT')

                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="nom" class="form-label">Nom</label>
                                <input type="text" class="form-control" id="nom" name="nom" value="{{ $structure->nom }}">
                            </div>
                            <div class="mb-3">
                                <label for="domaine" class="form-label">Domaine</label>
                                <input type="text" class="form-control" id="domaine" name="domaine" value="{{ $structure->domaine }}">
                            </div>
                            <div class="mb-3">
                                <label for="lien" class="form-label">Lien</label>
                                <input type="text" class="form-control" id="lien" name="lien" value="{{ $structure->lien }}">
                            </div>
                            <div class="mb-3">
                                <label for="num_enregistrement" class="form-label">Num Enregistrement</label>
                                <input type="text" class="form-control" id="num_enregistrement" name="num_enregistrement" value="{{ $structure->num_enregistrement }}">
                            </div>
                            <div class="mb-3">
                                <label for="contacts" class="form-label">Contacts</label>
                                <input type="text" class="form-control" id="contacts" name="contacts" value="{{ $structure->contacts }}">
                            </div>
                            <button type="submit" class="btn btn-success">modifier</button>
                            <a href="/parametrer_structure_admin" class="btn btn-primary">Back</a>
                        </form>
                    </div>

                </div>
            </div>
        </div>
</section>




@endsection
