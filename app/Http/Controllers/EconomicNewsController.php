<?php

namespace App\Http\Controllers;

use App\Services\Economia\EconomiaAggregator;
use Illuminate\Http\JsonResponse;

class EconomicNewsController extends Controller
{
    /**
     * Exibe a view principal.
     */
    public function busca()
    {
        return view('NewsEconomics.index');
    }

    /**
     * Retorna os dados econômicos combinados (moedas, criptos e notícias)
     */

public function getCotacao(): JsonResponse
{
    $economia = new EconomiaAggregator();
    $dados = $economia->getEconomiaGeral();


    $noticias = $dados['noticias'] ?? [];


    // 🔹 Lista de criptos vindas da CoinGecko
    $criptos = $dados['criptos'] ?? [];

    $moedas = $dados['moedas'] ?? [];

    // 🔹 Helper para formatar os dados de cada cripto
    $formatarCripto = function ($c) {
        if (empty($c)) return null;

        return [
            'id'            => $c['id'] ?? null,
            'nome'          => $c['name'] ?? null,
            'simbolo'       => strtoupper($c['symbol'] ?? ''),
            'preco_brl'     => $c['current_price'] ?? null,
            'max_24h'       => $c['high_24h'] ?? null,
            'min_24h'       => $c['low_24h'] ?? null,
            'variacao_24h'  => $c['price_change_percentage_24h'] ?? null,
            'tendencia'     => ($c['price_change_percentage_24h'] ?? 0) >= 0 ? 'up' : 'down',
            'ultimaDate'    => $c['last_updated'] ?? null,
            'img'           => $c['image'] ?? null,
        ];
    };

    // 🔹 Monta o JSON final dinamicamente
    $resultado = [];
    foreach ($criptos as $cripto) {
        $resultado[$cripto['id']] = $formatarCripto($cripto);
    }

    return response()->json([
            'cript' => $resultado,
            'noticias' => $noticias,
            'dollar' => $moedas['USDBRL']
        ]);
}




}






