
@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des Structures")
@section('bigTitle', 'Gestion des benevoles COCAN')
@section('title2',"liste des benevoles COCAN")
@section('content')


    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <!--div class="card p-3">
                    <div class="card-body">
                        <h5 class="card-title">Importer liste benevole</h5>
                        <form action="/importer_benevole"  method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="nom">choisir le fichier</label>
                                <input type="file" name="fichier" class="form-control">
                            </div>

                            <br>

                            <button type="submit" class="btn btn-success">importer</button>

                        </form>
                    </div>
                </div !-->

                        <div class="card p-3">
                            <div class="card-body">
                        <h5 class="card-title">Liste des benevoles COCAN</h5>
                        @if (count($benevoles) == 0)
                            <div class="d-flex flex-sm-column justify-content-center align-items-center">
                                <div class="text-center mt-3">
                                    Vous n'avez proposé aucun benevole
                                </div>

                            </div>
                        @else
                            <table  class="table datatable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nom/prenom</th>
                                        <th>Contact</th>
                                        <th>Age</th>
                                        <th>lieu de naissance </th>
                                        <th>Email</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($benevoles as $benevole)
                                        <tr>
                                            <td>{{ $loop->index + 1 }}</td>
                                            <td>{{ $benevole->name }}</td>
                                            <td>{{ $benevole->contact }}</td>
                                            <td>{{ $benevole->age }}</td>
                                            <td>{{ $benevole->lieu_naissance }}</td>
                                            <td>{{ $benevole->email }}</td>


                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        @endif





                        <!-- End Default Table Example -->
                    </div>
                </div>

            </div>
    </section>


@endsection
