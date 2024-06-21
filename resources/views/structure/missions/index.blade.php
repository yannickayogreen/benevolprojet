@extends('structure.inclusion.master')
@section('content')


<main id="main" class="main">


    <section class="section">
      <div class="row">
        <div class="col-lg-12">


          <div class="card">
            <div class="pagetitle">
                <h1>Liste des missions </h1>

              </div><!-- End Page Title -->

            <div class="card-body">
                @if ($missions==null)
                <div class="d-flex flex-sm-column justify-content-center align-items-center">
                    <div class="text-center mt-3">
                        Vous n'avez proposé aucune mission
                    </div>
                    <div class="d-flex justify-content-center align-items-center mt-3">
                        <a href="{{route('structure.missions.create')}}" class="btn btn-success">Proposer une mission</a>
                    </div>
                </div>
            @else
            <table class="table datatable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Intitulé</th>
                        <th>Lieu</th>
                        <th>Période</th>
                        <th>Effectif</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($missions as $mission)
                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td>{{$mission->titre}}</td>
                            <td>{{$mission->lieu}}</td>
                            <td>Du {{$mission->date_debut->format('d-m-Y')}} au {{$mission->date_fin->format('d-m-Y')}}</td>
                            <td>{{$mission->effectif}}</td>
                            <td>{{$mission->statut}}</td>
                            <td><a class="btn btn-success" href="{{route('structure.missions.show',$mission->id)}}">Voir plus</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @endif





              <!-- End Default Table Example -->
            </div>
          </div>

      </div>
    </section>

  </main><!-- End #main -->


@endsection



