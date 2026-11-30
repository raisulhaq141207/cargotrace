<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use UnexpectedValueException;

class CurrencyRateService
{
    /**
     * Return the latest available rate table for an ISO 4217 base currency.
     *
     * @return array<string, mixed>
     */
    public function latest(string $base, bool $refresh = false): array
    {
        $base = strtoupper($base);
        $cacheKey = 'currency.latest.v2.' . $base;
        $staleKey = 'currency.latest.last-good.v2.' . $base;

        try {
            if ($refresh && Cache::add('currency.manual-refresh-lock.' . $base, true, now()->addMinutes(10))) {
                Cache::forget($cacheKey);
            }

            $rates = Cache::remember($cacheKey, now()->addHour(), function () use ($base, $staleKey): array {
                $rates = $this->fetchRates($base);
                Cache::put($staleKey, $rates, now()->addDays(3));

                return $rates;
            });

            return $rates + ['stale' => false];
        } catch (ConnectionException|RequestException|UnexpectedValueException $exception) {
            Log::warning('Unable to retrieve exchange rates.', [
                'base' => $base,
                'exception' => $exception::class,
            ]);

            $stale = Cache::get($staleKey);
            if (is_array($stale)) {
                return $stale + ['stale' => true];
            }

            throw $exception;
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function fetchRates(string $base): array
    {
        $apiKey = config('services.exchange_rates.api_key');
        if (is_string($apiKey) && $apiKey !== '') {
            $url = 'https://v6.exchangerate-api.com/v6/' . rawurlencode($apiKey) . '/latest/' . rawurlencode($base);
            $response = Http::acceptJson()->timeout(8)->get($url);
            $response->throw();
            $payload = $response->json();
            if (!is_array($payload) || ($payload['result'] ?? null) !== 'success') {
                throw new UnexpectedValueException('The exchange-rate provider returned an invalid response.');
            }
            $rates = $payload['conversion_rates'] ?? null;
            $updatedAt = isset($payload['time_last_update_utc'])
                ? strtotime((string) $payload['time_last_update_utc'])
                : false;
            $source = 'ExchangeRate-API';
        } else {
            $response = Http::acceptJson()->timeout(8)->get('https://open.er-api.com/v6/latest/' . rawurlencode($base));
            $response->throw();
            $payload = $response->json();
            if (!is_array($payload) || ($payload['result'] ?? null) !== 'success') {
                throw new UnexpectedValueException('The exchange-rate provider returned an invalid response.');
            }
            $rates = $payload['rates'] ?? null;
            $updatedAt = is_numeric($payload['time_last_update_unix'] ?? null)
                ? (int) $payload['time_last_update_unix']
                : false;
            $source = 'open.er-api.com';
        }

        if (($payload['base_code'] ?? $payload['base'] ?? null) !== $base
            || !is_array($rates)
            || !is_int($updatedAt)
            || $updatedAt <= 0) {
            throw new UnexpectedValueException('The exchange-rate provider returned incomplete rate data.');
        }

        $normalizedRates = [];
        foreach ($rates as $code => $rate) {
            if (preg_match('/^[A-Z]{3}$/', (string) $code) && is_numeric($rate) && (float) $rate > 0) {
                $normalizedRates[(string) $code] = (float) $rate;
            }
        }

        if ($normalizedRates === []) {
            throw new UnexpectedValueException('The exchange-rate provider returned no valid currency rates.');
        }
        $normalizedRates[$base] = 1.0;

        return [
            'base' => $base,
            'date' => gmdate('Y-m-d', $updatedAt),
            'updatedAt' => gmdate(DATE_ATOM, $updatedAt),
            'rates' => $normalizedRates,
            'source' => $source,
        ];
    }
}
