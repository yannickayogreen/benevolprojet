<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item">
            <a class="nav-link {{ $route != 'structures.index' ? 'collapsed' : '' }}"
                href="{{ route('structures.index') }}">
                <i class="bi bi-house"></i>
                <span>Tableau de bord</span>
            </a>
        </li>

        <!-- End Dashboard Nav -->


        <li class="nav-item">
            <a class="nav-link " data-bs-target="#components-nav2" data-bs-toggle="collapse">
                <i class="bi bi-journal-richtext"></i><span>Gestion des missions</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-nav2" class="nav-content collapse" data-bs-parent="#sidebar-nav">

                            <a href="{{route('mission_en_attente')}}" >
                                <i class="bi bi-layout-text-window-reverse"></i><span>les missions proposées</span>
                            </a>
                            <a href="{{route('mission_en_cours')}}" >
                                <i class="bi bi-layout-text-window-reverse"></i><span>les missions en cours</span>
                            </a>
                            <a href="{{route('liste_mission_refuser')}}" >
                                <i class="bi bi-layout-text-window-reverse"></i><span>les missions annulées</span>
                            </a>
                            <a href="/mission_accepte" >
                                <i class="bi bi-layout-text-window-reverse"></i><span>les missions validées</span>
                            </a>




                            <a href="/mission_lancer" >
                                <i class="bi bi-layout-text-window-reverse"></i><span>les missions à lancer</span>
                            </a>
                            <a href="/liste_mission_terminer" >
                                <i class="bi bi-layout-text-window-reverse"></i><span>les missions teminées</span>
                            </a>
                            <a href="/liste_mission_cloturer" >
                                <i class="bi bi-layout-text-window-reverse"></i><span>les missions cloturées</span>
                            </a>



                            <a href="{{route('mission_accepte')}}" >
                                <i class="bi bi-person"></i><span>Ajouter une mission (VIP)</span>
                            </a>
                            <a href="" >
                                <i class="bi bi-layout-text-window-reverse"></i><span>Paramétrer les missions</span>
                            </a>

                    </ul>
                </li>


        <li class="nav-item">
            <a class="nav-link " data-bs-target="#components-nav4" data-bs-toggle="collapse" >
                <i class="bi bi-bank"></i><span>Gestion des structures</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-nav4" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{route('liste_benevole_structure')}}" class={{$route=='liste_benevole_structure'?'active':''}}>
                        <i class="bi bi-person"></i><span>Ajouter une structure</span>
                    </a>
                </li>
                <li>

                    <a href="#">
                        <i class="bi bi-layout-text-window-reverse"></i><span>Paramétrer les structures</span>
                    </a>
                </li>



            </ul>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#charts-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-bar-chart"></i><span>Statistiques</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="charts-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
              <li>
                <a href="statistiquesgenerales.html">
                  <i class="bi bi-clipboard-data"></i><span>Statistiques 360°</span>
                </a>
              </li>
              <li>
                <a href="statistiquesgenerales-missions.html">
                  <i class="bi bi-clipboard-data"></i><span>Missions</span>
                </a>
              </li>
              <li>
                <a href="statistiquesgenerales-structuresdaccueil.html">
                  <i class="bi bi-clipboard-data"></i><span>Structures d'accueil</span>
                </a>
              </li>
            </ul>
          </li><!-- End Charts Nav -->

          <li class="nav-heading">Options</li>

          <li class="nav-item">
            <a class="nav-link collapsed" href="monprofil.html">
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
            <a class="nav-link collapsed" href="contactezlesupport.html">
              <i class="bi bi-envelope"></i>
              <span>Contactez le support</span>
            </a>
          </li><!-- End Contact Page Nav -->

    </ul>

</aside><!-- End Sidebar-->
