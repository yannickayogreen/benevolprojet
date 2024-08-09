<header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
        <a href="{{route($dashboard[$role])}}" class="logo d-flex align-items-center">
            <img src="{{asset('assets/img/logo1.png')}}" alt="">
            <span class="d-none d-lg-block">Bénévoles C.I</span>
        </a>
        <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

<!-- End Search Bar -->

    <nav class="header-nav ms-auto">
        <ul class="d-flex align-items-center">

            <li class="nav-item d-block d-lg-none">
                <a class="nav-link nav-icon search-bar-toggle " href="#">
                    <i class="bi bi-search"></i>
                </a>
            </li><!-- End Search Icon-->

            <li class="nav-item dropdown">

                <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
                    <i class="bi bi-bell"></i>
                    <span class="badge bg-primary badge-number">{{ auth()->user()->unreadNotifications->count() }}</span>
                </a><!-- End Notification Icon -->

                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications">
                    <li class="dropdown-header">
                        Vous avez {{ auth()->user()->unreadNotifications->count() }} nouvelles notifications
                        <a href="/mesnotification"><span class="badge rounded-pill bg-primary p-2 ms-2">Les voir
                                toutes</span></a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    @foreach (auth()->user()->notifications->take(5) as $notification)
                    <li class="notification-item">

                        <a class="{{$notification->data['couleur'] }}"href="{{$notification->data['url']}} ">
                            <div class="row ">
                                <div class="col-auto px-1">
                                    <i class="{{$notification->data['icon'] }} "></i>
                                </div>
                                    <div class="col px-1">

                        <h4 class="">

                           {{ $notification->data['message'] }}</h4>
                        </div>
                    </div>
                    </a>

                    </li>


                    <li>
                        <hr class="dropdown-divider">
                    </li>

@endforeach


                    <li class="dropdown-footer">
                        <a href="/mesnotification">Voir toutes mes notifications</a>
                    </li>

                </ul><!-- End Notification Dropdown Items -->

            </li><!-- End Notification Nav -->


            <li class="nav-item dropdown pe-3">

                <a class="nav-link nav-profile d-flex align-items-center pe-0" href=""
                    data-bs-toggle="dropdown">
                    <img src="{{asset('assets/img/profile-img.jpg')}}" alt="Profile" class="rounded-circle">
                    <span class="d-none d-md-block dropdown-toggle ps-2">{{$user->nom}} {{$user->prenoms}}</span>
                </a><!-- End Profile Iamge Icon -->

                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                    <li class="dropdown-header">
                        <h6>{{$user->nom}} {{$user->prenoms}}</h6>
                        <span>{{$role}}</span>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="{{route($profile[$role])}}">
                            <i class="bi bi-person"></i>
                            <span>Mon profil</span>
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="#">
                            <i class="bi bi-gear"></i>
                            <span>Paramétrez votre compte</span>
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="#">
                            <i class="bi bi-question-circle"></i>
                            <span>Besoin d'aide ?</span>
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="{{route('logout')}}">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Déconnectez-vous</span>
                        </a>
                    </li>

                </ul><!-- End Profile Dropdown Items -->
            </li><!-- End Profile Nav -->

        </ul>
    </nav><!-- End Icons Navigation -->

</header>
