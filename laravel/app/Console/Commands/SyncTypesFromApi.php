<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class SyncTypesFromApi extends Command
{
    protected $signature = 'sync:types';
    protected $description = 'Sincroniza os tipos de imóvel da API externa com a tabela types';

    public function handle()
    {
        $response = Http::withHeaders([
            'Authorization' => '152708dd-f800-45c0-9a46-23e9d632c9cb',
        ])->get('https://app-integracao.arboimoveis.com/api/tiposimovel');

        if (!$response->successful()) {
            $this->error('Erro ao acessar a API');
            return;
        }

        $tipos = $response->json();

        foreach ($tipos as $tipo) {
            DB::table('types')->updateOrInsert(
                ['id' => $tipo['id']],
                [
                    'name' => $tipo['categoria'],
                    'slug' => Str::slug($tipo['categoria']),
                ]
            );
        }

        $this->info('Tipos de imóvel sincronizados com sucesso!');
    }
}
