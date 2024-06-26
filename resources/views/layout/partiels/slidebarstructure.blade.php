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
                    <a href="{{ route('structure.missions.index') }}" class="{{$route=='structure.missions.index' ? 'active' : ''}}">
                      <i class="bi bi-layout-text-window-reverse"></i><span>Mes missions proposées</span>
                    </a>
                  </li>
                  <li>
                    <a href="/structure/missions/refusee" class="{{$route=='structure.missions.refusee' ? 'active' : ''}}">
                      <i class="bi bi-layout-text-window-reverse"></i><span>Mes missions refusées</span>
                    </a>
                  </li>
                  <li>
                    <a href="/structure/missions/acceptee" class="{{$route=='structure.missions.acceptee' ? 'active' : ''}}">
                      <i class="bi bi-layout-text-window-reverse"></i><span>Mes missions validées</span>
                    </a>
                  </li>
                  <li>
                    <a href="{{ route('structure.missions.terminee') }}" class="{{$route=='structure.missions.terminee' ? 'active' : ''}}">
                      <i class="bi bi-layout-text-window-reverse"></i><span>Mes missions clôturées</span>
                    </a>
                  </li>
                  <li>
                    <a href="{{ route('structure.missions.create') }}" class="{{$route=='structure.missions.create' ? 'active' : ''}}">
                      <i class="bi bi-person"></i><span>Ajouter une mission</span>
                    </a>
                  </li>
                  <li>
                    <a href="{{ route('structure.missions.parametree') }}" class="{{$route=='structure.missions.parametree' ? 'active' : ''}}">
                      <i class="bi bi-layout-text-window-reverse"></i><span>Paramétrer les missions</span>
                    </a>
                  </li>




            </ul>
        </li>


        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#components-nav1" data-bs-toggle="collapse" href="#">
                <i class="bi bi-people-fill"></i><span>Gestion des bénévoles</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-nav1" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('structure.missions.index') }}">
                        <i class="bi bi-circle"></i><span>Inscrits / Missions</span>
                    </a>
                </li>

            </ul>
        </li>


        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#components-nav2" data-bs-toggle="collapse" href="#">
                <i class="bi bi-graph-up"></i><span>Les statistiques</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-nav2" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('structure.missions.index') }}">
                        <i class="bi bi-circle"></i><span>Benevoles</span>
                    </a>
                    <a href="{{ route('structure.missions.index') }}">
                        <i class="bi bi-circle"></i><span>Missions</span>
                    </a>
                </li>


            </ul>

        </li>
        <li class="nav-heading">Options</li>

        <li class="nav-item">
          <a class="nav-link collapsed" href="{{ route('structure.profile') }} ">
            <i class="bi bi-person"></i>
            <span>Votre compte</span>
          </a>
        </li><!-- End Profile Page Nav -->

        <li class="nav-item">
          <a class="nav-link collapsed" href="faq.html">
            <i class="bi bi-question-circle"></i>
            <span>F.A.Q</span>
          </a>
        </li><!-- End F.A.Q Page Nav -->

        <li class="nav-item">
          <a class="nav-link collapsed" href="{{ route('structure.contact') }}">
            <i class="bi bi-envelope"></i>
            <span>Contactez le support</span>
          </a>
        </li><!-- End Contact Page Nav -->


        <!-- End Components Nav -->




    </ul>

</aside><!-- End Sidebar-->
