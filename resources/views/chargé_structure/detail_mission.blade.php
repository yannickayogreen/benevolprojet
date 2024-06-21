@extends("chargé_structure.layout.master")
@section('content')

<style>
    .pagetitle {
        display: flex;
        align-items: center;
        margin-left: 8px;
        font-weight: bold;
         color: #ee771a;
    }

    .pagetitle i {
        font-weight: bold;
        margin-right: 10px; /* Adjust as needed */
    }

    .pagetitle button {
        font-weight: bold;
        margin-right: 30px; /* Adjust as needed */
    }




</style>



<main id="main" class="main">

    <!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">


            <br>
          <div class="card">
            <br>

            <div  class="pagetitle d-flex justify-content-between align-items-center">

                <h1 ><i class="bi bi-eye"></i>Détail de la mission</h1>
                <a  href="liste_mission_en_attente"  style="color:#43ab37 " type="button" class="btn btn-sm "><i class="bi bi-backspace-reverse-fill"></i> retour à la liste
                </a>
            </div>



            <div class="card-body">


<table class="table datatable">

                    <tbody>
                        <tr>
                            <td>ID</td>
                            <td>{{ $mission->id}}</td>

                           <tr>

                            <tr>
                                <td>Structure</td>
                                <td>{{ $mission->structure->nom}}</td>

                               <tr>
                                <tr>
                                    <td>Titre</td>
                                    <td>{{$mission->titre}}</td>

                                   <tr>

                                    <tr>
                                        <td>Description</td>
                                        <td>{{$mission->description}}</td>

                                       <tr>
                        <tr>
                            <td>Période</td>
                            <td>du {{$mission->date_debut}} au {{$mission->date_fin}} </td>

                            <tr>

                        <tr>
                            <td>Effectif</td>
                            <td>du {{$mission->effectif}}</td>

                            <tr>

                                <tr>
                                    <td>Effectif</td>
                                    <td>du {{$mission->effectif}}</td>

                                    <tr>

                                        <tr>
                                            <td>Condition</td>
                                            <td>
                                            @foreach ($mission->conditions  as $condition )

                                             {{$condition }}


                                             @endforeach
                                            </td>
                                            <tr>


                    </tbody>
                  </table>

                  <tr>
                    <td>

                        <a href="/update_statut_mission/{{$mission->id}}/1" class="btn btn-success">Accepter</a>

                    </td>

                    <td>
                        <a href="/update_statut_mission/{{$mission->id}}/0" class="btn btn-danger">Réfuser</a>

                    </td>
                    <tr>





              <!-- End Default Table Example -->
            </div>
          </div>

      </div>
    </section>

  </main><!-- End #main -->



    @endsection
