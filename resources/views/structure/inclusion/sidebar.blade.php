<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link collapsed" href="/structure/missions/index">
          <i class="bi bi-house"></i>
          <span>Tableau de bord</span>
        </a>
      </li><!-- End Dashboard Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-calendar2-check-fill"></i><span>Gestion des missions</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">

          <li>

               <ul id="components-nav1" class="nav-content collapse1 " data-bs-parent="#sidebar-nav1">

                <li>
                    <a href="/mesMissions">
                      <i class="bi bi-circle"></i><span>Mes missions</span>
                    </a>
                    <a href="{{route('structure.missions.create')}}">
                        <i class="bi bi-circle"></i><span>Ajouter</span>
                      </a>

                  </li>

                </ul>
          </li>



        </ul>
      </li>



    </ul>

  </aside><!-- End Sidebar-->
