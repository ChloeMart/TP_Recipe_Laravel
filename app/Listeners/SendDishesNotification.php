<?php

namespace App\Listeners;

use App\Events\CreateDishesEvent;
use App\Notifications\CreateDishesNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Queue\InteractsWithQueue;

class SendDishesNotification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(CreateDishesEvent $event): void
    {
        $event->user->notify(new CreateDishesNotification($event->dish));
    }
}
