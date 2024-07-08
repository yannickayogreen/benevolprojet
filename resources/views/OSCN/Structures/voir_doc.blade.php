@extends('layout.masterBenevole')
@if(Auth::User()->role_id==1)

@section('title1', "Bienvenue dans votre espace d'administration du portail des bénévoles de Côte d'Ivoire")
@section('bigTitle', 'Gestion des structures')
@section('title2', 'Voir document')


@endif

@if(Auth::User()->role_id == 7)

@section('title1', "Bienvenue dans votre espace d'administration du portail des Structures")
@section('bigTitle', 'Gestion des missions')
@section('title2', 'Voir document')

@endif


@if(Auth::User()->role_id==2)

@section('title1', 'Bienvenue dans votre espace OSCN chargé de structures et de missions')
@section('bigTitle', 'Gestion des missions')
@section('title2', 'Voir document')
@endif



@section('content')
<section class="section">
    <div class="row">
        <div class="col-lg-12">


            <div class="card p-3">
                <div class="pagetitle d-flex justify-content-between align-items-center">


                    <a href="{{url()->previous() }}"  type="button" class="btn btn-outline-secondary"><i
                        class="bi bi-arrow-left m-1"></i> retour à la liste
                </a>



                </div>
                <div class="card-body">
                    <div class="col-12">
                        <br>
                        <h4 for="password" class="text-center"><strong>Voir document</strong> </h4>
                        <br>



                        <iframe type="application/pdf" src="{{ $url }}" style="width: 100%; height: 80vh;" frameborder="0"></iframe>


                </div>







                </div>


                <!-- End Default Table Example -->
            </div>
        </div>

    </div>
</section>
@endsection
