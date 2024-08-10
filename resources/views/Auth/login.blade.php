@extends('layout.masterlogin')
@section('content')

<main style="background-color: white">
    <div class="w-100 text-center ">
        <div class="row ">

            <div id="carouselExample" class="carousel slide col-8 d-none d-md-flex" data-ride="carousel" data-interval="4000">
                <div class="carousel-inner" style="height: 100vh;">
                    <div class="carousel-item active" style="
                        background-image: url('{{ asset('assets/img/login/img1.png') }}');
                        background-size: cover;
                        background-repeat: no-repeat;
                        background-position: center;
                        background-position-x: 90%;
                        background-position-y: 100%;
                        height: 100vh;
                    ">
                    </div>
                    <div class="carousel-item" style="
                        background-image: url('{{ asset('assets/img/login/img2.png') }}');
                        background-size: cover;
                        background-repeat: no-repeat;
                        background-position: center;
                        background-position-x: 90%;
                        background-position-y: 100%;
                        height: 100vh;
                    ">

                    </div>

                    <div class="carousel-item" style="
                    background-image: url('{{ asset('assets/img/login/img4.jpg') }}');
                    background-size: cover;
                    background-repeat: no-repeat;
                    background-position: center;
                    background-position-x: 20%;
                    background-position-y: 10%;
                    height: 100vh;
                ">

                </div>


                <div class="carousel-item" style="
                background-image: url('{{ asset('assets/img/login/img5.jpg') }}');
                background-size: cover;
                background-repeat: no-repeat;
                background-position: center;
                background-position-x: 90%;
                background-position-y: 100%;
                height: 100vh;
            ">

            </div>

            <div class="carousel-item" style="
            background-image: url('{{ asset('assets/img/login/img6.jpg') }}');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            background-position-x: 90%;
            background-position-y: 100%;
            height: 100vh;
        ">

        </div>

                </div>
            </div>




            <div class="col-md-4 d-flex align-items-center justify-content-center">

                <div class="container">
                    <div class="row">
                <div class="text-center">
                    <img src="{{ asset('assets/img/logo1.png') }}" class="img-fluid" style="
                        height: auto;
                        margin-top: 20px;
                        max-width: 30%;
                    "/>
                </div>
            </div>
            <br/>
            <div class="row">
                <h2> Se Connecter</h2>

            </div>
            <div class="row">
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
                </div>
                <div class="container d-flex justify-content-center " >
                  <div class=" row justify-content-center">
                  <form method="POST" action="/login" class="row g-3 needs-validation">
                    @csrf
                    <div class="col-12">
                      <label for="yourUsername" class="form-label">Email</label>
                      <div class="input-group has-validation">
                        <input type="text" name="email"  class="form-control" id="yourUsername" required>
                        <div class="invalid-feedback">Veuillez entrer votre email.</div>
                      </div>
                    </div>
                    <div class="col-12">
                      <label for="yourPassword" class="form-label">Mot de passe</label>
                      <input type="password" name="password" class="form-control" id="yourPassword" required>
                      <div class="invalid-feedback">Veuillez entrer votre mot de passe </div>
                    </div>

                    <div class="col justify-content-end">
                        <div class="justify-content-end" style="font:sans-serif;">

                        <a style="padding-left:50%" class="small mb-0" href="{{route('password.request')}}">Mot de passe oublié</a>
                        </div>
                    </div>

                    <div class="col-12">
                      <button class="btn btn-success w-100" type="submit">Se connecter</button>
                    </div>
                    <div class="col-12">
                      <p class="small mb-0">Vous n'avez pas de compte ? <a href="/create_compte">Créer un compte</a></p>
                    </div>
                  </form>
                </div>
            </div>
            </div>
        </div>




            </div>
        </div>
    </div>
</main>

@endsection
