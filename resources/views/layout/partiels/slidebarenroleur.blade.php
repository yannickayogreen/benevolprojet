<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item">
            <a class="nav-link {{$route != 'enroleur.dashboard' ? 'collapsed' : ''}}" href="{{route('enroleur.dashboard')}}">
                <i class="bi bi-grid"></i>
                <span>Accueil</span>
            </a>
        </li><!-- End Dashboard Nav -->

        <li class="nav-item">
            <a class="nav-link {{in_array($route,$missionenroleur) ? '' : 'collapsed'}}" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-menu-button-wide"></i><span>Gestion des missions</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-nav" class="nav-content collapse {{in_array($route,$missionenroleur) ? 'show' : ''}} " data-bs-parent="#sidebar-nav">

                <li>
                    <a href="{{ route('enroleur.missions.index') }}" class="{{$route=='enroleur.missions.index' ? 'active' : ''}}">
                      <i class="bi bi-layout-text-window-reverse"></i><span>Mes missions proposées</span>
                    </a>
                  </li>
                  <li>
                    <a href="{{ route('enroleur.missions.refusée') }}" class="{{$route=='enroleur.missions.refusee' ? 'active' : ''}}">
                      <i class="bi bi-layout-text-window-reverse"></i><span>Mes missions refusées</span>
                    </a>
                  </li>
                  <li>
                    <a href="{{ route('enroleur.missions.acceptée') }}" class="{{$route=='enroleur.missions.acceptee' ? 'active' : ''}}">
                      <i class="bi bi-layout-text-window-reverse"></i><span>Mes missions validées</span>
                    </a>
                  </li>
                  <li>
                    <a href="{{ route('enroleur.missions.terminee') }}" class="{{$route=='enroleur.missions.terminee' ? 'active' : ''}}">
                      <i class="bi bi-layout-text-window-reverse"></i><span>Mes missions clôturées</span>
                    </a>
                  </li>
                  <li>
                    <a href="{{ route('enroleur.missions.create') }}" class="{{$route=='enroleur.missions.create' ? 'active' : ''}}">
                      <i class="bi bi-person"></i><span>Ajouter une mission</span>
                    </a>
                  </li>
                  <li>
                    <a href="{{ route('enroleur.missions.parametree') }}" class="{{$route=='enroleur.missions.parametree' ? 'active' : ''}}">
                      <i class="bi bi-layout-text-window-reverse"></i><span>Paramétrer les missions</span>
                    </a>
                  </li>




            </ul>
        </li>


        <li class="nav-item">
            <a class="nav-link collapsed  {{in_array($route,$gestionenroleur) ? '' : 'collapsed'}}" data-bs-target="#components-nav1" data-bs-toggle="collapse" href="#">
                <i class="bi bi-people-fill"></i><span>Gestion des bénévoles</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-nav1" class="nav-content collapse  {{in_array($route,$gestionenroleur) ? 'show' : ''}}  " data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('enroleur.ajoutbenevevole') }}"  class="{{$route=='enroleur.ajoutbenevevole' ? 'active' : ''}}">
                        <i class="bi bi-circle"></i><span>Ajouter un bénévole</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('enroleur.liste_benevoles') }}" class="{{$route=='enroleur.liste_benevoles' ? 'active' : ''}}">
                      <i class="bi bi-layout-text-window-reverse"></i><span>Liste des bénévoles</span>
                    </a>
                  </li>

            </ul>
        </li>


        <!--li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#components-nav2" data-bs-toggle="collapse" href="#">
                <i class="bi bi-graph-up"></i><span>Les statistiques</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-nav2" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('enroleur.missions.index') }}">
                        <i class="bi bi-circle"></i><span>Benevoles</span>
                    </a>
                    <a href="{{ route('enroleur.missions.index') }}">
                        <i class="bi bi-circle"></i><span>Missions</span>
                    </a>
                </li>


            </ul>

        </li -->
        <li class="nav-heading">Options</li>

        <li class="nav-item">
          <a class="nav-link collapsed" href="/profile_benevole ">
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


        <!-- End Components Nav -->




    </ul>

</aside><!-- End Sidebar-->
