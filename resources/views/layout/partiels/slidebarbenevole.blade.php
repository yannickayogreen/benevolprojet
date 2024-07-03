<?php

$user = Auth::user();
$isChef = $user->missions()->wherePivot('chef', true)->exists();

?>

<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item">
            <a class="nav-link {{ $route != 'dashboard' ? 'collapsed' : '' }}" href="/dashboard_benevole">
                <i class="bi bi-grid"></i>
                <span>Tableau de bord</span>
            </a>
        </li><!-- End Dashboard Nav -->

        <li class="nav-item">
            <a class="nav-link {{ in_array($route, $missions) ? '' : 'collapsed' }}" data-bs-target="#components-nav"
                data-bs-toggle="collapse" href="#">
                <i class="bi bi-menu-button-wide"></i><span>Gestion des missions</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-nav" class="nav-content collapse {{ in_array($route, $missions) ? 'show' : '' }} "
                data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('missions.disponibles') }}"
                        class={{ $route == 'missions.disponibles' ? 'active' : '' }}>
                        <i class="bi bi-circle"></i><span>Consulter les missions disponibles</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('missions.postulees') }}"
                        class={{ $route == 'missions.postulees' ? 'active' : '' }}>
                        <i class="bi bi-circle"></i><span>Consulter les missions en attente</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('missions.en_cours') }}"
                        class={{ $route == 'missions.en_cours' ? 'active' : '' }}>
                        <i class="bi bi-circle"></i><span>Consulter les missions en cours</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('missions.terminees') }}"
                        class={{ $route == 'missions.terminees' ? 'active' : '' }}>
                        <i class="bi bi-circle"></i><span>Consulter les missions terminées</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('missions.refusees') }}"
                        class={{ $route == 'missions.refusees' ? 'active' : '' }}>
                        <i class="bi bi-circle"></i><span>Consulter les missions qui vous ont été refusées</span>
                    </a>
                </li>
        </li>
    </ul>
    </li>

    <!-- End Components Nav -->
    <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#inscriptions-nav" data-bs-toggle="collapse" href="#">
            <i class="bi bi-trophy"></i><span>Gestion des attestations</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="inscriptions-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
            <li>
                <a href="/mesattestations">
                    <i class="bi bi-trophy"></i><span>Mes attestations</span>
                </a>
            </li>
        </ul>
    </li>
    @if($isChef)
    <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#chefdequipe-nav" data-bs-toggle="collapse" href="#">
            <i class="bi bi-person-check"></i><span>Chef d'équipe</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="chefdequipe-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
            <li>
                <a href="/pointage">
                    <i class="bi bi-file-earmark-diff"></i><span>Pointage</span>
                </a>
            </li>
        </ul>
    </li>
    @endif
    <!-- Mon descriptif de workflow -->
    <!-- Mon descriptif de workflow -->

    <li class="nav-heading">Options</li>

    <li class="nav-item">
        <a class="nav-link collapsed" href="{{route('profile')}}">
            <i class="bi bi-person"></i>
            <span>Votre compte</span>
        </a>
    </li><!-- End Profile Page Nav -->

    <li class="nav-item">
        <a class="nav-link collapsed" href="/faq">
            <i class="bi bi-question-circle"></i>
            <span>F.A.Q</span>
        </a>
    </li><!-- End F.A.Q Page Nav -->

    <li class="nav-item">
        <a class="nav-link collapsed" href="/support">
            <i class="bi bi-envelope"></i>
            <span>Contactez le support</span>
        </a>
    </li><!-- End Contact Page Nav -->

    </ul>

</aside><!-- End Sidebar-->
