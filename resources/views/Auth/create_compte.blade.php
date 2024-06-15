@extends('layout.masterlogin')
@section('content')

<main>
    <div class="container">
      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-8 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <div class="d-flex justify-content-center py-4">
                <a href="index.html" class="logo d-flex align-items-center w-auto">
                  <img src="assets/img/logo.png" alt="">
                  <span class="d-none d-lg-block">EbuGroup</span>
                </a>
              </div><!-- End Logo -->

              <div class="card mb-3">

                <div class="card-body">

                  <div class="pt-4 pb-2">
                    <h5 class="card-title text-center pb-0 fs-4">Création de compte  </h5>
                    <p class="text-center small">veuillez entrer vos informations </p>
                  </div>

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

                  <form action="{{ route('inscription') }}" method="post" class="row g-3">
                    @csrf
                    <div class="col-12">
                      <label for="inputNanme4" class="form-label">Nom </label>
                      <input type="text" name="nom" class="form-control" id="inputNanme4"  placeholder="entrer votre nom ">
                    </div>
                    <div class="col-12">
                        <label for="inputNanme4" class="form-label">Prénom </label>
                        <input type="text" name="prenoms" class="form-control" id="inputNanme4"  placeholder="entrer votre prénom ">
                      </div>
                      <div class="col-12">
                        <label for="inputNanme4" class="form-label">Contact </label>
                        <input type="text" name="contact" class="form-control" id="inputNanme4"  placeholder="entrer votre numéro de téléphone ">
                      </div>
                      <div class="col-12">
                        <label for="inputNanme4" class="form-label">Lieu de residence  </label>
                        <input type="text" name="lieu_residence" class="form-control" id="inputNanme4"  placeholder="entrer votre numéro de téléphone ">
                      </div>
                      <div class="col-12">
                        <label for="inputEmail4" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" id="inputEmail4" placeholder="entrer l'adresse email">
                      </div>
                      <div class="col-12">
                        <label for="inputPassword4" class="form-label">Mot de passe </label>
                        <input type="password" name="password" class="form-control" id="inputPassword4"  min="8" placeholder="entrer votre mot de passe ">
                      </div>
                      <div class="col-12">
                        <label for="inputPassword4" class="form-label">Confirmer mot de passe  </label>
                        <input type="password" name="password_confirmation" class="form-control" min="8" id="inputPassword4"  placeholder="entrer votre confirmer mot de passe ">
                      </div>
                      <div class="col-12">
                        <label for="inputNanme4" class="form-label">Date de naissance  </label>
                        <input type="date" name="date_naissance" class="form-control" id="inputNanme4"  placeholder="entrer votre date de naissance ">
                      </div>
                      <div class="col-12">
                        <label for="inputNanme4" class="form-label">Lieu de naissance  </label>
                        <input type="text" name="lieu_naissance" class="form-control" id="inputNanme4"  placeholder="entrer votre lieu de naissance ">
                      </div>
                      <div class="col-12">
                        <label for="inputNanme4" class="form-label">Compétences </label>
                        <div class="row ">
                            <div class="col-sm-10 offset-sm-1">
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Informatique" name="competences[]" id="gridCheck1">
                                <label class="form-check-label" for="gridCheck1">
                                    Informatique
                                </label>
                              </div>
                            </div>
                          </div>

                          <div class="row mb-3">
                            <div class="col-sm-10 offset-sm-1">
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Education" name="competences[]" id="gridCheck1">
                                <label class="form-check-label" for="gridCheck1">
                                    Education
                                </label>
                              </div>
                            </div>
                          </div>

                          <div class="row mb-3">
                            <div class="col-sm-10 offset-sm-1">
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Environnement" name="competences[]" id="gridCheck1">
                                <label class="form-check-label" for="gridCheck1">
                                    Environnement
                                </label>
                              </div>
                            </div>
                          </div>

                          <div class="row mb-3">
                            <div class="col-sm-10 offset-sm-1">
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Agriculture" name="competences[]" id="gridCheck1">
                                <label class="form-check-label" for="gridCheck1">
                                    Agriculture
                                </label>
                              </div>
                            </div>
                          </div>

                          <div class="row mb-3">
                            <div class="col-sm-10 offset-sm-1">
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Développement communautaire" name="competences[]" id="gridCheck1">
                                <label class="form-check-label" for="gridCheck1">
                                    Développement communautaire
                                </label>
                              </div>
                            </div>
                          </div>

                          <div class="row mb-3">
                            <div class="col-sm-10 offset-sm-1">
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Développement économique et social" name="competences[]" id="gridCheck1">
                                <label class="form-check-label" for="gridCheck1">
                                    Développement économique et social
                                </label>
                              </div>
                            </div>
                          </div>



                          <div class="row mb-3">
                            <div class="col-sm-10 offset-sm-1">
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Santé" name="competences[]" id="gridCheck1">
                                <label class="form-check-label" for="gridCheck1">
                                    Santé
                                </label>
                              </div>
                            </div>
                          </div>


                          <div class="row mb-3">
                            <div class="col-sm-10 offset-sm-1">
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Finance" name="competences[]" id="gridCheck1">
                                <label class="form-check-label" for="gridCheck1">
                                    Finance
                                </label>
                              </div>
                            </div>
                          </div>

                          <div class="row mb-3">
                            <div class="col-sm-10 offset-sm-1">
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Technique" name="competences[]" id="gridCheck1">
                                <label class="form-check-label" for="gridCheck1">
                                    Technique
                                </label>
                              </div>
                            </div>
                          </div>

                      </div>
                      <div class="col-12">
                        <label for="inputNanme4" class="form-label">Sexe </label>

                        <div class="row">
                            <div class="col">
                              <input class="form-check-input" name="sexe" type="radio"  id="gridRadios1" value="Masculin" checked>
                              <label class="form-check-label" for="gridRadios1">
                                Masculin
                              </label>
                            </div>
                            <div class="col">
                              <input class="form-check-input" name="sexe" type="radio"  id="gridRadios2" value="Feminin" >
                              <label class="form-check-label" for="gridRadios2">
                                Feminin
                              </label>
                            </div>

                          </div>
                      </div>

                      <div class="col-12">
                        <label for="inputNanme4" class="form-label">Etes-vous ivoirien ?  </label>

                        <div class="row">
                            <div class="col">
                                <input class="form-check-input" type="radio" name="nationalite" id="gridRadios3" value="Oui" checked>
                                <label class="form-check-label" for="gridRadios3">Oui</label>
                            </div>
                            <div class="col">
                                <input class="form-check-input" type="radio" name="nationalite" id="gridRadios4" value="Non">
                                <label class="form-check-label" for="gridRadios4">Non</label>

                            </div>

                          </div>
                      </div>


                      <div class="col-12">
                        <label for="inputNanme4" class="form-label">Etes-vous handicapé ?  </label>

                        <div class="row">
                            <div class="col">
                                <input class="form-check-input" type="radio" name="handicap" id="gridRadios3" value="Oui" checked>
                                <label class="form-check-label" for="gridRadios3">Oui</label>
                            </div>
                            <div class="col">
                                <input class="form-check-input" type="radio" name="handicap" id="gridRadios4" value="Non">
                                <label class="form-check-label" for="gridRadios4">Non</label>

                            </div>

                          </div>
                      </div>


                    <div class="col-12">
                      <label for="inputAddress" class="form-label">Pièce fournie</label>
                      <select type="text" name="piece" class="form-control" id="inputAddress">
                        <selected value="" >Choisir une pièce </selected>
                        <option value="CNI"> CNI </option>
                        <option value="Attestation d’identité" >Attestation d’identité </option>
                        <option value="Extrait de Naissance" >Extrait de Naissance </option>
                        <option value="Passport"> Passport </option>
                      </select>
                    </div>

                    <div class="col-12">
                        <label for="inputAddress" class="form-label">Numero de pièce </label>
                        <input type="text" name="num_piece" class="form-control" id="inputAddress" placeholder="Entrez le numéro votre piece">
                      </div>

                    <div class="col-6 text-center">
                      <button type="submit" class="btn btn-primary">Envoyé</button>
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
