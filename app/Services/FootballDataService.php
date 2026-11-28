<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FootballDataService
{

    public function getBrasileiraoStandings(): array
    {
        $apiKey = '4754b23a33e54b2a9403bf1f87df7ca4';
        $cacheKey = 'tabela_brasileirao';

        // Recupera os últimos dados válidos armazenados.
        $cachedStandings = Cache::get($cacheKey, []);

        try {
            $response = Http::withHeaders([
                    'X-Auth-Token' => $apiKey,
                ])
                ->acceptJson()
                ->connectTimeout(5)
                ->timeout(15)
                ->retry(2, 500, function ($exception) {
                    return $exception instanceof \Illuminate\Http\Client\ConnectionException;
                })
                ->get('https://api.football-data.org/v4/competitions/BSA/standings');

            if ($response->successful()) {
                $data = $response->json();

                $standings = $data['standings'][0]['table'] ?? [];

                if (!empty($standings)) {
                    // Atualiza o cache somente com dados válidos.
                    Cache::put($cacheKey, $standings, now()->addMinutes(15));

                    return $standings;
                }

                Log::warning('A API retornou uma tabela vazia para o Brasileirão.');
            } else {
                Log::error('Erro ao buscar tabela do Brasileirão', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
            }

        } catch (\Illuminate\Http\Client\ConnectionException $e) {

            Log::error('Falha de conexão com Football-Data.org', [
                'message' => $e->getMessage(),
            ]);

        } catch (\Throwable $e) {

            Log::error('Erro inesperado ao buscar tabela do Brasileirão', [
                'message' => $e->getMessage(),
            ]);
        }

        // Em caso de falha, retorna os últimos dados válidos.
        return $cachedStandings;
    }

    public function getBrasileiraoNextMatchday(): array
    {
        $apiKey = '4754b23a33e54b2a9403bf1f87df7ca4';

        $nextMatches = Cache::remember('proxima_rodada_brasileirao', 900, function () use ($apiKey) {

            // 1. Busca os jogos agendados (SCHEDULED)
            $response = Http::withoutVerifying()
                ->withHeaders([
                    'X-Auth-Token' => $apiKey,
                ])
                ->get('https://api.football-data.org/v4/competitions/BSA/matches', [
                    'status' => 'SCHEDULED',
                ]);

            if ($response->successful()) {
                $data = $response->json();
                $matches = $data['matches'] ?? [];

                if (empty($matches)) {
                    return [];
                }

                // 2. Identifica o número do próximo matchday (rodada) a partir do primeiro jogo futuro
                $nextMatchday = $matches[0]['matchday'] ?? null;

                // 3. Filtra a lista mantendo apenas os jogos pertencentes a essa rodada
                return array_values(array_filter($matches, function ($match) use ($nextMatchday) {
                    return $match['matchday'] === $nextMatchday;
                }));
            }

            Log::error('Erro ao buscar jogos do Brasileirão', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            return [];
        });

        if (empty($nextMatches)) {
            Cache::forget('proxima_rodada_brasileirao');
        }

        return $nextMatches;
    }
}