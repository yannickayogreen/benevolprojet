@extends("chargé_structure.layout.master")
@section('content')



<main id="main" class="main">

    <div class="pagetitle">
      <h1>Liste des missions </h1>

    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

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
          <div class="card">
            <div class="card-body">




                @if ($Mission->isEmpty())
                <p>Aucune mission</p>
            @else
              <!-- Default Table -->
         @foreach ($Mission as  $mission)


              <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Structure: {{ $mission->structure->nom ?? 'Inconnu' }}</h2>

                </div>
                <div class="card-body">

                  <h5 class="card-title">Detail de la mission</h5>
                  <h6>Titre: {{$mission->titre}} </h6>
                  <h6>Catégorie: </h6>
                  <h6>Catégorie: </h6>

                Description: {{$mission->description}} <br>
                lieu : {{$mission->lieu}} <br>
                periode : du {{$mission->date_debut->format('d/m/Y') }}  au  {{ $mission->date_fin->format('d/m/Y') }}<br>
                Nombre de place : {{ $mission->effectif }} <br>

                statut : {{ $mission->statut }}

                </div>
                <div class="card-footer">
                    <a href="/update_statut_mission/{{$mission->id}}/1" class="btn btn-success">Accepter</a>
                    <a href="/update_statut_mission/{{$mission->id}}/0" class="btn btn-danger">Refuser</a>

                </div>

              </div>

              @endforeach

@endif

              <!-- End Default Table Example -->
            </div>
          </div>

      </div>
    </section>

  </main><!-- End #main -->



    @endsection
