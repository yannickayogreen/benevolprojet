@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des bénévoles de Côte d'Ivoire")
@section('bigTitle', 'Gestion des structures')
@section('title2', 'Liste des structures en attentes de validation')
@section('content')
<section class="section">
    <div class="row">
        <div class="col-lg-12">


            <div class="card p-3">
                <div class="pagetitle d-flex justify-content-between align-items-center">


                    <a href="{{url()->previous() }}"  type="button" class="btn btn-outline-secondary"><i
                        class="bi bi-arrow-left m-1"></i> retour à la liste
                </a>



                </div>
                <div class="card-body">
                    <div class="col-12">
                        <br>
                        <h4 for="password" class="text-center"><strong>Détail des informations</strong> </h4>
                        <br>
                        <div class="table">

                            <table class="table">

                            <tbody>

                                <tr>
                                    <td><strong> Nom </strong></td>
                                    <td>{{ $structure->nom }}</td>
                                </tr>
                                <tr>
                                    <td><strong> Domaine de travail </strong></td>
                                    <td>{{ $structure->domaine }}</td>
                                </tr>
                                <tr>
                                    <td><strong> Contact </strong></td>
                                    <td>{{ $structure->contacts }}</td>
                                </tr>
                                <tr>
                                    <td><strong> Lien du site </strong></td>
                                    <td>{{ $structure->lien }}</td>
                                </tr>
                                <tr>
                                    <td><strong> Document de constitution officiel de l'organisation </strong></td>

                                    <td><a href="/voir_doc/{{$structure->id}}" class="btn btn-primary btn-sm"><i class="bi bi-eye-fill">Voir document</i></a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>



                    </div>
                </div>

                <div class="card-footer">
                    <tr>
                        <td>
                            <a href="/valide_structure/{{ $structure->id }}/1" class="btn btn-success">Accepter</a>

                        </td>

                        <td>
                            <a href="/valide_structure/{{ $structure->id }}/0" class="btn btn-danger">Réjeter</a>

                        </td>
                    <tr>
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
