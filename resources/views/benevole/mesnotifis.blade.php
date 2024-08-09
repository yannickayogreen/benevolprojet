@extends('layout.masterBenevole')
@section('title1', "Portail des bénévoles de Côte d'Ivoire - Gestion des attestations")
@section('bigTitle', 'Gestion des notifications')
@section('title2', 'Consultez mes notifications')
@section('content')
<section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Liste de mes notiification</h5>

            @foreach (auth()->user()->notifications as $notification)
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <a class="d-flex align-items-center text-decoration-none {{ $notification->data['couleur'] }}" href="{{ $notification->data['url'] }}">
                        <div class="icon-container me-3">
                            <i class="{{ $notification->data['icon'] }} fa-2x"></i>
                        </div>
                        <div class="message-container">
                            <h5 class="mb-0">{{ $notification->data['message'] }}</h5>
                        </div>
                    </a>
                </div>
            </div>
        @endforeach


          </div>
        </div>

      </div>
    </div>
  </section>
@endsection
