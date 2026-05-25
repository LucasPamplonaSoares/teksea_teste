<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class SyncCitiesFromApi extends Command
{
    protected $signature = 'sync:cities';
    protected $description = 'Sincroniza as cidades da API externa com a tabela cities';

    public function handle()
    {
        $response = Http::withHeaders([
            'Authorization' => '152708dd-f800-45c0-9a46-23e9d632c9cb',
        ])->get('https://app-integracao.arboimoveis.com/api/cidades');

        if (!$response->successful()) {
            $this->error('Erro ao acessar a API de cidades');
            return;
        }

        $cidades = $response->json();

        foreach ($cidades as $cidade) {
            $nome = $cidade['end_cidade'];
            DB::table('cities')->updateOrInsert(
                ['name' => $nome],
                ['slug' => Str::slug($nome)]
            );
        }

        $this->info('Cidades sincronizadas com sucesso!');
    }
}
