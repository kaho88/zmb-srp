<?php

namespace Kaho88\Seat\ZmbSrp\Notifications\Channels;

class DiscordChannel
{
    public function send($notifiable, $notification)
    {
        if (! method_exists($notification, 'toDiscord')) {
            return null;
        }

        return $notification->toDiscord($notifiable);
    }
}
