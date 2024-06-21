@extends("chargé_structure.layout.master")
@section('content')
<main id="main" class="main">

    <div class="pagetitle">
      <h1>Ajouter une  categérorie </h1>

    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

            <div class="card">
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
                        <a href="/dashboard_administrateur" class="btn btn-secondary">Annuler</a>
                    </form>




                </div>


                  <!-- End Table with stripped rows -->

                </div>
              </div>
      </div>
    </section>

  </main><!-- End #main -->




@endsection
