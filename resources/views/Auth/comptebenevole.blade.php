@extends('layout.masterlogin')
@section('content')

<main style="background-color: white">
    <div class="w-100 text-center ">
        <div class="row ">

            <div class="col-6 d-none d-md-flex" style="
                background-image: url('{{ asset('assets/img/logo1.png') }}');
                 background-size: cover; background-repeat: no-repeat;
                  background-position: center; height: 100vh;
                  background-position-x: 80%;
                 background-position-y: 50%;

                 display: -ms-flexbox;
                    display: flex;
                  ">
            </div>


            <div class="col-md-6 d-flex align-items-center justify-content-center">

                <div class="container">
                    <div class="row">
                <div class="text-center">

                </div>
            </div>
            <br/>
            <div class="row">
                <h2>Bienvenue sur l'espace de création de compte des bénévoles de la CAN</h2>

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
                  <form method="POST" action="/create_benevole" class="row g-3 needs-validation">
                    @csrf

                    <div class="col-12">
                      <label for="yourUsername" class="form-label">Entrer le numéro de votre carte CNI</label>
                      <div class="input-group has-validation">
                        <input type="text" name="cni"  class="form-control" id="yourUsername" required>
                        <div class="invalid-feedback">Veuillez entrer votre numero .</div>
                      </div>
                    </div>
                    <div class="col-12">
                      <label for="yourUsername" class="form-label">Entrer votre numéro de téléphone inscrit sur le site COCAN</label>
                      <div class="input-group has-validation">
                        <input type="number" name="contact"  class="form-control" id="yourUsername" required>
                        <div class="invalid-feedback">Veuillez entrer votre numero .</div>
                      </div>
                    </div>
                    <div class="col-12">
                      <label for="yourUsername" class="form-label">Entrer votre Email</label>
                      <div class="input-group has-validation">
                        <input type="email" name="email"  class="form-control" id="yourUsername" required>
                        <div class="invalid-feedback">Veuillez entrer votre numero .</div>
                      </div>
                    </div>
                    <div class="col-12">
                      <label for="yourPassword" class="form-label">Mot de passe</label>
                      <input type="password" name="password" class="form-control" id="yourPassword" required>
                      <div class="invalid-feedback">Veuillez entrer votre mot de passe </div>
                    </div>
                    <div class="col-12">
                        <label for="yourPassword" class="form-label">Confirmer le mot de passe</label>
                        <input type="password" name="password_confirmation" class="form-control" id="yourPassword" required>
                        <div class="invalid-feedback">Veuillez entrer votre mot de passe </div>
                      </div>



                    <div class="col-12">
                      <button class="btn btn-success w-100" type="submit">S'inscrire</button>
                    </div>
                    <div class="col-12">
                      <p class="small mb-0">Vous etes pas un benevole COCAN ? <a href="/create_compte">Créer un compte</a></p>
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
