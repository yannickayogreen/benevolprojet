<?php

namespace App\Livewire;

use Livewire\Component;

class Notifications extends Component
{
    public function render()
    {
        return view('livewire.notifications');
    }


    public $notifications;

    protected $listeners = ['mission.propose' => 'loadNotifications'];


   public function mount()
    {
        $this->loadNotifications();
    }

    public function loadNotifications()
    {
        $this->notifications = auth()->user()->notifications->take(5);
    }



    public function getListeners()
    {
        return [
            'echo:notifications,NotificationEvent' => 'loadNotifications'
        ];
    }
}
