@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des bénévoles de Côte d'Ivoire")

@section('bigTitle', 'Gestion des structures')
@section('title2', "Structure en attente de validation")
@section('content')
<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card p-3">
                <div class="card-body">
                    <h5 class="card-title">Liste des structures en attente de validation </h5>

                    <div class="table-responsive">

                    <table class="table datatable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Domaine</th>
                                <th>Lien</th>
                                <th>Contacts</th>
                                <th>Date de création</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($structures as $structure)
                                <tr>
                                    <td>{{ $structure->id }}</td>
                                    <td>{{ $structure->nom }}</td>
                                    <td>{{ $structure->domaine }}</td>
                                    <td>{{ $structure->lien }} </td>
                                    <td>{{ $structure->contacts }} </td>
                                    <td>{{ $structure->created_at->format('d/m/Y') }} </td>
                                    <td>

                                        <div class="btn-group mr-2" role="group" aria-label="First group">
                                            <a href="/detail_attente/{{$structure->id}}" class="btn btn-primary btn-sm"><i class="bi bi-eye-fill"></i></a>
                                        </div>


                                    </td>
                                </tr>

                            @endforeach

                        </tbody>
                    </table>

                </div>
            </div>
        </div>
</section>




@endsection
