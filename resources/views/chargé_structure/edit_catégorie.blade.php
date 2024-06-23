@extends('layout.masterBenevole')
@section('title1', 'Bienvenue dans votre espace OSCN chargé de structures et de missions')
@section('bigTitle', 'Gestion des missions')
@section('title2', 'Modifier une catégorie')
@section('content')
<section class="section">
    <div class="row">
      <div class="col-lg-12">

          <div class="card p-3">
              <div class="card-body">
                <h5 class="card-title"></h5>



                <!-- Table with stripped rows -->
                <div class="container">
                  <div class="pagetitle">
                      <h1>Editer la catégorie</h1>

                    </div>

                  <form action="/Editer_catégorie/{{$categorie->id}}" method="POST">
                      @csrf

                      <div class="form-group">
                          <label for="nom">Nom de la catégorie</label>
                          <input type="text" name="nom" value="{{ old('nom', $categorie->nom) }}" class="form-control" id="nom" required>
                      </div>

                       <br>

                      <button type="submit" class="btn btn-primary">Modifier</button>
                      <a href="{{route('add_catégorie_view')}}" class="btn btn-secondary">Annuler</a>
                  </form>




              </div>


                <!-- End Table with stripped rows -->

              </div>
            </div>
    </div>
  </section>




@endsection
