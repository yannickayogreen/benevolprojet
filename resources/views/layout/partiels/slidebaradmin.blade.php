<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item">
            <a class="nav-link {{ $route != 'dashboard_administrateur' ? 'collapsed' : '' }}"
                href="{{ route('dashboard_administrateur') }}">
                <i class="bi bi-grid"></i>
                <span>Votre tableau de bord</span>
            </a>
        </li><!-- End Dashboard Nav -->
        <li class="nav-item">
            <a class="nav-link collapsed" href="/import_benevole">
              <i class="bi bi-person"></i>
              <span>Bénévoles du COCAN</span>
            </a>
          </li>

        <li class="nav-item">
            <a class="nav-link {{ in_array($route, $acteurAdmin) ? '' : 'collapsed' }}" data-bs-target="#components-nav"
                data-bs-toggle="collapse" href="#">
                <i class="bi bi-person-bounding-box"></i><span>Gestion des acteurs</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-nav" class="nav-content collapse {{ in_array($route, $acteurAdmin) ? 'show' : '' }}"
                data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('Ajoute_acteurView') }}"
                        class="{{ $route == 'Ajoute_acteurView' ? 'active' : '' }}">
                        <i class="bi bi-person"></i><span>Ajouter un acteur</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('liste_acteur') }}" class="{{ $route == 'liste_acteur' ? 'active' : '' }}">
                        <i class="bi bi-layout-text-window-reverse"></i><span>Paramétrer les acteurs</span>
                    </a>

                </li>

            </ul>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#components-nav1" data-bs-toggle="collapse" href="#">
                <i class="bi bi-people"></i><span>Gestion des benevoles</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-nav1" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                <li>
                    <a href="/Ajoute_benevoleVip_view">
                        <i class="bi bi-person"></i><span>Ajouter un bénévole ( VIP)</span>
                    </a>
                </li>
                <li>
                    <a href="/Liste_benevoleVip_view">
                        <i class="bi bi-circle"></i><span>Paramétrer les bénévoles</span>
                    </a>
                </li>


            </ul>
        </li>
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#enroleurs-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-person-badge"></i><span>Gestion des enrôleurs</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="enroleurs-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                <li>
                    <a href="/ajout_enroler">
                        <i class="bi bi-person"></i><span>Ajouter un enrôleur</span>
                    </a>
                </li>
                <li>
                    <a href="/parametrer_enroler">
                        <i class="bi bi-layout-text-window-reverse"></i><span>Paramétrer les enrôleurs</span>
                    </a>
                </li>
            </ul>
        </li>
        <!-- Mon descriptif de workflow -->
        <!-- Mon descriptif de workflow -->
        <!-- Mon descriptif de workflow -->
        <!-- Mon descriptif de workflow -->
        <!-- Mon descriptif de workflow -->
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#missions-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-journal-richtext"></i><span>Gestion des missions</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="missions-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                <li>
                    <a href="/Liste_mission_vip">
                        <i class="bi bi-layout-text-window-reverse"></i><span>Les missions proposées</span>
                    </a>
                </li>
                <li>
                    <a href="/ajouter_mission_vip_view">
                        <i class="bi bi-person"></i><span>Ajouter une mission (VIP)</span>
                    </a>
                </li>
                <li>
                    <a href="/parametrer_mission_vip_view">
                        <i class="bi bi-layout-text-window-reverse"></i><span>Paramétrer les missions</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Mon descriptif de workflow -->
        <!-- Mon descriptif de workflow -->
        <!-- Mon descriptif de workflow -->
        <!-- Mon descriptif de workflow -->
        <!-- Mon descriptif de workflow -->

        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#structuresdaccueil-nav" data-bs-toggle="collapse"
                href="#">
                <i class="bi bi-bank"></i><span>Gestion des structures</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="structuresdaccueil-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">


                <li>
                    <a href="/valide_attente">
                        <i class="bi bi-person"></i><span>Structure en attente de validation</span>
                    </a>
                </li>
                <li>
                    <a href="/structures_add">
                        <i class="bi bi-person"></i><span>Ajouter une structure</span>
                    </a>
                </li>
                <li>
                    <a href="/parametrer_structure_admin">
                        <i class="bi bi-layout-text-window-reverse"></i><span>Paramétrer les structures</span>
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
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#charts-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-bar-chart"></i><span>Statistiques</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="charts-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                <li>
                    <a href="/statistique_360">
                        <i class="bi bi-clipboard-data"></i><span>Statistiques 360°</span>
                    </a>
                </li>
                <li>
                    <a href="/statistique_benevole">
                        <i class="bi bi-clipboard-data"></i><span>Bénévoles</span>
                    </a>
                </li>
                <li>
                    <a href="/statistique_missions">
                        <i class="bi bi-clipboard-data"></i><span>Missions</span>
                    </a>
                </li>
                <li>
                    <a href="/statistique_structure">
                        <i class="bi bi-clipboard-data"></i><span>Structures d'accueil</span>
                    </a>
                </li>
            </ul>
        </li><!-- End Charts Nav -->

        <li class="nav-heading">Options</li>

        <li class="nav-item">
            <a class="nav-link collapsed" href="#">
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
