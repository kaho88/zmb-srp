<?php

namespace Kaho88\Seat\ZmbSrp\Notifications\Webhooks;

use GuzzleHttp\Client;

class DiscordWebhook
{
    public function post($content)
    {
        $url = setting('kaho88_zmb_srp_discord_webhook_url', true);

        if (! $url) {
            return null;
        }

        $mention = setting('kaho88_zmb_srp_discord_mention', true);
        $payload = [
            'content' => trim(($mention ? $mention . ' ' : '') . $content),
        ];

        $client = new Client([
            'timeout' => 10,
            'headers' => [
                'Content-Type' => 'application/json',
                'User-Agent' => 'kaho88/zmb-srp SeAT plugin Maintainer: kaho88',
            ],
        ]);

        return $client->post($url, ['json' => $payload]);
    }
}
