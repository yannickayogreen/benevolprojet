<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item">
            <a class="nav-link {{$route != 'structure.dashboard' ? 'collapsed' : ''}}" href="{{route('structure.dashboard')}}">
                <i class="bi bi-grid"></i>
                <span>Accueil</span>
            </a>
        </li><!-- End Dashboard Nav -->

        <li class="nav-item">
            <a class="nav-link {{in_array($route,$missionStructure) ? '' : 'collapsed'}}" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-menu-button-wide"></i><span>Gestion des missions</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-nav" class="nav-content collapse {{in_array($route,$missionStructure) ? 'show' : ''}} " data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('structure.missions.index') }}" class={{$route=='structure.missions.index'?'active':''}}>
                        <i class="bi bi-circle"></i><span>Toutes mes missions</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('structure.missions.create') }}" class={{$route=='structure.missions.create'?'active':''}}>
                        <i class="bi bi-circle"></i><span>Proposer une mission</span>
                    </a>
                </li>
            </ul>
        </li>
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#components-nav2" data-bs-toggle="collapse" href="#">
                <i class="bi bi-menu-button-wide"></i><span>Statistiques</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-nav2" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                <li>
                    <a href="#" class="">
                        <i class="bi bi-circle"></i><span>Missions</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="">
                        <i class="bi bi-circle"></i><span>Bénévoles</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- End Components Nav -->
        {{-- <li class="nav-item">
            <a class="nav-link collapsed" href="#">
                <i class="bi bi-journal-text"></i>
                <span>Consulter mes attestations</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" href="#">
                <i class="bi bi-journal-text"></i>
                <span>Bibliothéques des documentaires</span>
            </a>
        </li> --}}


    </ul>

</aside><!-- End Sidebar-->
