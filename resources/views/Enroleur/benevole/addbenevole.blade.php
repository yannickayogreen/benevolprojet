@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des Enroleur")@section('bigTitle', 'Gestion des acteurs')
@section('title2', "Ajouter un acteur")
@section('content')
    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Ajouter un acteur</h5>



                        <!-- Table with stripped rows -->
                        <div class="container">




                            <livewire:enroleur/>
                        </div>
                        <!-- End Table with stripped rows -->

                    </div>
                </div>
            </div>
    </section>




@endsection
