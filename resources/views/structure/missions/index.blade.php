@extends('structure.inclusion.main')
@section('title', 'Toutes les missions')
@section('content')
<h3>Sont répertoriés ici, toutes les missions proposées par votre structure</h3>
    @if ($missions==null)
        <div class="d-flex flex-sm-column justify-content-center align-items-center">
            <div class="text-center mt-3">
                Vous n'avez proposé aucune mission
            </div>
            <div class="d-flex justify-content-center align-items-center mt-3">
                <a href="{{route('structure.missions.create')}}" class="btn btn-success">Proposer une mission</a>
            </div>
        </div>
    @else
        @foreach ($missions as $mission)
            <div class="accordion" id="accordionPanelsStayOpenExample">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="true"
                            aria-controls="panelsStayOpen-collapseOne">
                            {{$mission->titre}} | {{$mission->statut}}
                        </button>
                    </h2>
                    <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            <strong>Description: </strong> {{$mission->description}}
                        </div>
                        <div class="accordion-body">
                            <a href="{{route('structure.missions.show',$mission->id)}}" class="btn btn-primary">Plus d'informations</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
@endsection
