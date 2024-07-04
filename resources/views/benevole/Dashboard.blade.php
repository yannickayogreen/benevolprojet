@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des bénévoles de Côte d'Ivoire")
@section('title2', 'Tableau de bord')
@section('content')
<section class="section dashboard">
    <div class="row">

      <!-- Left side columns -->
      <div class="col-lg-12">
        <div class="row">

          <!-- Revenue Card -->
          <div class="col-xxl-6 col-md-6">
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
           <div class="col-xxl-6 col-md-6">
            <div class="card info-card sales-card">
              <div class="card-body">
                <h5 class="card-title">Missions bénévoles</h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-journal-richtext"></i>
                  </div>
                  <div class="ps-3">
                    <h6>{{  $missions  }}</h6>
                  </div>
                </div>
              </div>

            </div>
          </div><!-- End Sales Card -->

          <!-- Revenue Card -->
          <div class="col-xxl-6 col-md-6">
            <div class="card info-card revenue-card">
              <div class="card-body">
                <h5 class="card-title">Missions personnalisées</h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-journal-richtext"></i>
                  </div>
                  <div class="ps-3">
                    <h6>2</h6>
                  </div>
                </div>
              </div>

            </div>
          </div>
          <!-- End Revenue Card -->

           <!-- Customers Card -->
           <div class="col-xxl-6 col-md-6">
            <div class="card info-card customers-card">
              <div class="card-body">
                <h5 class="card-title">Missions inscrites <span></span></h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-alarm"></i>
                  </div>
                  <div class="ps-3">
                    <h6>{{ $missionsacceptee }}</h6>
                  </div>
                </div>
              </div>
            </div>
     </div><!-- End Customers Card -->

          <!-- Recent Sales -->
          <div class="col-12">
            <div class="card recent-sales overflow-auto">
              <div class="card-body">
                <h5 class="card-title">Consultez les dernières missions mises en ligne</h5>

                <table class="table table-borderless datatable">
                  <thead>
                    <tr>
                      <th scope="col">#</th>
                      <th scope="col">Titre</th>
                      <th scope="col">Description</th>
                      <th scope="col">effectif</th>
                      <th scope="col">Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <th scope="row"><a href="#">#1</a></th>
                      <td>Brandon Jacob</td>
                      <td><a href="#" class="text-primary">At praesentium minu</a></td>
                      <td>64</td>
                      <td>
                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Inscrivez-vous</span>
                      </td>
                    </tr>
                    <tr>
                      <th scope="row"><a href="#">#2</a></th>
                      <td>Bridie Kessler</td>
                      <td><a href="#" class="text-primary">Blanditiis dolor omnis similique</a></td>
                      <td>47</td>
                      <td>
                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Inscrivez-vous</span>
                      </td>
                    </tr>

                    <tr>
                      <th scope="row"><a href="#">#2644</a></th>
                      <td>Raheem Lehner</td>
                      <td><a href="#" class="text-primary">Sunt similique distinctio</a></td>
                      <td>165</td>
                      <td>
                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Inscrivez-vous</span>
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


  </section>



@endsection
