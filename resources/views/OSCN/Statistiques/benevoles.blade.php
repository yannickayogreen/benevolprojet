@extends('layout.masterBenevole')
@section('title1', "Portail des bénévoles de Côte d'Ivoire - Statistiques-Bénévoles")
@section('bigTitle', 'Statistiques')
@section('title2', 'Statistiques-Bénévoles ')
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
                new Chart(document.querySelector('#barChart'), {
                  type: 'bar',
                  data: {
                    labels: ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'],
                    datasets: [{
                      label: 'Par mois',
                      data: [65, 59, 80, 81, 56, 55, 40, 65, 59, 80, 81, 56, 55, 40],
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
                      borderWidth: 1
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

      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Vue des bénévoles selon leurs activités par mois</h5>

            <!-- Column Chart -->
            <div id="columnChart"></div>

            <script>
              document.addEventListener("DOMContentLoaded", () => {
                new ApexCharts(document.querySelector("#columnChart"), {
                  series: [{
                    name: 'Jamais inscrit à une mission',
                    data: [44, 55, 57, 56, 61, 58, 63, 60, 66, 57, 98, 21]
                  }, {
                    name: 'Déjà inscrit à une mission',
                    data: [76, 85, 101, 98, 87, 105, 91, 114, 94, 78, 90, 56]
                  }, {
                    name: 'Retenus pour au moins 1 mission',
                    data: [35, 41, 36, 26, 45, 48, 52, 53, 41, 23, 45, 78]
                  }],
                  chart: {
                    type: 'bar',
                    height: 350
                  },
                  plotOptions: {
                    bar: {
                      horizontal: false,
                      columnWidth: '55%',
                      endingShape: 'rounded'
                    },
                  },
                  dataLabels: {
                    enabled: false
                  },
                  stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                  },
                  xaxis: {
                    categories: ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'],
                  },
                  yaxis: {
                    title: {
                      text: ' (Bénévoles)'
                    }
                  },
                  fill: {
                    opacity: 1
                  },
                  tooltip: {
                    y: {
                      formatter: function(val) {
                        return "" + val + " Bénévoles"
                      }
                    }
                  }
                }).render();
              });
            </script>
            <!-- End Column Chart -->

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
            <h5 class="card-title">Vue des bénévoles inscrits (avec ou sans handicap) par genre</h5>

            <!-- Pie Chart -->
            <div id="pieChart"></div>

            <script>
              document.addEventListener("DOMContentLoaded", () => {
                new ApexCharts(document.querySelector("#pieChart"), {
                  series: [44, 55, 13, 22],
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
                new ApexCharts(document.querySelector("#donutChart"), {
                  series: [44, 55, 13, 22],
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
        new ApexCharts(document.querySelector("#radialBarChart"), {
          series: [44, 55, 67, 83],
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
                    return 249
                  }
                }
              }
            }
          },
          labels: ['Plateforme', 'Entités ministérielles', 'Enrôleurs', 'Autres'],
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
