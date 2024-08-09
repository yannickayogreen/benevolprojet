@extends('layout.masterBenevole')
@section('title1', "Portail des bénévoles de Côte d'Ivoire - Gestion des attestations")
@section('bigTitle', 'Gestion des attestations')
@section('title2', 'Consultez vos attestations')
@section('content')
<section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Liste de mes attestations</h5>

            <!-- Table with stripped rows -->
            <table class="table table-borderless datatable">
              <thead>
                <tr>

                  <th scope="col">Mission</th>
                  <th scope="col">Structure</th>
                  <th scope="col"></th>

                </tr>
              </thead>
              <tbody>
                @foreach ( $mesattestations as  $attestation)


                <tr>

                  <td>{{ $attestation->mission->titre  }}</td>
                  <td>{{ $attestation->mission->structure->nom }}</td>

                  <td>
                    <a href="/generate-pdf/{{$attestation->mission->id }}" class="btn btn-primary"><i
                        class="bi bi-arrow-down-circle"></i></a>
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
