@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace OSCN chargé de structures et de missions")
@section('bigTitle', 'Gestion des missions')
@section('title2',"tableau de bord")
@section('content')

<section class="section dashboard">
    <div class="row">

      <!-- Left side columns -->
      <div class="col-lg-12">
        <div class="row">

          <!-- Revenue Card -->
          <div class="col-xxl-4 col-md-6">
            <div class="card info-card revenue-card">
              <div class="card-body">
                <h5 class="card-title">Bénévoles <span></span></h5>

                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-people"></i>
                  </div>
                  <div class="ps-3">
                    <h6>{{ $benevoles }}</h6>
                  </div>
                </div>
              </div>

            </div>
          </div>
          <!-- End Revenue Card -->

           <!-- Sales Card -->
           <div class="col-xxl-4 col-md-6">
            <div class="card info-card sales-card">
              <div class="card-body">
                <h5 class="card-title">Structures</h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-bank"></i>
                  </div>
                  <div class="ps-3">
                    <h6>{{ $structures }}</h6>
                  </div>
                </div>
              </div>

            </div>
          </div><!-- End Sales Card -->

          <!-- Revenue Card -->
          <div class="col-xxl-4 col-md-6">
            <div class="card info-card revenue-card">
              <div class="card-body">
                <h5 class="card-title">Missions</h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-journal-richtext"></i>
                  </div>
                  <div class="ps-3">
                    <h6>{{ $missions }}</h6>
                  </div>
                </div>
              </div>

            </div>
          </div>
          <!-- End Revenue Card -->

           <!-- Customers Card -->
           <div class="col-xxl-4 col-md-6">
            <div class="card info-card customers-card">
              <div class="card-body">
                <h5 class="card-title">Missions à valider <span></span></h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-alarm"></i>
                  </div>
                  <div class="ps-3">
                    <h6>{{ $missionsattente }}</h6>
                  </div>
                </div>
              </div>
            </div>
     </div><!-- End Customers Card -->

          <!-- Sales Card -->
          <div class="col-xxl-4 col-md-6">
            <div class="card info-card revenue-card">
              <div class="card-body">
                <h5 class="card-title">Missions validées <span></span></h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-journal-check"></i>
                  </div>
                  <div class="ps-3">
                    <h6>{{ $missionsaccepte }}</h6>
                  </div>
                </div>
              </div>

            </div>
          </div><!-- End Sales Card -->

          <!-- Customers Card -->
          <div class="col-xxl-4 col-md-6">

            <div class="card info-card customers-card">
              <div class="card-body">
                <h5 class="card-title">Missions rejetées<span></span></h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi  bi-journal-x"></i>
                  </div>
                  <div class="ps-3">
                    <h6>{{ $missionsrefusee }}</h6>
                  </div>
                </div>

              </div>
            </div>

          </div><!-- End Customers Card -->


          <!-- Recent Sales -->
          <div class="col-12">
            <div class="card recent-sales overflow-auto">
              <div class="card-body">
                <h5 class="card-title">Consultez les rapports transmis par les structures d'accueil</h5>

                <table class="table table-borderless datatable">
                  <thead>
                    <tr>
                      <th scope="col">#</th>
                      <th scope="col">Customer</th>
                      <th scope="col">Product</th>
                      <th scope="col">Price</th>
                      <th scope="col">Statut</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <th scope="row"><a href="#">#2457</a></th>
                      <td>Brandon Jacob</td>
                      <td><a href="#" class="text-primary">At praesentium minu</a></td>
                      <td>$64</td>
                      <td>
                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Valider</span>
                        <span class="badge bg-danger"><i class="bi bi-exclamation-octagon me-1"></i> Rejeter</span>
                        <span class="badge bg-warning text-dark"><i class="bi bi-exclamation-triangle me-1"></i> Consulter</span>
                        <span class="badge bg-info text-dark"><i class="bi bi-info-circle me-1"></i> Télécharger</span>
                      </td>
                    </tr>
                    <tr>
                      <th scope="row"><a href="#">#2147</a></th>
                      <td>Bridie Kessler</td>
                      <td><a href="#" class="text-primary">Blanditiis dolor omnis similique</a></td>
                      <td>$47</td>
                      <td>
                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Valider</span>
                        <span class="badge bg-danger"><i class="bi bi-exclamation-octagon me-1"></i> Rejeter</span>
                        <span class="badge bg-warning text-dark"><i class="bi bi-exclamation-triangle me-1"></i> Consulter</span>
                        <span class="badge bg-info text-dark"><i class="bi bi-info-circle me-1"></i> Télécharger</span>
                      </td>
                    </tr>
                    <tr>
                      <th scope="row"><a href="#">#2049</a></th>
                      <td>Ashleigh Langosh</td>
                      <td><a href="#" class="text-primary">At recusandae consectetur</a></td>
                      <td>$147</td>
                      <td>
                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Valider</span>
                        <span class="badge bg-danger"><i class="bi bi-exclamation-octagon me-1"></i> Rejeter</span>
                        <span class="badge bg-warning text-dark"><i class="bi bi-exclamation-triangle me-1"></i> Consulter</span>
                        <span class="badge bg-info text-dark"><i class="bi bi-info-circle me-1"></i> Télécharger</span>
                      </td>
                    </tr>
                    <tr>
                      <th scope="row"><a href="#">#2644</a></th>
                      <td>Angus Grady</td>
                      <td><a href="#" class="text-primar">Ut voluptatem id earum et</a></td>
                      <td>$67</td>
                      <td>
                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Valider</span>
                        <span class="badge bg-danger"><i class="bi bi-exclamation-octagon me-1"></i> Rejeter</span>
                        <span class="badge bg-warning text-dark"><i class="bi bi-exclamation-triangle me-1"></i> Consulter</span>
                        <span class="badge bg-info text-dark"><i class="bi bi-info-circle me-1"></i> Télécharger</span>
                      </td>
                    </tr>
                    <tr>
                      <th scope="row"><a href="#">#2644</a></th>
                      <td>Raheem Lehner</td>
                      <td><a href="#" class="text-primary">Sunt similique distinctio</a></td>
                      <td>$165</td>
                      <td>
                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Valider</span>
                        <span class="badge bg-danger"><i class="bi bi-exclamation-octagon me-1"></i> Rejeter</span>
                        <span class="badge bg-warning text-dark"><i class="bi bi-exclamation-triangle me-1"></i> Consulter</span>
                        <span class="badge bg-info text-dark"><i class="bi bi-info-circle me-1"></i> Télécharger</span>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div><!-- End Recent Sales -->

        </div>
      </div><!-- End Left side columns -->

      <!-- Right side columns -->
      <div class="col-lg-12">

        <!-- News & Updates Traffic -->
        <div class="card">
          <div class="card-body pb-0">
            <h5 class="card-title">Récentes missions proposées</h5>


            <table class="table datatable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Structure</th>
                        <th>Intitulé</th>
                        <th>Lieu</th>
                        <th>periode</th>

                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($missionsrecent as $mission)
                        <tr>

                            <td>{{ $loop->index+1 }}</td>
                            <td>{{ $mission->structure->nom ?? 'Inconnu' }}</td>
                            <td>{{ $mission->titre }} </td>
                            <td>{{ $mission->lieu }} </td>
                            <td> {{ $mission->date_debut->format('d/m/Y') }} au
                                {{ $mission->date_fin->format('d/m/Y') }}</td>
                            <td>
                                <a class="btn btn-primary"
                                href="/detail_mission/{{ $mission->id }}"><i
                                    class="bi bi-eye-fill "></i></a></td>

                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>




            </div-><!-- End sidebar recent posts-->

          </div>
        </div><!-- End News & Updates -->

      </div><!-- End Right side columns -->

    </div>
  </section>

@endsection
