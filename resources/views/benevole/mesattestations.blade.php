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
                  <th scope="col">#</th>
                  <th scope="col">Mission</th>
                  <th scope="col">Structure</th>
                  <th scope="col"></th>

                </tr>
              </thead>
              <tbody>
                <tr>
                  <th scope="row"><a href="#">1</a></th>
                  <td>nettoyage de la ville de bouake</td>
                  <td>mairie de bouake</td>

                  <td>
                    <a href="/detail_mission/" class="btn btn-primary"><i
                        class="bi bi-eye-fill"></i></a>
                  </td>
                </tr>

              </tbody>
            </table>
            <!-- End Table with stripped rows -->

          </div>
        </div>

      </div>
    </div>
  </section>
@endsection
