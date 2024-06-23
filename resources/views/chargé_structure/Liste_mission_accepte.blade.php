@extends('layout.masterBenevole')
@section('title1', 'Bienvenue dans votre espace OSCN chargé de structures et de missions')
@section('bigTitle', 'Gestion des missions')
@section('title2', 'Missions acceptées')
@section('content')



<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card p-3">
                <div class="card-body">




                    @if ($Mission->isEmpty())
                        <p>Aucune mission</p>
                    @else
                        <!-- Default Table -->
                        @foreach ($Mission as $mission)
                            <div class="card">
                                <div class="card-header">
                                    <h2 class="card-title">Structure: {{ $mission->structure->nom ?? 'Inconnu' }}
                                    </h2>

                                </div>
                                <div class="card-body">

                                    <h5 class="card-title">Detail de la mission</h5>

                                    <h6>Titre: {{ $mission->titre }} </h6>
                                    <h6>Catégorie: </h6>
                                    Description: {{ $mission->description }} <br>
                                    lieu : {{ $mission->lieu }} <br>
                                    periode : du {{ $mission->date_debut->format('d/m/Y') }} au
                                    {{ $mission->date_fin->format('d/m/Y') }}<br>
                                    Nombre de place : {{ $mission->effectif }} <br>

                                    statut : {{ $mission->statut }}

                                </div>


                            </div>
                        @endforeach

                    @endif

                    <!-- End Default Table Example -->
                </div>
            </div>

        </div>
</section>


@endsection
