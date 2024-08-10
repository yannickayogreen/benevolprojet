@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace Ministre du portail")
@section('bigTitle', 'Gestion des Statistiques')
@section('title2', "Statistique par régions  des bénévoles")
@section('content')

<section class="section">
    <div class="row">
<!---------------------------------------------- Bénévoles inscrits par mois----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par mois----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par mois----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par mois----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par mois----------------------------------------------------------->
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Vue des bénévoles inscrits par mois</h5>

            <!-- Inscriptions des bénévoles -->               <!-- Bar Chart -->
            <canvas id="barChart" style="max-height: 400px;"></canvas>
            <script>
              document.addEventListener("DOMContentLoaded", () => {



                var missionscloturee = @json($userparmois);
                    var missionscloturee12 = missionscloturee[1];
                    var missionscloturee1 = missionscloturee[2];
                    var missionscloturee2 =missionscloturee[3];
                    var missionscloturee3 = missionscloturee[4];
                    var missionscloturee4 = missionscloturee[5];
                    var missionscloturee5 = missionscloturee[6];
                    var missionscloturee6 = missionscloturee[7];
                    var missionscloturee7 = missionscloturee[8];
                    var missionscloturee8 = missionscloturee[9];
                    var missionscloturee9 = missionscloturee[10];
                    var missionscloturee10 = missionscloturee[11];
                    var missionscloturee11 = missionscloturee[12];

                new Chart(document.querySelector('#barChart'), {
                  type: 'bar',
                  data: {
                    labels: ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'],
                    datasets: [{
                      label: 'Par mois',
                      data: [
                        missionscloturee12,
                          missionscloturee1,
                          missionscloturee2,
                          missionscloturee3,
                          missionscloturee4,
                          missionscloturee5,
                          missionscloturee6,
                          missionscloturee7,
                          missionscloturee8,
                          missionscloturee9,
                          missionscloturee10,
                          missionscloturee11,
                      ],
                      backgroundColor: [
                        'rgba(255, 99, 132, 0.2)',
                        'rgba(255, 159, 64, 0.2)',
                        'rgba(255, 205, 86, 0.2)',
                        'rgba(75, 192, 192, 0.2)',
                        'rgba(54, 162, 235, 0.2)',
                        'rgba(153, 102, 255, 0.2)',
                        'rgba(255, 99, 132, 0.2)',
                        'rgba(255, 159, 64, 0.2)',
                        'rgba(255, 205, 86, 0.2)',
                        'rgba(75, 192, 192, 0.2)',
                        'rgba(54, 162, 235, 0.2)',
                        'rgba(201, 203, 207, 0.2)'
                      ],
                      borderColor: [
                        'rgb(255, 99, 132)',
                        'rgb(255, 159, 64)',
                        'rgb(255, 205, 86)',
                        'rgb(75, 192, 192)',
                        'rgb(54, 162, 235)',
                        'rgb(153, 102, 255)',
                        'rgb(255, 99, 132)',
                        'rgb(255, 159, 64)',
                        'rgb(255, 205, 86)',
                        'rgb(75, 192, 192)',
                        'rgb(54, 162, 235)',
                        'rgb(201, 203, 207)'
                      ],
                      borderWidth: 2
                    }]
                  },
                  options: {
                    scales: {
                      y: {
                        beginAtZero: true
                      }
                    }
                  }
                });
              });
            </script>
            <!-- End inscriptions des bénévoles -->               <!-- Bar Chart -->
          </div>
        </div>
      </div>

<!---------------------------------------------- Bénévoles inscrits par mois----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par mois----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par mois----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par mois----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par mois----------------------------------------------------------->




<!---------------------------------------------- Bénévoles inscrits par statut----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par statut----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par statut----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par statut----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par statut----------------------------------------------------------->


<!---------------------------------------------- Bénévoles inscrits par statut----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par statut----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par statut----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par statut----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par statut----------------------------------------------------------->

      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Vue des bénévoles inscrits (avec ou sans handicap) par genre</h5>

            <!-- Pie Chart -->
            <div id="pieChart"></div>

            <script>
              document.addEventListener("DOMContentLoaded", () => {


            var hommeavechandicap = @json($hommeavechandicap);
            var hommesanshand = @json($hommesanshandicap);
            var femmeavechandicap = @json($femmeavechandicap);
            var femmesanshandicap = @json($femmesanshandicap);
                new ApexCharts(document.querySelector("#pieChart"), {
                  series: [hommesanshand, femmesanshandicap, hommeavechandicap, femmeavechandicap],
                  chart: {
                    height: 400,
                    type: 'pie',
                    toolbar: {
                      show: true
                    }
                  },
                  labels: ['Homme sans handicap', 'Femme sans handicap', 'Homme avec handicap', 'Femme avec handicap']
                }).render();
              });
            </script>
            <!-- End Pie Chart -->

          </div>
        </div>
      </div>

<!---------------------------------------------- Bénévoles inscrits par statut----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par statut----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par statut----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par statut----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par statut----------------------------------------------------------->

      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Vue des bénévoles inscrits par situation professionnelle</h5>

            <!-- Donut Chart -->
            <div id="donutChart"></div>

            <script>
              document.addEventListener("DOMContentLoaded", () => {

        var eleve = @json($eleve);
        var etudiant = @json($etudiant);
        var travailleur = @json($travailleur);
        var sansemploi = @json($sansemploi);

        console.log(eleve, etudiant, travailleur, sansemploi);

                new ApexCharts(document.querySelector("#donutChart"), {
                  series: [eleve, etudiant, travailleur, sansemploi],
                  chart: {
                    height: 400,
                    type: 'donut',
                    toolbar: {
                      show: true
                    }
                  },
                  labels: ['Élève', 'Étudiant', 'Travailleur', 'Sans emploi'],
                }).render();
              });
            </script>
            <!-- End Donut Chart -->

          </div>
        </div>
      </div>


<!---------------------------------------------- Bénévoles inscrits par statut----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par statut----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par statut----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par statut----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par statut----------------------------------------------------------->

<div class="col-lg-12">
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Vue des bénévoles par provenance</h5>



    <!-- Radial Bar Chart -->
    <div id="radialBarChart"></div>

    <script>
      document.addEventListener("DOMContentLoaded", () => {
        var total = @json($total);
    var plateforme = @json($plateforme);
    var enroleur = @json($enroleur);
        new ApexCharts(document.querySelector("#radialBarChart"), {
          series: [plateforme, enroleur],
          chart: {
            height: 500,
            type: 'radialBar',
            toolbar: {
              show: true
            }
          },
          plotOptions: {
            radialBar: {
              dataLabels: {
                name: {
                  fontSize: '22px',
                },
                value: {
                  fontSize: '16px',
                },
                total: {
                  show: true,
                  label: 'Total des bénévoles',
                  formatter: function(w) {
                    // By default this function returns the average of all series. The below is just an example to show the use of custom formatter function
                    return total
                  }
                }
              }
            }
          },
          labels: ['Plateforme', 'Enrôleurs'],
        }).render();
      });
    </script>
    <!-- End Radial Bar Chart -->

  </div>
</div>
</div>


<!---------------------------------------------- Bénévoles inscrits par statut----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par statut----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par statut----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par statut----------------------------------------------------------->
<!---------------------------------------------- Bénévoles inscrits par statut----------------------------------------------------------->


    </div>
  </section>


@endsection
