@extends('layout.masterBenevole')
@section('title1',"Bienvenue dans votre espace d'administration du portail des Structures")
@section('title2',"Tableau de bord")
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
                                <h6>{{$benevoles}}</h6>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- End Revenue Card -->

          <!-- Revenue Card -->
          <div class="col-xxl-4 col-md-6">
            <div class="card info-card revenue-card">
              <div class="card-body">
                <h5 class="card-title">Bénévoles inscrits à mes missions<span></span></h5>

                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-people"></i>
                  </div>
                  <div class="ps-3">
                    <h6>{{$totalUsers}}</h6>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- End Revenue Card -->

          <!-- Customers Card -->
          <div class="col-xxl-4 col-xl-12">

            <div class="card info-card customers-card">
              <div class="card-body">
                <h5 class="card-title">Missions proposées<span></span></h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-person-badge"></i>
                  </div>
                  <div class="ps-3">
                    <h6>{{$missions}}</h6>
                  </div>
                </div>

              </div>
            </div>

          </div><!-- End Customers Card -->

          <!-- Sales Card -->
          <div class="col-xxl-6 col-md-6">
            <div class="card info-card sales-card">
              <div class="card-body">
                <h5 class="card-title">Missions validées</h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-bank"></i>
                  </div>
                  <div class="ps-3">
                    <h6>{{ $missionsaccepte }}</h6>
                  </div>
                </div>
              </div>

            </div>
          </div><!-- End Sales Card -->

          <!-- Revenue Card -->
          <div class="col-xxl-6 col-md-6">
            <div class="card info-card revenue-card">
              <div class="card-body">
                <h5 class="card-title">Missions rejetées</h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-journal-richtext"></i>
                  </div>
                  <div class="ps-3">
                    <h6>{{$missionsrefusee}}</h6>
                  </div>
                </div>
              </div>

            </div>
          </div>
          <!-- End Revenue Card -->

          <!-- Customers Card -->
          <!--div class="col-xxl-4 col-xl-12">
            <div class="card info-card customers-card">
              <div class="card-body">
                <h5 class="card-title">A valider <span></span></h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-alarm"></i>
                  </div>
                  <div class="ps-3">
                    <h6>1244</h6>
                  </div>
                </div>
              </div>
            </div>
     </!--div--><!-- End Customers Card -->

          <!-- Recent Sales -->
          <!--div class="col-12">
            <div class="card recent-sales overflow-auto">
              <div class="card-body">
                <h5 class="card-title">Consultez les inscrits à vos dernières missions</h5>

                <table class="table table-borderless datatable">
                  <thead>
                    <tr>
                      <th scope="col">#</th>
                      <th scope="col">Nom</th>
                      <th scope="col">Prenoms</th>
                      <th scope="col">Email</th>
                      <th scope="col">Contact</th>

                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($users as $user )

                    <tr>
                        <th scope="row"><a href="#">#1</a></th>
                        <td>{{ $user->nom}}</td>
                        <td>{{ $user->prenoms}}</td>
                        <td>{{ $user->email}}</td>
                        <td>{{$user->contact}}</td>

                      </tr>
                    @endforeach

                  </tbody>
                </table>
              </div>
            </div>
          </div--><!-- End Recent Sales -->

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

                            <th>Intitulé</th>
                            <th>Lieu</th>
                            <th>Statut</th>

                            <th>Période</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($missionsrecent as $mission)
                            <tr>
                                <td>{{ $loop->index + 1 }}</td>

                                <td>{{ $mission->titre }}</td>
                                <td>{{ $mission->lieu }}</td>
                                <td>
                                    @if ($mission->statut == "EN ATTENTE")
                                    <p class="btn btn-warning btn-sm"><i class="bi bi-clock"></i> </p>
                                    @endif

                                    @if ($mission->statut == "REFUSEE")
                                    <p class="btn btn-danger btn-sm"><i class="bi bi-x-circle"> </i></p>
                                    @endif

                                    @if ($mission->statut == "ACCEPTEE")
                                    <p class="btn btn-success btn-sm"><i class=" bi bi-check-circle"> </i></p>


                                    @endif
                                    @if ($mission->statut == "EN COURS")
                                    <p class="btn btn-warning btn-sm"><i class=" bi bi-clock"> </i></p>


                                    @endif

                                    @if ($mission->statut == "TERMINEE")
                                    <p class="btn btn-primary btn-sm"><i class="bi-hand-thumbs-up"> </i></p>


                                    @endif
                                    @if ($mission->statut == "CLOTUREE")
                                    <p class="btn btn-primary btn-sm"><i class="bi-hand-thumbs-up"> </i></p>


                                    @endif




                                    </td>

                                <td>Du {{ $mission->date_debut->format('d-m-Y') }} au
                                    {{ $mission->date_fin->format('d-m-Y') }}</td>
                                <td><a class="btn btn-primary m-1"
                                        href="{{ route('missions.show_mission', $mission->id) }}"><strong><i
                                                class="bi bi-eye-fill"></i></strong></a>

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
