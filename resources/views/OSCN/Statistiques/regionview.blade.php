@extends('layout.masterBenevole')
@section('title1', "Portail des bénévoles de Côte d'Ivoire - Statistiques-Missions")
@section('bigTitle', 'Statistiques')
@section('title2', 'Bénévoles par regions')
@section('content')

<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Liste des régions</h5>



                    <!-- Table with stripped rows -->
                    <div class="container">


                        <form action="/statistique_region_admin" method="POST">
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
