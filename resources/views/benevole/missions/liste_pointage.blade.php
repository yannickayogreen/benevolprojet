@extends('layout.masterBenevole')
@section('title1', "Portail des bénévoles de Côte d'Ivoire - Gestion des missions")
@section('bigTitle', 'Gestion des missions')
@section('title2', 'Consultez les détails de la mission sélectionnée')
@section('content')
<section class="section">
    <div class="row">
        <div class="col-lg-12">


            <div class="card p-3">
                <div class="pagetitle d-flex justify-content-between align-items-center">


                    <a href="{{ url()->previous() }}"  type="button" class="btn btn-outline-secondary"><i
                        class="bi bi-arrow-left m-1"></i> retour à la liste
                </a>



                </div>
                <div class="card-body">
                    <div class="col-12">
                        <br>
                        <h4 for="password" class="text-center"><strong>Détail mission</strong> </h4>
                        <br>
                        <div class="table">
                            <table class="table">

                            <tbody>
                                <tr>


                                <tr>
                                    <td><strong> Mission </strong></td>
                                    <td>{{ $pointage->mission->titre }}</td>
                                </tr>
                                <tr>
                                    <td><strong> Date de Pointage: </strong></td>
                                    <td>{{ $pointage->date_pointage }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Bénévoles présents : </strong></td>

                                    <td>
                                <ul>
                                    @foreach($pointage->benevole as $benevole)
                                        <li>{{ $benevole }}</li>
                                    @endforeach
                                </ul>
                            </td>
                            </tr>
                            </tbody>
                        </table>




                    </div>
                </div>


                    <!-- Lieu et Dates -->


                    <!-- Effectif -->

                    <!-- Conditions -->






                </div>


                <!-- End Default Table Example -->
            </div>
        </div>

    </div>
</section>
@endsection
