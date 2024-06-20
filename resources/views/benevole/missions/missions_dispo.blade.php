@extends('layout.masterBenevole')
@section('content')
<main id="main" class="main">
    <div class="container">
        <h1 class="my-4">Missions Disponibles</h1>
        <div class="row">
            @foreach($missions as $mission)
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h2 class="card-title">{{ $mission->titre }}</h2>
                        <p class="card-text">{{ $mission->description }}</p>
                        <a href="{{route('missions.postuler',$mission->id)}}" class="btn btn-primary">Postuler</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</main>
@endsection