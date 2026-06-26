<?php

namespace Kaho88\Seat\ZmbSrp\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use InvalidArgumentException;
use RuntimeException;
use Seat\Eveapi\Models\Sde\InvType;

class ZkillboardClient
{
    const BASE_URL = 'https://zkillboard.com/api';
    const USER_AGENT = 'kaho88/zmb-srp SeAT plugin Maintainer: kaho88';

    private $client;

    public function __construct(Client $client = null)
    {
        $this->client = $client ?: new Client([
            'timeout' => 15,
            'headers' => [
                'Accept' => 'application/json',
                'Accept-Encoding' => 'gzip',
                'User-Agent' => self::USER_AGENT,
            ],
        ]);
    }

    public function getKillmailFromUrl($url)
    {
        $killId = $this->extractKillId($url);

        return $this->getKillmail($killId, $url);
    }

    public function getKillmail($killId, $submittedUrl = null)
    {
        $cacheKey = 'zmb-srp:zkill:' . $killId;

        return Cache::remember($cacheKey, now()->addHour(), function () use ($killId, $submittedUrl) {
            $endpoint = self::BASE_URL . '/killID/' . $killId . '/';
            $response = $this->client->request('GET', $endpoint);

            if ($response->getStatusCode() !== 200) {
                throw new RuntimeException('zKillboard returned HTTP ' . $response->getStatusCode());
            }

            $decoded = json_decode((string) $response->getBody(), true);

            if (! is_array($decoded) || count($decoded) === 0) {
                throw new RuntimeException('zKillboard did not return a killmail for ' . $killId);
            }

            $killmail = isset($decoded[0]) ? $decoded[0] : $decoded;

            return $this->normalizeKillmail($killId, $killmail, $submittedUrl);
        });
    }

    public function extractKillId($url)
    {
        $candidate = trim((string) $url);

        if (preg_match('/^\d+$/', $candidate)) {
            return (int) $candidate;
        }

        if (preg_match('~zkillboard\.com/kill/(\d+)/?~i', $candidate, $matches)) {
            return (int) $matches[1];
        }

        throw new InvalidArgumentException('Please enter a zKillboard kill URL.');
    }

    private function normalizeKillmail($requestedKillId, array $killmail, $submittedUrl)
    {
        $zkb = isset($killmail['zkb']) && is_array($killmail['zkb']) ? $killmail['zkb'] : [];
        $victim = isset($killmail['victim']) && is_array($killmail['victim']) ? $killmail['victim'] : [];
        $shipTypeId = isset($victim['ship_type_id']) ? (int) $victim['ship_type_id'] : null;

        return [
            'kill_id' => isset($killmail['killmail_id']) ? (int) $killmail['killmail_id'] : (int) $requestedKillId,
            'kill_hash' => isset($zkb['hash']) ? $zkb['hash'] : null,
            'character_id' => isset($victim['character_id']) ? (int) $victim['character_id'] : null,
            'character_name' => null,
            'ship_type_id' => $shipTypeId,
            'ship_type_name' => $this->getTypeName($shipTypeId),
            'zkb_value' => isset($zkb['totalValue']) ? (float) $zkb['totalValue'] : (isset($zkb['value']) ? (float) $zkb['value'] : 0),
            'zkb_points' => isset($zkb['points']) ? (int) $zkb['points'] : 0,
            'submitted_url' => $submittedUrl ?: 'https://zkillboard.com/kill/' . $requestedKillId . '/',
            'zkb_payload' => json_encode($killmail),
        ];
    }

    private function getTypeName($typeId)
    {
        if (! $typeId) {
            return null;
        }

        $type = InvType::where('typeID', $typeId)->first();

        return $type ? $type->typeName : null;
    }
}
