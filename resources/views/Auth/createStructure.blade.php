@extends('layout.masterlogin')
@section('content')

<main>
    <div class="w-100">

      <section class="section register d-flex f align-items-center justify-content-center ">
        <div class="w-100">
            <div class="row">
            <div class="navbar navbar-expand-lg " style="background-color: white">
                <div class="container">
                    <a class="navbar-brand" href="#">
                        <img src="{{ asset('assets/img/logo1.png') }}" alt="Logo" style="height: 60px;">
                    </a>

                    <div class="justify-content-end" id="navbarNav">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a class="btn btn-success" href="/login">Se connecter</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <br>
            <br>
          <div class="row justify-content-center">

            <div class="col-lg-12 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <!-- End Logo -->
              <br>
              <br>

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




                  <div id="success-alert">
                    @if (Session('success'))
                        <div class="alert alert-success text-center alert-dismissible fade show"
                            role="alert">
                            <i class="bi bi-check-circle me-1"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (Session('errors'))
                        <div class="alert alert-danger text-center alert-dismissible fade show"
                            role="alert">
                            <i class="bi bi-exclamation-octagon me-1"></i>
                            {{ session('errors') }}
                        </div>
                    @endif
                  </div>

                  <livewire:structure-view/>
              </div>
            </div>

 <br>

 <br>

 <br>

            </div>
          </div>
        </div>

      </section>

    </div>
  </main>

@endsection
