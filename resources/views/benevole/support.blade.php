@extends('layout.masterBenevole')
@section('title1', "Bienvenue dans votre espace d'administration du portail des bénévoles de Côte d'Ivoire")
@section('bigTitle', 'Gestion des attestations')
@section('title2', 'Consultez vos attestations')
@section('content')
<section class="section contact">

    <div class="row gy-4">

      <div class="col-xl-6">

        <div class="row">
          <div class="col-lg-6">
            <div class="info-box card">
              <i class="bi bi-geo-alt"></i>
              <h3>Address</h3>
              <p>ABIDJAN - COCODY,<br>Riviera palmeraie 9ème tranche</p>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="info-box card">
              <i class="bi bi-telephone"></i>
              <h3>Contactez-nous</h3>
              <p>+225-07-02-67-67-67<br>+225-27-22-51-08-40</p>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="info-box card">
              <i class="bi bi-envelope"></i>
              <h3>Ecrivez-nous</h3>
              <p>benevoles@oscn.ci<br>bonjour@oscn.ci</p>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="info-box card">
              <i class="bi bi-clock"></i>
              <h3>Horaires d'ouvertures</h3>
              <p>Lundi - Vendredi<br>7:30 - 16:30</p>
            </div>
          </div>
        </div>

      </div>

      <div class="col-xl-6">
        <div class="card p-4">
          <form action="forms/contact.php" method="post" class="php-email-form">
            <div class="row gy-4">

              <div class="col-md-6">
                <input type="text" name="name" class="form-control" placeholder="Nom(s)" required>
              </div>

              <div class="col-md-6">
                <input type="text" name="name" class="form-control" placeholder="Prénom(s)" required>
              </div>

              <div class="col-md-6 ">
                <input type="text" class="form-control" name="mobile" placeholder="Votre mobile" required>
              </div>

              <div class="col-md-6 ">
                <input type="email" class="form-control" name="email" placeholder="Adresse e-mail" required>
              </div>

              <div class="col-md-12">
                <input type="text" class="form-control" name="subject" placeholder="Objet" required>
              </div>

              <div class="col-md-12">
                <textarea class="form-control" name="message" rows="6" placeholder="Saisissez votre message" required></textarea>
              </div>

              <div class="col-md-12 text-center">
                <div class="loading">Chargement</div>
                <div class="error-message"></div>
                <div class="sent-message">Votre message é bien été envoyé. Merci!</div>

                <button type="submit">Envoyer message</button>
              </div>

            </div>
          </form>
        </div>

      </div>

    </div>

  </section>
@endsection
