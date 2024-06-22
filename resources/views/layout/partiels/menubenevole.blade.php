<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item">
            <a class="nav-link collapsed" href="/dashboard_benevole">
                <i class="bi bi-grid"></i>
                <span>Accueil</span>
            </a>
        </li><!-- End Dashboard Nav -->

        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-menu-button-wide"></i><span>Gestion des missions</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('missions.disponibles') }}">
                        <i class="bi bi-circle"></i><span>Consulter les missions disponibles</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('missions.postulees') }}">
                        <i class="bi bi-circle"></i><span>Consulter les missions en attente</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('missions.en_cours') }}">
                        <i class="bi bi-circle"></i><span>Consulter les missions en cours</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('missions.terminees') }}">
                        <i class="bi bi-circle"></i><span>Consulter les missions terminées</span>
                    </a>
                </li>
                <li>
                    <a href="{{route('missions.refusees')}}">
                        <i class="bi bi-circle"></i><span>Consulter les missions qui vous ont été refusées</span>
                    </a>
                </li>
                </li>
            </ul>
        </li>

        <!-- End Components Nav -->
        <li class="nav-item">
            <a class="nav-link collapsed" href="/dashboard_benevole">
                <i class="bi bi-journal-text"></i>
                <span>Consulter mes attestations</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" href="/dashboard_benevole">
                <i class="bi bi-journal-text"></i>
                <span>Bibliothéques des documentaires</span>
            </a>
        </li>


    </ul>

</aside><!-- End Sidebar-->
