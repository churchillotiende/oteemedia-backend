<?php

namespace App\Livewire\Notification;

use Illuminate\Notifications\DatabaseNotification;
use Livewire\Component;

class ShowNotification extends Component
{
    public $notification;

    public function mount($id)
    {
        // Retrieve the notification from the database
        $notification = DatabaseNotification::findOrFail($id);

        // Pass the notification to the view
        $this->notification = $notification;

        // Mark the notification as read
        $notification->markAsRead();
    }

    public function render()
    {
        return view('livewire.notification.show-notification');
    }
}
