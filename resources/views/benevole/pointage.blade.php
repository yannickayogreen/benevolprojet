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
            <h5 class="card-title">Liste des projets du chef d'equipe  </h5>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="/template_benevole" type="text" name="generer_nbre" class="btn btn-success btn-sm">Télécharger template de rapport</a>


</div>
<br>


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

                    @if($mission->rapport_chef_equipe ==null)
                    <a href="/pointage_show/{{$mission->id }}" class="badge bg-success"><i class="bi bi-check-circle me-1"></i> pointer</span></a>
                        <button type="button" class="btn btn-danger btn-sm"  data-bs-toggle="modal" data-bs-target="#reportModal-{{ $mission->id }}">
                            <i class="bi bi-file-earmark-text"> évaluer la mission </i>
                        </button>
@endif

                  </td>
                </tr>
                                                                                <!-- Modal -->
<div class="modal fade" id="reportModal-{{ $mission->id }}" tabindex="-1" aria-labelledby="reportModalLabel-{{ $mission->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reportModalLabel-{{ $mission->id }}">Soumettre un Rapport pour la Mission {{ $mission->id }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="/rapport_chef_equipe/{{$mission->id}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="report_file" class="form-label">Joindre votre rapport</label>
                        <input type="file" name="report_file" id="report_file" class="form-control" required>
                        @error('report_file')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Soumettre le Rapport</button>
                </form>
            </div>
        </div>
    </div>
</div>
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
