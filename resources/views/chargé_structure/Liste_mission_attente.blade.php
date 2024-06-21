@extends("chargé_structure.layout.master")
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

   <!-- End Page Title -->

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

                <h1><i class="bi bi-hourglass-bottom"></i>Missions en attentes</h1>

            </div>
            <div class="card-body">

                <table class="table datatable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Entreprise</th>
                            <th>Intitulé</th>
                            <th>Lieu</th>
                            <th>periode</th>

                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($Mission as  $mission)

            <tr>

                <td>{{ $mission->id}}</td>
                <td>{{ $mission->structure->nom ?? 'Inconnu' }}</td>
                <td>{{$mission->titre}} </td>
                <td>{{$mission->lieu}} </td>
                <td> {{$mission->date_debut->format('d/m/Y') }}  au  {{ $mission->date_fin->format('d/m/Y') }}</td>
                 <td>
                    <a href="/detail_mission/{{$mission->id}}" class="btn btn-success">Voir plus</a>
                </td>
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
