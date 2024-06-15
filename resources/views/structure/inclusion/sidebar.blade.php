<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item ">
            <a class="nav-link collapsed" href="#">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        </li><!-- End Dashboard Nav -->

        <li class="nav-item">
            <a class="nav-link {{$page[0]!="mission" ? 'collapsed' : ''}}" data-bs-target="#mission-nav" data-bs-toggle="collapse" href="#">
                <span>Misssion</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="mission-nav" class="nav-content collapse {{$page[0]!="mission" ? '' : 'show'}}" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{route('structure.missions.index')}}" class="{{$page[1]!="index" ? '' : 'active'}}">
                        <i class=""></i><span>Toutes les missions</span>
                    </a>
                </li>
                <li>
                    <a href="{{route('structure.missions.create')}}"" class="{{$page[1]!="create" ? '' : 'active'}}">
                        <i class=""></i><span>Ajouter</span>
                    </a>
                </li>
            </ul>
        </li><!-- End Components Nav -->

        <li class="nav-heading">Pages</li>

    </ul>

</aside>
