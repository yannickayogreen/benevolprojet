<div>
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

</div>
