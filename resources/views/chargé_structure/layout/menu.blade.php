<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link collapsed" href="/charge-structur/structures">
          <i class="bi bi-grid"></i>
          <span>Accueil</span>
        </a>
      </li><!-- End Dashboard Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-menu-button-wide"></i><span>Gestion des missions</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">

          <li>
            <a href="/liste_mission">
              <i class="bi bi-circle"></i><span>Liste des missions</span>
            </a>

          </li>

          <li>
            <a href="/mission_accepte">
              <i class="bi bi-circle"></i><span>Liste de missions acceptées</span>
            </a>
          </li>

        </ul>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav1" data-bs-toggle="collapse" href="#">
          <i class="bi bi-menu-button-wide"></i><span>Gestion des benevoles</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav1" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="/liste_benevole_structure">
              <i class="bi bi-circle"></i><span>Liste des bénevoles</span>
            </a>
          </li>
          <li>
            <a href="/boitereception_mission_benevole">
              <i class="bi bi-circle"></i><span>Boite de réponses</span>
            </a>
            <a href="components-accordion.html">
                <i class="bi bi-circle"></i><span>Historiques des missions</span>
              </a>
          </li>



        </ul>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="/add_catégorie_view">
          <i class="bi bi-journal-text"></i>
          <span>Ajouter une catégorie </span>
        </a>
      </li>

      <!-- End Components Nav -->
      <li class="nav-item">
        <a class="nav-link collapsed" href="/dashboard_benevole">
          <i class="bi bi-journal-text"></i>
          <span>Initier envoie des attestations</span>
        </a>
      </li>


    </ul>

  </aside><!-- End Sidebar-->
