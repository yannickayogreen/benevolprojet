@extends('layout.masterBenevole')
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


                            @if ($mission->isEmpty())
                            <p>Aucune mission</p>
                        @else

                            @foreach ($mission as  $mission)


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
                                  <a href="/update_statut_mission/{{$mission->id}}/1" class="btn btn-success">Postuler</a>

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
