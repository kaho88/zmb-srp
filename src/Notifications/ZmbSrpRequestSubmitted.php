<?php

namespace Kaho88\Seat\ZmbSrp\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Kaho88\Seat\ZmbSrp\Notifications\Channels\DiscordChannel;
use Kaho88\Seat\ZmbSrp\Notifications\Webhooks\DiscordWebhook;
use Seat\Web\Models\User;

class ZmbSrpRequestSubmitted extends Notification
{
    use Queueable;

    public function via($notifiable)
    {
        return [DiscordChannel::class];
    }

    public function toDiscord($notifiable)
    {
        $user = User::where('id', $notifiable->user_id)->first();
        $submittedBy = $user ? $user->name : 'Unknown user';
        $pilot = $notifiable->character_name ?: ($notifiable->character_id ?: 'Unknown');
        $ship = $notifiable->ship_type_name ?: ($notifiable->ship_type_id ?: 'Unknown');
        $zkillUrl = 'https://zkillboard.com/kill/' . $notifiable->kill_id . '/';

        $content = "**New ZMB SRP Request**\n"
            . "**Kill:** {$zkillUrl}\n"
            . "**Submitted By:** {$submittedBy}\n"
            . "**Pilot:** {$pilot}\n"
            . "**Ship:** {$ship}\n"
            . "**zKill Value:** " . number_format($notifiable->zkb_value, 2) . " ISK\n"
            . "**SRP Amount:** " . number_format($notifiable->display_srp_amount, 2) . " ISK"
            . " ({$notifiable->srp_percent}% / {$notifiable->srp_value_mode})\n"
            . "**Points:** {$notifiable->zkb_points}";

        return (new DiscordWebhook())->post($content);
    }
}
