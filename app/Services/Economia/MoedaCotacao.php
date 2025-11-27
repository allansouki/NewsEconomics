<?php

namespace App\Services\Economia;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Classe responsável por consultar cotações de moedas
 * utilizando a API pública da AwesomeAPI.
 *
 * Exemplo de uso:
 *   $service = new MoedaCotacao();
 *   $dados = $service->getMoedaCotacao(['USD-BRL', 'EUR-BRL', 'BTC-BRL']);
 *
 * Retorno:
 *   JSON contendo as cotações solicitadas.
 */
class MoedaCotacao
{
    /**
     * URL base da API AwesomeAPI.
     *
     * @var string
     */
    private string $url;

    /**
     * Construtor da classe.
     *
     * @param string $url URL base da API (opcional)
     */
    public function __construct(string $url = 'https://economia.awesomeapi.com.br/json/last/')
    {
        $this->url = $url;
    }

    /**
     * Obtém a cotação de uma ou várias moedas.
     *
     * @param  array|string  $moedas  Moeda(s) no formato "USD-BRL" ou array delas.
     * @return array|null             Retorna o JSON da cotação ou null em caso de erro.
     */
    public function getMoedaCotacao(array|string $moedas): ?array
    {
        try {
            // Aceita string única ou array de moedas
            $moedaStr = is_array($moedas) ? implode(',', $moedas) : $moedas;

            // Faz a requisição HTTP para a API
            $response = Http::get($this->url . $moedaStr);

            if ($response->successful()) {
                return $response->json();
            }

            // Loga aviso em caso de falha HTTP
            Log::warning('Falha ao buscar cotação: ' . $response->status());
            return null;
        } catch (\Throwable $e) {
            // Loga o erro em caso de exceção
            Log::error('Erro ao buscar cotação: ' . $e->getMessage());
            return null;
        }
    }
}
