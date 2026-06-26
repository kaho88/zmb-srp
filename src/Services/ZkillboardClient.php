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
    const ESI_BASE_URL = 'https://esi.evetech.net/latest';
    const USER_AGENT = 'kaho88/zmb-srp SeAT plugin Maintainer: kaho88';

    private $client;

    public function __construct(Client $client = null)
    {
        $this->client = $client ?: new Client([
            'timeout' => 15,
            'http_errors' => false,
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
            $killmail = $this->hydrateKillmailFromEsi($killId, $killmail);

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
            'srp_value_mode' => $this->getSrpValueMode(),
            'srp_percent' => $this->getSrpPercent(),
            'srp_base_value' => $this->calculateBaseValue($zkb),
            'srp_amount' => round($this->calculateBaseValue($zkb) * ($this->getSrpPercent() / 100), 2),
            'submitted_url' => $submittedUrl ?: 'https://zkillboard.com/kill/' . $requestedKillId . '/',
            'zkb_payload' => json_encode($killmail),
        ];
    }

    private function hydrateKillmailFromEsi($killId, array $killmail)
    {
        if (isset($killmail['victim']) && is_array($killmail['victim'])) {
            return $killmail;
        }

        $zkb = isset($killmail['zkb']) && is_array($killmail['zkb']) ? $killmail['zkb'] : [];
        $hash = isset($zkb['hash']) ? $zkb['hash'] : null;

        if (! $hash) {
            return $killmail;
        }

        $endpoint = self::ESI_BASE_URL . '/killmails/' . $killId . '/' . $hash . '/?datasource=tranquility';
        try {
            $response = $this->client->request('GET', $endpoint);
        } catch (\Exception $e) {
            return $killmail;
        }

        if ($response->getStatusCode() !== 200) {
            return $killmail;
        }

        $esiKillmail = json_decode((string) $response->getBody(), true);

        if (! is_array($esiKillmail)) {
            return $killmail;
        }

        $esiKillmail['zkb'] = $zkb;

        return $esiKillmail;
    }

    private function calculateBaseValue(array $zkb)
    {
        $total = isset($zkb['totalValue']) ? (float) $zkb['totalValue'] : (isset($zkb['value']) ? (float) $zkb['value'] : 0);

        switch ($this->getSrpValueMode()) {
            case 'ship':
                return $this->firstNumericValue($zkb, ['shipValue', 'hullValue'], $total);
            case 'all':
                return $total;
            case 'ship_fit':
            default:
                $ship = $this->firstNumericValue($zkb, ['shipValue', 'hullValue'], null);
                $fit = $this->firstNumericValue($zkb, ['fittedValue', 'fitValue'], null);

                if ($ship !== null && $fit !== null) {
                    return $ship + $fit;
                }

                return $this->firstNumericValue($zkb, ['shipFitValue', 'fittedValue'], $total);
        }
    }

    private function firstNumericValue(array $data, array $keys, $fallback)
    {
        foreach ($keys as $key) {
            if (isset($data[$key]) && is_numeric($data[$key])) {
                return (float) $data[$key];
            }
        }

        return $fallback;
    }

    private function getSrpValueMode()
    {
        $mode = setting('kaho88_zmb_srp_value_mode', true) ?: 'ship_fit';

        return in_array($mode, ['ship_fit', 'ship', 'all']) ? $mode : 'ship_fit';
    }

    private function getSrpPercent()
    {
        $percent = setting('kaho88_zmb_srp_percent', true);

        if ($percent === null || $percent === '') {
            return 90.0;
        }

        return max(0, min(100, (float) $percent));
    }

    private function getTypeName($typeId)
    {
        if (! $typeId) {
            return null;
        }

        $type = InvType::where('typeID', $typeId)->first();

        if ($type) {
            return $type->typeName;
        }

        return Cache::remember('zmb-srp:esi-type-name:' . $typeId, now()->addDay(), function () use ($typeId) {
            $endpoint = self::ESI_BASE_URL . '/universe/types/' . $typeId . '/?datasource=tranquility&language=en';

            try {
                $response = $this->client->request('GET', $endpoint);
            } catch (\Exception $e) {
                return null;
            }

            if ($response->getStatusCode() !== 200) {
                return null;
            }

            $type = json_decode((string) $response->getBody(), true);

            return is_array($type) && isset($type['name']) ? $type['name'] : null;
        });
    }
}
