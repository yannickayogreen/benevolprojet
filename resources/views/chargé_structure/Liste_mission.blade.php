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
                    <h2 class="card-title">Titre: {{ $mission->structure->name ?? 'Inconnu' }}</h2>

                </div>
                <div class="card-body">

                  <h5 class="card-title">Detail de la mission</h5>
                  <h6>Catégorie: {{ $mission->categorie->name ?? 'Inconnu' }}</h6>

                Description: {{$mission->description}} <br>
                lieu : {{$mission->lieu}} <br>
                periode : du {{$mission->date_debut->format('d/m/Y') }}  au  {{ $mission->date_fin->format('d/m/Y') }}<br>
                Nombre de place : {{ $mission->effectif }}
                </div>
                <div class="card-footer">
                    <a href="/Analyser_mission/{{$mission->id}}" class="btn btn-primary">Analyser</a>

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
