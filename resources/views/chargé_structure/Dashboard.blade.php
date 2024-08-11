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
                <div class="table-responsive">
                <table class="table datatable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Entreprise</th>
                            <th>Intitulé</th>
                            <th>Lieu</th>

                            <th>effectif</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($Mission as $mission)
                            <tr>

                                <td>{{ $mission->id }}</td>
                                <td>{{ $mission->structure->nom ?? 'Inconnu' }}</td>
                                <td>{{ $mission->titre }} </td>
                                <td>{{ $mission->lieu }} </td>

                                <td>{{ $mission->effectif }}</td>
                                <!-- Assurez-vous que la relation est définie -->
                                <td>
                                    <a href="/detail_mission/{{ $mission->id }}" class="btn btn-primary btn-sm"><i
                                        class="bi bi-eye-fill"></i></a>
                                        <button type="buttidon" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#evaluateModal-{{ $mission->id }}">
                                            <i class="bi bi-star-fill">  </i>
                                        </button>

                                        <button type="button" class="btn btn-danger btn-sm"  data-bs-toggle="modal" data-bs-target="#reportModal-{{ $mission->id }}">
                                            <i class="bi bi-door-closed-fill"> </i>
                                        </button>


                                </td>
                            </tr>

                            <div class="modal fade" id="reportModal-{{ $mission->id }}" tabindex="-1" aria-labelledby="reportModalLabel-{{ $mission->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="reportModalLabel-{{ $mission->id }}">Soumettre un Rapport pour la Mission {{ $mission->id }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="/joindre_rapport/{{$mission->id}}" method="POST" enctype="multipart/form-data">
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

                            <div class="modal fade" id="evaluateModal-{{ $mission->id }}" tabindex="-1" aria-labelledby="evaluateModalLabel-{{ $mission->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="evaluateModalLabel-{{ $mission->id }}">Évaluation de la Mission {{ $mission->id }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="{{ route('structure.missions.evaluate', $mission) }}" method="POST">
                                                @csrf
                                                <div class="mb-3">
                                                    <label for="mission_rating" class="form-label">Évaluation de la Mission</label>
                                                    <div class="rating">
                                                        @for ($i = 1; $i <= 5; $i++)
                                                        <label for="mission_rating_{{ $i }}">&#9733;</label>
                                                        <input type="radio" name="mission_rating" id="mission_rating_{{ $i }}" value="{{ $i }}" />

                                                    @endfor
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="structure_rating" class="form-label">Évaluation de la Structure d’Accueil</label>
                                                    <div class="rating">
                                                        @for ($i = 1; $i <= 5; $i++)
                                                        <label for="structure_rating_{{ $i }}">&#9733;</label>
                                                            <input type="radio" name="structure_rating" id="structure_rating_{{ $i }}" value="{{ $i }}" />
                                                         @endfor
                                                    </div>
                                                </div>
                                                <button type="submit" class="btn btn-primary">Soumettre l'Évaluation</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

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
