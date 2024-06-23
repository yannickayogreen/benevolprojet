<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item">
            <a class="nav-link {{$route != 'dashboard_administrateur' ? 'collapsed' : ''}}" href="{{route('dashboard_administrateur')}}">
                <i class="bi bi-grid"></i>
                <span>Accueil</span>
            </a>
        </li><!-- End Dashboard Nav -->
        <li class="nav-item">
            <a class="nav-link {{in_array($route,$acteurAdmin) ? '' : 'collapsed'}}" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-menu-button-wide"></i><span>Gestion des acteurs</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-nav" class="nav-content collapse {{in_array($route,$acteurAdmin) ? 'show' : ''}}" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{route('Ajoute_acteurView')}}" class="{{$route == 'Ajoute_acteurView' ? 'active' : ''}}">
                        <i class="bi bi-circle"></i><span>Creation des acteurs</span>
                    </a>
                </li>
                <li>
                    <a href="{{route('liste_acteur')}}" class="{{$route == 'liste_acteur' ? 'active' : ''}}">
                        <i class="bi bi-circle"></i><span>Liste des acteurs</span>
                    </a>

                </li>

            </ul>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#components-nav1" data-bs-toggle="collapse" href="#">
                <i class="bi bi-menu-button-wide"></i><span>Gestion des benevoles</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-nav1" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                <li>
                    <a href="#">
                        <i class="bi bi-circle"></i><span>Liste des bénevoles</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i class="bi bi-circle"></i><span>Boite de réponses</span>
                    </a>
                </li>

            </ul>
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
