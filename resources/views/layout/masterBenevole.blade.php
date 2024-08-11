@php
    $profile = [
        'Benevole'=>'profile',
        'Responsable'=>'profile',
        'OSCN_structure'=>'profile',
        'OSCN_administrateur'=>'profile',
        'Enroleur'=>'profile',
        'Ministre'=>'profile',
    ];
    $dashboard = [
        'Benevole'=>'dashboard',
        'Responsable' => 'structure.dashboard',
        'OSCN_structure'=>'structures.index',
        'OSCN_administrateur'=>'dashboard_administrateur',
        'Enroleur'=>'enroleur.dashboard',
        'Ministre'=>'ministre.dashboard',


    ];
    $slidebar=[
        'Benevole'=>'layout.partiels.slidebarbenevole',
        'Responsable'=>'layout.partiels.slidebarstructure',
        'OSCN_structure'=>'layout.partiels.slidebarcharge',
        'OSCN_administrateur'=>'layout.partiels.slidebaradmin',
        'Enroleur'=>'layout.partiels.slidebarenroleur',
        'Ministre'=>'layout.partiels.slidebarministre',
    ];
    $user = Auth::user();
    $role = Auth::user()->role->nom;
    $route=Route::currentRouteName();
    $acteurAdmin=[
        'Ajoute_acteurView',
        'liste_acteur',
        'edit_acteurView'
    ];
    $chargeMission=[
        'mission_en_attente',
        'mission_en_cours',
        'liste_mission_terminer',
        'liste_mission_refuser',
        'detail_mission_structure',
        'mission_accepte'
    ];
    $chargeBenevole=[
        'liste_benevole_structure'
    ];
    $missionStructure=[
        'structure.missions.index',
        'structure.missions.create',
        'structure.missions.show',
        'structure.missions.acceptee',
        'structure.profile',
        'structure.missions.refusee',
        'structure.missions.terminee',
        'structure.missions.parametree',
    ];

    $missionenroleur=[

        'enroleur.missions.index',
        'enroleur.missions.create',
        'enroleur.missions.show',
        'enroleur.missions.acceptée',
        'enroleur.profile',
        'enroleur.missions.refusée',
        'enroleur.missions.terminee',
        'enroleur.missions.parametree',




    ];

    $gestionenroleur=[
     'enroleur.ajoutbenevevole',
     'enroleur.show_benevoles',
     'enroleur.liste_benevoles',

];
    $missions = [
        'missions.disponibles',
        'missions.show_mission',
        'missions.postulees',
        'missions.en_cours',
        'missions.terminees',
        'missions.refusees',
    ];


    $missionsministre = [
        'missions.disponibles',
        'missions.show_mission',
        'missions.postulees',
        'missions.en_cours',
        'missions.terminees',
        'missions.refusees',
    ];

@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">
    <link href="{{ asset('assets/img/logo1.png') }}" rel="icon">
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/quill/quill.snow.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/quill/quill.bubble.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/simple-datatables/style.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/wizard.css') }}" rel="stylesheet" id="bootstrap-css">

    <script src="{{asset('assets/js/jquery.js')}}"></script>

    <title>@yield('title1')</title>

</head>

@include('layout.partiels.header')
@include($slidebar[$role])

<main id="main" class="main">
    <div class="pagetitle">
        <h1>@yield('title1')</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route($dashboard[$role]) }}">Accueil</a></li>
                @if (!in_array($route,$dashboard))
                    <li class="breadcrumb-item">@yield('bigTitle')</li>
                @endif
                <li class="breadcrumb-item active">@yield('title2')</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->
    @include('layout.partiels.messages')
    @yield('content')
</main>

<footer id="footer" class="footer">

</footer><!-- End Footer -->



<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
        class="bi bi-arrow-up-short"></i></a>

<!-- Vendor JS Files -->

<script src="{{ asset('assets/vendor/apexcharts/apexcharts.min.js') }}"></script>
<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/vendor/chart.js/chart.umd.js') }}"></script>
<script src="{{ asset('assets/vendor/echarts/echarts.min.js') }}"></script>
<script src="{{ asset('assets/vendor/quill/quill.min.js') }}"></script>
<script src="{{ asset('assets/vendor/simple-datatables/simple-datatables.js') }}"></script>
<script src="{{ asset('assets/vendor/tinymce/tinymce.min.js') }}"></script>
<script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>
<script src="{{ asset('assets/js/pooper.js') }}"></script>
<!-- Template Main JS File -->
<script src="{{ asset('assets/js/main.js') }}"></script>

@livewireStyles
@livewireScripts
<script src="{{ mix('js/app.js') }}" ></script>
<script>

    setTimeout(function() {
        $('#success-alert').fadeOut('slow');
    }, 5000); // 5 seconds
</script>

<script>
    Echo.channel('notifications')
        .listen('.mission.propose', (e) => {
            console.log('ss received:', e);
           // Livewire.emit('mission.propose', event.message, event.icon, event.color, event.link);
        });
</script>
</body>

</html>
