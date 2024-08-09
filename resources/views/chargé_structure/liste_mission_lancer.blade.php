@extends('layout.masterBenevole')
@section('title1', 'Bienvenue dans votre espace OSCN chargé de structures et de missions')
@section('bigTitle', 'Gestion des missions')
@section('title2', 'Missions à lancer')
@section('content')



<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card p-3">
                <div class="card-body">
                    <div class="table-responsive">
                    <table class="table datatable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Entreprise</th>
                                <th>Intitulé</th>
                                <th>Lieu</th>
                                <th>periode</th>

                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($missions as $mission)
                                <tr>

                                    <td>{{ $mission->id }}</td>
                                    <td>{{ $mission->structure->nom ?? 'Inconnu' }}</td>
                                    <td>{{ $mission->titre }} </td>
                                    <td>{{ $mission->lieu }} </td>
                                    <td> {{ $mission->date_debut->format('d/m/Y') }} au
                                        {{ $mission->date_fin->format('d/m/Y') }}</td>
                                        <td>
                                            @if ($mission->statut == "LANCEE")
                                                <a href="{{route('structure.missions.launch',['mission' => $mission])}}" class="btn btn-success btn-sm mr-2">
                                                    <i class="bi bi-rocket-takeoff"></i>
                                                </a>
                                                <a href="#" data-mission-id="{{ $mission->id }}" class="btn btn-sm btn-warning mr-2 report-btn">
                                                    <i class="bi bi-clock"></i>
                                                </a>

                                                <a href="#" class="btn btn-sm btn-danger mr-2 refuse-btn" data-mission-id="{{ $mission->id }}" class="btn btn-sm btn-danger mr-2">
                                                    <i class="bi bi-x-circle"></i>
                                                </a>
                                            @endif
                                            <a href="/detail_mission/{{ $mission->id }}" class="btn btn-primary btn-sm">
                                                <i class="bi bi-eye-fill"></i>
                                            </a>
                                        </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
                </div>
            </div>

        </div>

        <div class="modal fade" id="refuseMissionModal" tabindex="-1" role="dialog" aria-labelledby="refuseMissionModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="refuseMissionModalLabel">Raison du réfus </h5>

                    </div>
                    <div class="modal-body">
                        <form id="refuseMissionForm" method="POST" action="">
                            @csrf
                            <input type="hidden" name="mission_id" id="missionIdInput">
                            <div class="form-group">
                                <label for="refusalReason">Saisissez la raison du réfus</label>
                                <textarea class="form-control" id="refusalReason" name="raison" required></textarea>
                            </div>
                        </br>
                            <button type="submit" class="btn btn-danger">Envoyé</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>


        <div class="modal fade" id="reportMissionModal" tabindex="-1" role="dialog" aria-labelledby="reportMissionModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="refuseMissionModalLabel">Date de report </h5>

                    </div>
                    <div class="modal-body">
                        <form id="reportMissionForm" method="POST" action="">
                            @csrf
                            <input type="hidden" name="mission_id" id="missionId">
                            <div class="form-group">

                                <label for="refusalReason">choississez la date de report</label>
 </br>
                                <input type="datetime-local" class="form-control" id="dateReport" name="dateReport" required />
                            </div>
                        </br>
                            <button type="submit" class="btn btn-warning">Envoyé</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var refuseButtons = document.querySelectorAll('.refuse-btn');
                var refuseMissionModal = document.getElementById('refuseMissionModal');
                var refuseMissionForm = document.getElementById('refuseMissionForm');
                var missionIdInput = document.getElementById('missionIdInput');

                refuseButtons.forEach(function(button) {
                    button.addEventListener('click', function(event) {
                        event.preventDefault();
                        var missionId = button.getAttribute('data-mission-id');
                        missionIdInput.value = missionId;
                        refuseMissionForm.action = '/update_statut_mission/' + missionId + '/0';
                        $('#refuseMissionModal').modal('show');
                    });
                });
            });
        </script>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        var refuseButtons = document.querySelectorAll('.report-btn');
        var refuseMissionModal = document.getElementById('reportMissionModal');
        var refuseMissionForm = document.getElementById('reportMissionForm');
        var missionIdInput = document.getElementById('missionId');

        refuseButtons.forEach(function(button) {
            button.addEventListener('click', function(event) {
                event.preventDefault();
                var missionId = button.getAttribute('data-mission-id');
                missionIdInput.value = missionId;
                refuseMissionForm.action = '/update_repport/' + missionId ;
                $('#reportMissionModal').modal('show');
            });
        });
    });
</script>
</section>


@endsection
