<?php

namespace App\Services\Trading;

use App\Models\Cryptocurrency;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

class MercadoBitcoinClient
{
    public function ticker(Cryptocurrency $cryptocurrency): ?array
    {
        $market = strtoupper($cryptocurrency->market_symbol);
        $baseUrl = rtrim((string) config('trading.exchange.base_url'), '/');
        $timeout = (int) config('trading.exchange.timeout', 10);

        foreach ($this->candidateUrls($baseUrl, $market) as $url) {
            try {
                $response = Http::acceptJson()
                    ->timeout($timeout)
                    ->get($url);

                if (! $response->successful()) {
                    continue;
                }

                $parsed = $this->parseTickerPayload($response->json(), $market);

                if ($parsed !== null) {
                    return $parsed + [
                        'market_symbol' => $market,
                        'source_url' => $url,
                    ];
                }
            } catch (RequestException) {
                continue;
            }
        }

        return null;
    }

    /**
     * @return array<int, string>
     */
    private function candidateUrls(string $baseUrl, string $market): array
    {
        return [
            "{$baseUrl}/tickers?symbols={$market}",
            "{$baseUrl}/{$market}/ticker",
        ];
    }

    private function parseTickerPayload(mixed $payload, string $market): ?array
    {
        if (! is_array($payload)) {
            return null;
        }

        $ticker = $payload;

        if (isset($payload['data']) && is_array($payload['data'])) {
            $ticker = $this->findTickerInList($payload['data'], $market) ?? $payload['data'];
        }

        if ($this->isList($ticker)) {
            $ticker = $this->findTickerInList($ticker, $market) ?? $ticker[0] ?? [];
        }

        if (! is_array($ticker)) {
            return null;
        }

        $last = $ticker['last']
            ?? $ticker['last_price']
            ?? $ticker['price']
            ?? $ticker['close']
            ?? null;

        if ($last === null || ! is_numeric($last)) {
            return null;
        }

        return [
            'last' => (float) $last,
            'buy' => $this->numericOrNull($ticker['buy'] ?? $ticker['bid'] ?? null),
            'sell' => $this->numericOrNull($ticker['sell'] ?? $ticker['ask'] ?? null),
            'raw' => $ticker,
        ];
    }

    private function findTickerInList(array $items, string $market): ?array
    {
        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $symbol = strtoupper((string) ($item['symbol'] ?? $item['market'] ?? ''));

            if ($symbol === $market) {
                return $item;
            }
        }

        return null;
    }

    private function numericOrNull(mixed $value): ?float
    {
        return is_numeric($value) ? (float) $value : null;
    }

    private function isList(array $items): bool
    {
        return array_keys($items) === range(0, count($items) - 1);
    }
}
