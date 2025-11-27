<?php
namespace App\Services\Economia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
class NoticiasService{





public function __construct(
    private ?string $newsApiKey = null,
    private string $url = 'https://gnews.io/api/v4/top-headlines'
) {
    $this->newsApiKey ??= env('NEWSAPI_KEY_BR');
}




 public function getNewsData(){

    try {
        $response = Http::get($this->url, [
            'token'   => $this->newsApiKey,
            'lang'    => 'pt',
            'country' => 'br',
            'max'     => 50,
        ]);

        if ($response->successful()) {
             return $response->json()['articles'] ?? [];
        }

       Log::warning('Falha ao buscar notícias: ' . $response->status());
            return null;
    } catch (\Throwable $e) {
         Log::error('Erro ao buscar notícias: ' . $e->getMessage());
            return null;
    }


    }





}
