@extends('layout.masterBenevole')
@section('content')
<main id="main" class="main">
    <h1>Missions Terminées</h1>
    <ul>
        @foreach($user->missions()->where('statut', 'TERMINEE')->get() as $mission)
            <li>
                <h2>{{ $mission->titre }}</h2>
                <p>{{ $mission->description }}</p>
                <p>Date de début : {{ $mission->date_debut }}</p>
                <p>Date de fin : {{ $mission->date_fin }}</p>
            </li>
        @endforeach
    </ul>
</main>
@endsection