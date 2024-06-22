@extends('layout.masterBenevole')
@section('content')
    <main id="main" class="main">

        <section class="section">
            <div class="row">
                <div class="col-lg-12">

                    <div id="success-alert">
                        @if (Session('success'))
                            <div class="alert alert-success text-center alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle me-1"></i>
                                {{ session('success') }}
                            </div>
                        @endif

                        @if (Session('errors'))
                            <div class="alert alert-danger text-center alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-octagon me-1"></i>
                                {{ session('errors') }}
                            </div>
                        @endif
                    </div>
                    <div class="card">

                        <br>

                        <div class="pagetitle d-flex justify-content-between align-items-center">

                            <h1><i class="bi bi-eye"></i>Détail de la mission</h1>
                            <a href="{{ route('missions.disponibles') }}" style="color:#43ab37 " type="button"
                                class="btn btn-sm "> retour à la liste<i class="bi bi-arrow-right m-1"></i>
                            </a>
                        </div>
                        <!-- End Page Title -->

                        <div class="card-body">
                            <div class="form-group mb-3 mt-3">
                                <h5>Titre:</h5>
                                <p id="lieu" class="form-control-plaintext border p-2">{{ $mission->titre }}</p>
                            </div>
                            <div class="form-group mb-3">
                                <h5>Description:</h5>
                                <p id="description" class="form-control-plaintext border p-2">{{ $mission->description }}
                                </p>
                            </div>

                            <!-- Lieu et Dates -->
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <h5>Lieu:</h5>
                                    <p id="lieu" class="form-control-plaintext border p-2">{{ $mission->lieu }}</p>
                                </div>
                                <div class="col-md-4">
                                    <h5>Date de début:</h5>
                                    <p id="date_debut" class="form-control-plaintext border p-2">
                                        {{ $mission->date_debut->format('d-m-Y') }}</p>
                                </div>
                                <div class="col-md-4">
                                    <h5>Date de fin:</h5>
                                    <p id="date_fin" class="form-control-plaintext border p-2">
                                        {{ $mission->date_fin->format('d-m-Y') }}</p>
                                </div>
                            </div>

                            <!-- Effectif -->
                            <div class="form-group mb-3">
                                <h5>Effectif</h5>
                                <p id="effectif" class="form-control-plaintext border p-2">{{ $mission->effectif }}
                                    bénévoles</p>
                            </div>

                            <!-- Conditions -->
                            <div class="form-group mb-3">
                                <h5>Categories:</h5>
                                <ul>
                                    @foreach ($mission->categories as $categorie)
                                        <li>{{ $categorie->nom }}</li>
                                    @endforeach
                                </ul>

                            </div>
                            <div class="form-group mb-3">
                                <h5>Conditions:</h5>
                                <ul>
                                    @foreach ($mission->conditions as $condition)
                                        <li>{{ $condition }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <div class="card-footer">
                            
                            @if ($mission->statut =='ACCEPTEE')
                                @if (!$user->missions->contains('id',$mission->id))
                                <a class="btn btn-success m-2" href="{{ route('missions.postuler', $mission->id) }}">Postuler</a>
                                @else
                                <a class="btn btn-danger m-2" href="{{ route('missions.depostuler', $mission->id) }}">Dépostuler</a>
                                @endif
                            @endif
                        </div>





                        <!-- End Default Table Example -->
                    </div>
                </div>

            </div>
        </section>

    </main><!-- End #main -->
@endsection
