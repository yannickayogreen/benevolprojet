@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des bénévoles de Côte d'Ivoire")
@section('bigTitle', 'Gestion des missions')
@section('title2', 'Parametrer mission (VIP)')
@section('content')
    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card p-3">
                    <div class="card-body">
                        <h5 class="card-title">¨Parametrer des missions (VIP)</h5>

                        <div class="table-responsive">
                        <!-- Table h stripped rows -->
                        <table class="table datatable">
                            <thead>
                                <tr>

                                    <th>Intitulé</th>
                                    <th>Lieu</th>
                                    <th>periode</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($missions as $mission)
                                    <tr>
                                        <td>{{ $mission->titre }}</td>
                                        <td>{{ $mission->lieu }} </td>

                                        <td> {{ $mission->date_debut->format('d/m/Y') }} au
                                            {{ $mission->date_fin->format('d/m/Y') }}</td>

                                        <td>
                                            <div class="btn-group mr-2" role="group" aria-label="First group">
                                                <a href="/detail_mission_vip/{{$mission->id }}" class="btn btn-primary btn-sm"><i class="bi bi-eye-fill"></i></a>
                                            </div>

                                            <div class="btn-group ml-2" role="group" aria-label="First group">
                                                <a href="/editer_mission_vip/{{$mission->id }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                            </div>




                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                        <!-- End Table with stripped rows -->

                    </div>
                </div>
            </div>
    </section>


@endsection
