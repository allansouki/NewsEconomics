<?php

namespace App\Services\Economia;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CriptoService
{
    public function __construct(
        private string $url = 'https://api.coingecko.com/api/v3/coins/markets',
        private string $vsCurrency = 'usd'
    ) {}

    /**
     * Busca cotações de uma ou várias criptomoedas.
     *
     * @param  array|string  $ids  Um id ou lista de ids (ex: 'bitcoin' ou ['bitcoin', 'ethereum'])
     * @return array|null          Array de cotações ou null em caso de erro.
     */
    public function getCript(array|string $ids): ?array
    {
        try {
            // Aceita string única ou array de criptos
            $idsStr = is_array($ids) ? implode(',', $ids) : $ids;

            // Faz requisição para CoinGecko
            $response = Http::get($this->url, [
                'vs_currency' => $this->vsCurrency,
                'ids' => $idsStr,
            ]);

            if ($response->successful()) {
                return $response->json(); // CoinGecko já retorna um array de criptos
            }

            Log::warning('Falha ao buscar cotações de criptomoedas: ' . $response->status());
            return null;
        } catch (\Throwable $e) {
            Log::error('Erro ao buscar cotações de criptomoedas: ' . $e->getMessage());
            return null;
        }
    }
}
