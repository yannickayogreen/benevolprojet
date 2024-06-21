@extends('chargé_structure.layout.master')
@section('content')

<main id="main" class="main">

    <div class="pagetitle">
      <h1>Liste des missions </h1>

    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">


            <div class="card-body">
                <!-- Nom et Prénom -->
                <div class="row mt-3 mb-3">
                    <form method="POST" action="/accepter_mission">
                        @csrf

                    <div class="col-md-6">
                        <h5>Nom</h5>
                        <input name="nom"  class="form-control-plaintext border p-2">{{ $mission->reference['nom'] }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>Prénom</h5>
                        <input name="prenoms"  class="form-control-plaintext border p-2">{{ $mission->reference['prenoms'] }}</p>
                    </div>
                </div>

                <!-- Contact et Email -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5>Contact</h5>
                        <input name="contact" value="{{ $mission->reference['contact'] }}"  class="form-control-plaintext border p-2">
                    </div>
                    <div class="col-md-6">
                        <h5>Email</h5>
                        <input name="email"  value="{{ $mission->reference['email'] }}" class="form-control-plaintext border p-2" readonly>
                    </div>
                </div>

                <!-- Description -->
                <div class="form-group mb-3">
                    <h5>Description</h5>
                    <input name="description"  value="{{ $mission->description }}" class="form-control-plaintext border p-2" readonly>
                </div>

                <!-- Lieu et Dates -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <h5>Lieu</h5>
                        <input name="lieu"  class="form-control-plaintext border p-2">{{ $mission->lieu }}</p>
                    </div>
                    <div class="col-md-4">
                        <h5>Date de début</h5>
                        <p id="date_debut" class="form-control-plaintext border p-2">
                            {{ $mission->date_debut->format('d-m-Y') }}</p>
                    </div>
                    <div class="col-md-4">
                        <h5>Date de fin</h5>
                        <p id="date_fin" class="form-control-plaintext border p-2">
                            {{ $mission->date_fin->format('d-m-Y') }}</p>
                    </div>
                </div>

                <!-- Effectif -->
                <div class="form-group mb-3">
                    <h5>Effectif</h5>
                    <p id="effectif" class="form-control-plaintext border p-2">{{ $mission->effectif }} bénévoles</p>
                </div>

                <!-- Conditions -->
                <div class="form-group mb-3">
                    <h5>Conditions</h5>
                    @foreach ($mission->conditions as $condition)
                        <p class="form-control-plaintext border p-2">{{ $condition }}</p>
                    @endforeach
                </div>
                <div>

                    <div class="form-group">
                        <label for="role_id">Liste des bénévoles</label>
                        @foreach($benevole as $competence)
                        <div class="row mb-3">
                            <div class="col-sm-10 offset-sm-1">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="{{$competence->id }}" name="user[]"
                                   >
                                    <label class="form-check-label">
                                        {{ $competence->nom }}    {{ $competence->prenom }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    </div>


            </div>
            <div class="card-footer">
                <a href="{{ route('structure.missions.index') }}" class="btn btn-secondary">Retour à la liste</a>
                <a href="{{ route('structure.missions.index') }}" class="btn btn-success">Accepter</a>
                <a href="{{ route('structure.missions.index') }}" class="btn btn-danger">Refuser</a>
            </div>
        </div>
    </div>
@endsection
