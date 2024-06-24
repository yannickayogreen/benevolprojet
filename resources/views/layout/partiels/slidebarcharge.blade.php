<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item">
            <a class="nav-link {{ $route != 'structures.index' ? 'collapsed' : '' }}"
                href="{{ route('structures.index') }}">
                <i class="bi bi-house"></i>
                <span>Tableau de bord</span>
            </a>
        </li><!-- End Dashboard Nav -->

        <li class="nav-item">
            <a class="nav-link {{in_array($route,$chargeMission) ? '' : 'collapsed'}}" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-calendar2-check-fill"></i><span>Gestion des missions</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-nav" class="nav-content collapse  {{in_array($route,$chargeMission) ? 'show' : ''}} " data-bs-parent="#sidebar-nav">

                <li>

                    <ul id="components-nav1" class="nav-content collapse1 " data-bs-parent="#sidebar-nav1">

                        <li>
                            <a href="{{route('mission_en_attente')}}" class={{$route=='mission_en_attente'?'active':''}}>
                                <i class="bi bi-circle"></i><span>missions en attentes</span>
                            </a>
                            <a href="{{route('mission_accepte')}}" class={{$route=='mission_accepte'?'active':''}}>
                                <i class="bi bi-circle"></i><span>missions acceptées</span>
                            </a>
                            <a href="{{route('liste_mission_refuser')}}" class={{$route=='liste_mission_refuser'?'active':''}}>
                                <i class="bi bi-circle"></i><span>missions refusées</span>
                            </a>
                            <a href="{{route('mission_en_cours')}}" class={{$route=='mission_en_cours'?'active':''}}>
                                <i class="bi bi-circle"></i><span>missions en exécution</span>
                            </a>
                            <a href="{{route('liste_mission_terminer')}}" class={{$route=='liste_mission_terminer'?'active':''}}>
                                <i class="bi bi-circle"></i><span>missions terminées</span>
                            </a>
                        </li>

                    </ul>
                </li>
            </ul>
        </li>

        <li class="nav-item">
            <a class="nav-link {{in_array($route,$chargeBenevole) ? '' : 'collapsed'}}" data-bs-target="#components-nav1" data-bs-toggle="collapse" href="#">
                <i class="bi bi-menu-button-wide"></i><span>Gestion des benevoles</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-nav1" class="nav-content collapse {{in_array($route,$chargeBenevole) ? 'show' : ''}} " data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{route('liste_benevole_structure')}}" class={{$route=='liste_benevole_structure'?'active':''}}>
                        <i class="bi bi-circle"></i><span>Liste des bénevoles</span>
                    </a>
                </li>
                <li>

                    <a href="#">
                        <i class="bi bi-circle"></i><span>Historiques des missions</span>
                    </a>
                </li>



            </ul>
        </li>

        <li class="nav-item">
            <a class="nav-link {{$route=='add_catégorie_view' ? '' : 'collapsed'}}" href="{{route('add_catégorie_view')}}">
                <i class="bi bi-bookmarks-fill"></i>
                <span>Liste des catégories </span>
            </a>
        </li>

        <!-- End Components Nav -->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#">
                <i class="bi bi-journal-text"></i>
                <span>Initier envoie des attestations</span>
            </a>
        </li>


    </ul>

</aside><!-- End Sidebar-->
