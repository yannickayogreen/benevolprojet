@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace Ministre du portail")
@section('bigTitle', 'Gestion des Statistiques')
@section('title2', "Statistiques des missions")
@section('content')

<section class="section">
    <div class="row">
<!---------------------------------------------- Missions par statut par mois----------------------------------------------------------->
<!---------------------------------------------- Missions par statut par mois----------------------------------------------------------->
<!---------------------------------------------- Missions par statut par mois----------------------------------------------------------->
<!---------------------------------------------- Missions par statut par mois----------------------------------------------------------->
<!---------------------------------------------- Missions par statut par mois----------------------------------------------------------->
<!---------------------------------------------- Missions par statut par mois----------------------------------------------------------->
<!---------------------------------------------- Missions par statut par mois----------------------------------------------------------->
<!---------------------------------------------- Missions par statut par mois----------------------------------------------------------->
<!---------------------------------------------- Missions par statut par mois----------------------------------------------------------->
<!---------------------------------------------- Missions par statut par mois----------------------------------------------------------->

      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Vue des missions par statuts, par mois</h5>

            <!-- Column Chart -->
            <div id="columnChart"></div>

            <script>
              document.addEventListener("DOMContentLoaded", () => {
                new ApexCharts(document.querySelector("#columnChart"), {
                  series: [{
                    name: 'Proposées',
                    data: [44, 55, 57, 56, 61, 58, 63, 60, 66, 57, 98, 21]
                  }, {
                    name: 'Validées',
                    data: [76, 85, 101, 98, 87, 105, 91, 114, 94, 78, 90, 56]
                  }, {
                    name: 'Rejetées',
                    data: [76, 85, 101, 98, 87, 105, 91, 114, 94, 78, 90, 56]
                  }, {
                    name: 'En exécution',
                    data: [76, 85, 101, 98, 87, 105, 91, 114, 94, 78, 90, 56]
                  }, {
                    name: 'Terminées',
                    data: [76, 85, 101, 98, 87, 105, 91, 114, 94, 78, 90, 56]
                  }, {
                    name: 'Clôturées',
                    data: [35, 41, 36, 26, 45, 48, 52, 53, 41, 23, 45, 78]
                  }],
                  chart: {
                    type: 'bar',
                    height: 400
                  },
                  plotOptions: {
                    bar: {
                      horizontal: false,
                      columnWidth: '65%',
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
                      text: ' (Missions)'
                    }
                  },
                  fill: {
                    opacity: 1
                  },
                  tooltip: {
                    y: {
                      formatter: function(val) {
                        return "" + val + " Missions"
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
<!---------------------------------------------- Missions----------------------------------------------------------->
<!---------------------------------------------- Missions----------------------------------------------------------->
<!---------------------------------------------- Missions----------------------------------------------------------->
<!---------------------------------------------- Missions----------------------------------------------------------->
<!---------------------------------------------- Missions----------------------------------------------------------->
<!---------------------------------------------- Missions----------------------------------------------------------->
<!---------------------------------------------- Missions----------------------------------------------------------->
<!---------------------------------------------- Missions----------------------------------------------------------->
<!---------------------------------------------- Missions----------------------------------------------------------->
<!---------------------------------------------- Missions----------------------------------------------------------->
<div class="col-lg-12">
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Vue des missions (au minimum en cours d'exécution, terminées, ou clôturées) par type de mobilité des bénévoles</h5>
    <!-- Pie Chart -->
    <div id="pieChart" style="min-height: 800px;" class="echart"></div>

    <script>
      document.addEventListener("DOMContentLoaded", () => {
        echarts.init(document.querySelector("#pieChart")).setOption({
          title: {
            text: 'Indicateurs',
            subtext: 'Avec ou sans handicap',
            left: 'center'
          },
          tooltip: {
            trigger: 'item'
          },
          legend: {
            orient: 'vertical',
            left: 'left'
          },
          series: [{
            name: 'Access From',
            type: 'pie',
            radius: '50%',
            data: [{
                value: 1048,
                name: 'Avec un handicap'
              },
              {
                value: 735,
                name: 'Sans un handicap'
              }
            ],
            emphasis: {
              itemStyle: {
                shadowBlur: 10,
                shadowOffsetX: 0,
                shadowColor: 'rgba(0, 0, 0, 0.5)'
              }
            }
          }]
        });
      });
    </script>
    <!-- End Pie Chart -->

  </div>
</div>
</div>

<!-------------------------------------------------------------- Missions----------------------------------------------------------->
<!-------------------------------------------------------------- Missions----------------------------------------------------------->
<!-------------------------------------------------------------- Missions----------------------------------------------------------->
<div class="col-lg-12">
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Vue des missions (au minimum en cours d'exécution, terminées, ou clôturées) par situation professionnelle des bénévoles</h5>
    <!-- Bar Chart -->
    <div id="barChart"></div>
    <script>
      document.addEventListener("DOMContentLoaded", () => {
        new ApexCharts(document.querySelector("#barChart"), {
          series: [{
            data: [690, 1100, 1200, 1380]
          }],
          chart: {
            type: 'bar',
            height: 400
          },
          plotOptions: {
            bar: {
              borderRadius: 4,
              horizontal: true,
            }
          },
          dataLabels: {
            enabled: false
          },
          xaxis: {
            categories: ['Élève', 'Étudiant', 'Travailleur', 'Sans emploi'],
          }
        }).render();
      });
    </script>
    <!-- End Bar Chart -->
  </div>
</div>
</div>
<!---------------------------------------------- Missions----------------------------------------------------------->
<!---------------------------------------------- Missions----------------------------------------------------------->
<!---------------------------------------------------------- Reports ------------------------------------------------------------------->
<!------------------------------------------------------- Essai en plus ---------------------------------------------------------------->

<div class="col-lg-12">
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Vue des missions (au minimum en cours d'exécution, terminées, ou clôturées) exclusivement liées au genre des bénévoles</h5>
    <!-- Donut Chart -->
    <div id="donutChart"></div>

    <script>
      document.addEventListener("DOMContentLoaded", () => {
        new ApexCharts(document.querySelector("#donutChart"), {
          series: [44, 55, 43],
          chart: {
            height: 500,
            type: 'donut',
            toolbar: {
              show: true
            }
          },
          labels: ['Mixte', 'Homme', 'Femme'],
        }).render();
      });
    </script>
    <!-- End Donut Chart -->

  </div>
</div>
</div>
<!----------------------------------------------- Essai en plus --------------------------------------------------->
<!---------------------------------------------- Missions----------------------------------------------------------->
<!---------------------------------------------- Missions----------------------------------------------------------->
<!---------------------------------------------- Missions----------------------------------------------------------->
<!---------------------------------------------- Missions----------------------------------------------------------->
<!---------------------------------------------- Missions----------------------------------------------------------->


    </div>
  </section>



@endsection
