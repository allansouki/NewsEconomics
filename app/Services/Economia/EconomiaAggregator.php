<?php

namespace App\Services\Economia;

use Illuminate\Support\Facades\Log;

/**
 * Classe agregadora que centraliza as informações de economia:
 * - Cotações de moedas (MoedaCotacao)
 * - Cotações de criptomoedas (CriptoService)
 * - Notícias econômicas (NoticiasService)
 */
class EconomiaAggregator
{
    private MoedaCotacao $moedaService;
    private CriptoService $criptoService;
    private NoticiasService $noticiasService;
    private $apiKeyBr;
    /**
     * Construtor injeta os services específicos.
     */
    public function __construct()
    {
        // Pega a chave da API de notícias do .env
       // $this->apiKeyBr = env('NEWSAPI_KEY_BR');

        // Instancia os serviços
        $this->moedaService = new MoedaCotacao();
        $this->criptoService = new CriptoService(vsCurrency: 'usd');
        $this->noticiasService = new NoticiasService();
    }

    /**
     * Retorna dados combinados de moedas, criptomoedas e notícias.
     *
     * @return array
     */
    public function getEconomiaGeral(): array
    {
        try {
            $moedas = $this->moedaService->getMoedaCotacao(['USD-BRL', 'EUR-BRL', 'BTC-BRL']);
            $criptos = $this->criptoService->getCript(['bitcoin', 'ethereum', 'solana','pepe', 'dogecoin','ripple','cardano','polkadot','bitcoin']);
            $noticias = $this->noticiasService->getNewsData();

            return [
                'moedas'  => $moedas,
                'criptos' => $criptos,
                'noticias' => $noticias,
            ];
        } catch (\Throwable $e) {
            Log::error('Erro no agregador de economia: ' . $e->getMessage());
            return [];
        }
    }
}
