@extends("chargé_structure.layout.master")
@section('content')



<main id="main" class="main">

    <div class="pagetitle">
      <h1>Liste des missions </h1>

    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">


              <!-- Default Table -->
         @foreach ($Mission as  $mission)


              <div class="card">
                <div class="card-header">
                    <h2 class="card-title">{}</h2>

                </div>
                <div class="card-body">
                  <h5 class="card-title">Description</h5>
                {{$mission ->description }}
                </div>
                <div class="card-footer">
                    <a href="#" class="btn btn-primary">Voir detail</a>

                </div>
              </div>

              @endforeach



              <!-- End Default Table Example -->
            </div>
          </div>

      </div>
    </section>

  </main><!-- End #main -->



    @endsection
