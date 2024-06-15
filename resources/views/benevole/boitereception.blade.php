@extends("layout.masterBenevole")
@section('content')



<main id="main" class="main">

    <div class="pagetitle">
      <h1>Tableau des reponses </h1>

    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">
                  <h5 class="card-title"></h5>
                  <p>tableau des reponses au mission que vous avez postulé</p>

                  <!-- Table with stripped rows -->
                  <table class="table datatable">
                    <thead>
                      <tr>
                        <th>
                          <b></b>Intitulé
                        </th>
                        <th>Entreprise</th>
                        <th>Statut</th>

                      </tr>
                    </thead>
                    <tbody>

                    </tbody>
                  </table>
                  <!-- End Table with stripped rows -->

                </div>
              </div>
      </div>
    </section>

  </main><!-- End #main -->



    @endsection
