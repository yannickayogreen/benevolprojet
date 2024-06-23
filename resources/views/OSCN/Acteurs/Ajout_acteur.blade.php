@extends('layout.masterBenevole')
@section('title1', 'Zone administrateur')
@section('bigTitle', 'Gestin des acteurs')
@section('title2', "Ajout d'acteurs")
@section('content')
    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"></h5>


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
                        <!-- Table with stripped rows -->
                        <div class="container">
                            <h1>Ajouter un nouvel acteur</h1>

                            <form action="/Ajoute_acteur" method="POST">
                                @csrf

                                <div class="form-group">
                                    <label for="nom">Nom</label>
                                    <input type="text" name="nom" class="form-control" id="nom"
                                        value="{{ old('nom') }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="prenoms">Prénoms</label>
                                    <input type="text" name="prenoms" class="form-control" id="prenoms"
                                        value="{{ old('prenoms') }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" name="email" class="form-control" id="email"
                                        value="{{ old('email') }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="contact">Contact</label>
                                    <input type="text" name="contact" class="form-control" id="contact"
                                        value="{{ old('contact') }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="role_id">Rôle</label>
                                    <select name="role_id" class="form-control" id="role_id" required>
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->id }}"
                                                {{ old('role_id') == $role->id ? 'selected' : '' }}>{{ $role->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <br>

                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                                <a href="/dashboard_administrateur" class="btn btn-secondary">Annuler</a>
                            </form>
                        </div>
                        <!-- End Table with stripped rows -->

                    </div>
                </div>
            </div>
    </section>




@endsection
