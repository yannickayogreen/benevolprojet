@extends('layout.masterBenevole')
@section('title1', "Portail des bénévoles de Côte d'Ivoire - Gestion des missions")
@section('bigTitle', 'Gestion des missions')
@section('title2', 'Consultez les détails de la mission sélectionnée')
@section('content')
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card p-3">
                    <div class="pagetitle d-flex justify-content-between align-items-center">

                        <a href="{{ url()->previous() }}" type="button" class="btn btn-outline-secondary"><i
                                class="bi bi-arrow-left m-1"></i> retour à la liste
                        </a>
                    </div>
                    <!-- End Page Title -->
                    <div class="card-body">
                        <div class="table">

                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection
