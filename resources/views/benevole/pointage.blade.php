@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des bénévoles de Côte d'Ivoire")
@section('bigTitle', "Chef d'équipe")
@section('title2', 'Pointages')
@section('content')
<section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Liste des projets comme chef d'equipe  </h5>

            <!-- Table with stripped rows -->
            <table class="table table-borderless datatable">
              <thead>
                <tr>
                  <th scope="col">titre</th>
                  <th scope="col">description</th>
                  <th scope="col">Date de début:</th>
                  <th scope="col">Date de fin:</th>
                  <th scope="col"></th>

                </tr>
              </thead>
              <tbody>
                @foreach($missions as $mission)
                <tr>
                  <td scope="row">{{ $mission->titre }}</td>
                  <td>{{ $mission->description }}</td>
                  <td>{{ $mission->date_debut->format('d-m-Y H:i') }}</td>
                  <td> {{ $mission->date_fin->format('d-m-Y H:i') }}</td>
                  <td>
                    <a href="/pointage_show/{{$mission->id   }}" class="badge bg-success"><i class="bi bi-check-circle me-1"></i> pointer</span>

                  </td>
                </tr>
             @endforeach
              </tbody>
            </table>
            <!-- End Table with stripped rows -->

          </div>
        </div>

      </div>
    </div>
  </section>
@endsection
