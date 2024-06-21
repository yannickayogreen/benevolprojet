@extends('layout.masterBenevole')
@section('content')
<style>
    .pagetitle {
        display: flex;
        align-items: center;
        margin-left: 8px;
        font-weight: bold;
         color: #ee771a;
    }

    .pagetitle i {
        font-weight: bold;
        margin-right: 10px; /* Adjust as needed */
    }


</style>



<main id="main" class="main">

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

            <br>
    <div class="pagetitle">

        <h1><i class="bi bi-clock-fill"></i>Missions Disponibles</h1>

    </div><!-- End Page Title -->

            <div class="card-body">

                <table class="table datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nom de la structure</th>
                            <th>Intitulé</th>
                            <th>Lieu</th>
                            <th>Période</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($missions as $mission)
                            <tr>
                                <td>{{ $loop->index + 1 }}</td>
                                <td>{{ $mission->structure->nom}}</td>
                                <td>{{ $mission->titre }}</td>
                                <td>{{ $mission->lieu }}</td>
                                <td>Du {{ $mission->date_debut->format('d-m-Y') }} au
                                    {{ $mission->date_fin->format('d-m-Y') }}</td>
                                <td><a class="btn btn-warning"
                                        href="{{ route('missions.show_mission', $mission->id) }}">Voir plus</a><a
                                        class="btn btn-success m-1"
                                        href="{{ route('missions.postuler', $mission->id) }}">Postuler</a></td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>







              <!-- End Default Table Example -->
            </div>
          </div>

      </div>
    </section>

  </main><!-- End #main -->



    @endsection
