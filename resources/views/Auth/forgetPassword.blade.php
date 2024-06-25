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
                            <div class="col-lg-12 col-md-6 d-flex flex-column align-items-center justify-content-center">

                                <div class="d-flex justify-content-center py-4">
                                    <a href="" class="logo d-flex align-items-center w-auto">
                                        <span class="d-none d-lg-block">Mot de passe oublié </span>
                                    </a>
                                </div><!-- End Logo -->

                                <div class="card mb-3">

                                    <div class="card-body">



                                        <div id="success-alert pt-3">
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

                                        <form action="{{route('password.email')}}" method="post" class="row g-3">
                                            @csrf
                                            <div class="col-12 pt-3">
                                                <label for="inputNanme4" class="form-label ">Entrer votre email </label>
                                                <input type="email" name="email" class="form-control" id="inputNanme4">
                                            </div>

                                            <div class="col-6 text-center">
                                                <button type="submit" class="btn btn-primary">Envoyer code</button>
                                                <button type="reset" class="btn btn-secondary">Reset</button>
                                            </div>
                                        </form><!-- Vertical Form -->
                                    </div>
                                </div>

                                <div class="credits">
                                    <!-- All the links in the footer should remain intact. -->
                                    <!-- You can delete the links only if you purchased the pro version. -->
                                    <!-- Licensing information: https://bootstrapmade.com/license/ -->
                                    <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/ -->
                                    Designed by <a href="#">EbuGroupMade</a>
                                </div>

                            </div>
                        </div>
                    </div>

            </section>

        </div>
    </main>
@endsection
