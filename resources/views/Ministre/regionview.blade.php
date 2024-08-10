@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace Ministre du portail")
@section('bigTitle', 'Gestion des Statistiques')
@section('title2', "Statistique général  des bénévoles")
@section('content')

<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Liste des régions</h5>



                    <!-- Table with stripped rows -->
                    <div class="container">


                        <form action="/ministre/stat_region" method="POST">
                            @csrf


                                <div class="row">
                                    <div class="col-12">
                                        <label for="role_id">Liste des regions</label>
                                        <select name="regionid" class="form-control" id="role_id" required>

                                            <option value="">Selectionnez svp une région</option>
                                                @foreach ($regions as $region)
                                                <option value="{{ $region->labelle }}"
                                                    >{{ $region->labelle }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>


                        </div>

                            <br>

                            <button type="submit" class="btn btn-primary">Envoyer</button>
                              </form>
                    </div>
                    <!-- End Table with stripped rows -->

                </div>
            </div>
        </div>
</section>


@endsection
