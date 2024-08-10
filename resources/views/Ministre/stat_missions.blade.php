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

                var missions = @json($missionsproposé);
                 var missionsproposé12 = missions[1];
                    var missionsproposé1 = missions[2];
                    var missionsproposé2 =missions[3];
                    var missionsproposé3 = missions[4];
                    var missionsproposé4 = missions[5];
                    var missionsproposé5 = missions[6];
                    var missionsproposé6 = missions[7];
                    var missionsproposé7 = missions[8];
                    var missionsproposé8 = missions[9];
                    var missionsproposé9 = missions[10];
                    var missionsproposé10 = missions[11];
                    var missionsproposé11 = missions[12];




                    var missionsvalide = @json($missionsvalidée);
                 var missionsvalide12 = missionsvalide[1];
                    var missionsvalide1 = missionsvalide[2];
                    var missionsvalide2 =missionsvalide[3];
                    var missionsvalide3 = missionsvalide[4];
                    var missionsvalide4 = missionsvalide[5];
                    var missionsvalide5 = missionsvalide[6];
                    var missionsvalide6 = missionsvalide[7];
                    var missionsvalide7 = missionsvalide[8];
                    var missionsvalide8 = missionsvalide[9];
                    var missionsvalide9 = missionsvalide[10];
                    var missionsvalide10 = missionsvalide[11];
                    var missionsvalide11 = missionsvalide[12];


                    var missionsencours = @json($missionsencours);
                 var missionsencours12 = missionsencours[1];
                    var missionsencours1 = missionsencours[2];
                    var missionsencours2 =missionsencours[3];
                    var missionsencours3 = missionsencours[4];
                    var missionsencours4 = missionsencours[5];
                    var missionsencours5 = missionsencours[6];
                    var missionsencours6 = missionsencours[7];
                    var missionsencours7 = missionsencours[8];
                    var missionsencours8 = missionsencours[9];
                    var missionsencours9 = missionsencours[10];
                    var missionsencours10 = missionsencours[11];
                    var missionsencours11 = missionsencours[12];



                    var missionsrefuse = @json($missionsrefuse);
                 var missionsrefuse12 = missionsrefuse[1];
                    var missionsrefuse1 = missionsrefuse[2];
                    var missionsrefuse2 =missionsrefuse[3];
                    var missionsrefuse3 = missionsrefuse[4];
                    var missionsrefuse4 = missionsrefuse[5];
                    var missionsrefuse5 = missionsrefuse[6];
                    var missionsrefuse6 = missionsrefuse[7];
                    var missionsrefuse7 = missionsrefuse[8];
                    var missionsrefuse8 = missionsrefuse[9];
                    var missionsrefuse9 = missionsrefuse[10];
                    var missionsrefuse10 = missionsrefuse[11];
                    var missionsrefuse11 = missionsrefuse[12];


                    var missionsterminée = @json($missionsterminée);
                    var missionsterminée12 = missionsterminée[1];
                    var missionsterminée1 = missionsterminée[2];
                    var missionsterminée2 =missionsterminée[3];
                    var missionsterminée3 = missionsterminée[4];
                    var missionsterminée4 = missionsterminée[5];
                    var missionsterminée5 = missionsterminée[6];
                    var missionsterminée6 = missionsterminée[7];
                    var missionsterminée7 = missionsterminée[8];
                    var missionsterminée8 = missionsterminée[9];
                    var missionsterminée9 = missionsterminée[10];
                    var missionsterminée10 = missionsterminée[11];
                    var missionsterminée11 = missionsterminée[12];


                    var missionscloturee = @json($missionscloturee);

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





                new ApexCharts(document.querySelector("#columnChart"), {

                  series: [{
                    name: 'Proposées',
                    data: [
                            missionsproposé12,
                            missionsproposé1,
                            missionsproposé2,
                            missionsproposé3,
                            missionsproposé4,
                            missionsproposé5,
                            missionsproposé6,
                            missionsproposé7,
                            missionsproposé8,
                            missionsproposé9,
                            missionsproposé10,
                            missionsproposé11,
                        ],
                  }, {
                    name: 'Validées',
                    data: [
                        missionsvalide12,
                            missionsvalide1,
                            missionsvalide2,
                            missionsvalide3,
                            missionsvalide4,
                            missionsvalide5,
                            missionsvalide6,
                            missionsvalide7,
                            missionsvalide8,
                            missionsvalide9,
                            missionsvalide10,
                            missionsvalide11,
                    ]
                  }, {
                    name: 'Rejetées',
                    data: [

                    missionsrefuse12,
                          missionsrefuse1,
                          missionsrefuse2,
                          missionsrefuse3,
                          missionsrefuse4,
                          missionsrefuse5,
                          missionsrefuse6,
                          missionsrefuse7,
                          missionsrefuse8,
                          missionsrefuse9,
                          missionsrefuse10,
                          missionsrefuse11,

                    ]
                  }, {
                    name: 'En exécution',
                    data: [

                          missionsencours12,
                          missionsencours1,
                          missionsencours2,
                          missionsencours3,
                          missionsencours4,
                          missionsencours5,
                          missionsencours6,
                          missionsencours7,
                          missionsencours8,
                          missionsencours9,
                          missionsencours10,
                          missionsencours11,
                    ]
                  }, {
                    name: 'Terminées',
                    data: [

                         missionsterminée12,
                          missionsterminée1,
                          missionsterminée2,
                          missionsterminée3,
                          missionsterminée4,
                          missionsterminée5,
                          missionsterminée6,
                          missionsterminée7,
                          missionsterminée8,
                          missionsterminée9,
                          missionsterminée10,
                          missionsterminée11,

                    ]
                  }, {
                    name: 'Clôturées',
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
                    ]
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

        var handicap = @json($handicap);
        var nonhandicap = @json($nonhandicap);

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
                value: handicap,
                name: 'Avec un handicap'
              },
              {
                value: nonhandicap,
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



        var eleve = @json($eleve);
        var etudiant = @json($etudiant);
        var travailleur = @json($travailleur);
        var sansemploi = @json($sansemploi);

        new ApexCharts(document.querySelector("#barChart"), {
          series: [{
            data: [eleve, etudiant, travailleur, sansemploi]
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

        var masculin = @json($masculin);
        var feminin = @json($feminin);
        var mixte = @json($mixte);

        new ApexCharts(document.querySelector("#donutChart"), {
          series: [mixte, masculin, feminin],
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
