@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des bénévoles de Côte d'Ivoire")

@section('bigTitle', 'Gestion des enroleur')
@section('title2', "Ajouter un enroleur")
@section('content')
<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Ajouter un enroleur</h5>



                    <!-- Table with stripped rows -->
                    <div class="container">

                        <br>
                        <br>

                        <div class="card">
                          <div class="">
                            <div class="d-flex justify-content-center py-4">
                                <a href="" class="logo d-flex align-items-center w-auto">
                                  <span class="d-none d-lg-block">Création de compte stucture  </span>
                                </a>
                              </div>
                          </div>

                        <div class="card-body">




                        <livewire:adminenroleur/>

                    </div>
                </div>
            </div>
                    <!-- End Table with stripped rows -->

                </div>
            </div>
        </div>
</section>



@endsection
