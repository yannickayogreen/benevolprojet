@extends("chargé_structure.layout.master")
@section('content')
<main id="main" class="main">
    <style>
        .pagetitle {
            display: flex;
            align-items: center;
        }

        .pagetitle i {
            margin-right: 10px; /* Adjust as needed */
        }
    </style>
    <!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">
                  <h5 class="card-title"></h5>


                  <div id="success-alert">
                    @if (Session('success'))
                        <div class="alert alert-success text-center alert-dismissible fade show"
                            role="alert">
                            <i class="bi bi-check-circle me-1"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (Session('errors'))
                        <div class="alert alert-danger text-center alert-dismissible fade show"
                            role="alert">
                            <i class="bi bi-exclamation-octagon me-1"></i>
                            {{ session('errors') }}
                        </div>
                    @endif
                  </div>
                  <!-- Table with stripped rows -->
                  <div class="container">
                    <div class="pagetitle">
                        <h1><i class="bi bi-plus-square-fill"></i>Ajouter une  categérorie </h1>

                    </div>

                    <form action="/Ajoute_catégorie" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="nom">Nom de la catégorie</label>
                            <input type="text" name="nom" class="form-control" id="nom" required>
                        </div>

                         <br>

                        <button type="submit" class="btn btn-success">Enregistrer</button>
                        <a href="/dashboard_administrateur" class="btn btn-secondary">Annuler</a>
                    </form>


                    <br>
                    <br>

                    <br>

                    <div class="pagetitle">
                        <h1>Liste des catégories</h1>

                      </div>


                    <table class="table datatable">
                        <thead>
                            <tr>
                                <th>ID</th>

                                <th>Nom</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as  $categorie)
                         <tr>
                            <td>{{ $categorie->id }}</td>
                            <td>{{ $categorie->nom }}</td>
                            <td>
                                <a href="/Editer_catégorieview/{{$categorie->id}}" class="btn btn-warning"><i class="bi bi-pencil"></i></a>
                                <form action="/Supprimer_catégorie/{{$categorie->id}}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet acteur ?')"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                         </tr>
                            @endforeach


                        </tbody>
                      </table>
                </div>


                  <!-- End Table with stripped rows -->

                </div>
              </div>
      </div>
    </section>

  </main><!-- End #main -->




@endsection
