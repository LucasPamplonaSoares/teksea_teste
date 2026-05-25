<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SyncNeighborhoodsFromApi extends Command
{
    protected $signature = 'sync:neighborhoods';
    protected $description = 'Sincroniza os bairros da API externa com a tabela neighborhoods';

    public function handle()
    {
        $response = Http::withHeaders([
            'Authorization' => '152708dd-f800-45c0-9a46-23e9d632c9cb',
        ])->get('https://app-integracao.arboimoveis.com/api/bairros');

        if (!$response->successful()) {
            $this->error('Erro ao acessar a API de bairros');
            return;
        }

        $bairros = $response->json();

        foreach ($bairros as $bairro) {
            $nomeBairro = $bairro['end_bairro'];
            $nomeCidade = $bairro['end_cidade'];

            // Tenta encontrar a cidade correspondente (comparação case insensitive)
            $cidade = DB::table('cities')
                ->whereRaw('LOWER(name) = ?', [strtolower($nomeCidade)])
                ->first();

            if (!$cidade) {
                $this->warn("Cidade '{$nomeCidade}' não encontrada para o bairro '{$nomeBairro}'.");
                continue;
            }

            DB::table('neighborhoods')->updateOrInsert(
                [
                    'name' => $nomeBairro,
                    'city_id' => $cidade->id,
                ],
                [
                    'slug' => Str::slug($nomeBairro),
                ]
            );
        }

        $this->info('Bairros sincronizados com sucesso!');
    }
}
