<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SyncPropertiesFromApi extends Command
{
    protected $signature = 'sync:properties';
    protected $description = 'Sincroniza os imóveis com a API da Arbo';

    public function handle()
    {
        $properties = DB::table('properties')->select('id', 'imv_cod_gaia')->get();

        foreach ($properties as $property) {
            $gaiaId = $property->imv_cod_gaia;

            if (!$gaiaId) {
                $this->warn("Imóvel ID {$property->id} sem código Gaia. Pulando...");
                continue;
            }

            $response = Http::withHeaders([
                'Authorization' => '152708dd-f800-45c0-9a46-23e9d632c9cb',
            ])->get("https://app-integracao.arboimoveis.com/api/imoveis/{$gaiaId}");

            if (!$response->successful()) {
                $this->warn("Erro ao consultar imóvel Gaia {$gaiaId} (ID {$property->id})");
                continue;
            }

            $data = $response->json();

            // Buscar city_id
            $city = DB::table('cities')->whereRaw('LOWER(name) = ?', [strtolower($data['end_cidade'])])->first();
            $cityId = $city?->id;

            // Buscar type_id
            $type = DB::table('types')->whereRaw('LOWER(name) = ?', [strtolower($data['categoria'])])->first();
            $typeId = $type?->id;


            // Verifica corretor
            $corretor = $data['corretor'] ?? null;
            $agentId = null;

            if ($corretor && isset($corretor['codigo'])) {
                $agentId = $corretor['codigo'];

                // Verifica se já existe na tabela teams
                $exists = DB::table('teams')->where('id', $agentId)->exists();

                if (!$exists) {
                    DB::table('teams')->insert([
                        'id' => $agentId,
                        'name' => $corretor['nome'] ?? 'Corretor Sem Nome',
                        'phone' => $corretor['telefones'][0] ?? null,
                    ]);
                }
            }

            // Verifica e salva proprietário
            $propId = $data['prop_id'] ?? null;

            if ($propId) {
                $resp = Http::withHeaders([
                    'Authorization' => '152708dd-f800-45c0-9a46-23e9d632c9cb',
                ])->get("https://app-integracao.arboimoveis.com/api/proprietarios/{$propId}");

                if ($resp->successful()) {
                    // Pega o conteúdo bruto da resposta para checagem
                    $body = $resp->body();
                    //$this->info("Resposta proprietario prop_id {$propId}: $body");

                    $json = $resp->json();

                    // Se vier como objeto, transforma em array para padronizar
                    if (!empty($json) && isset($json['usu_id'])) {
                        $proprietarios = [$json];
                    } elseif (is_array($json)) {
                        $proprietarios = $json;
                    } else {
                        $proprietarios = [];
                    }

                    if (!empty($proprietarios) && isset($proprietarios[0]['usu_id'])) {
                        $proprietario = $proprietarios[0];
                        $telefone = $proprietario['telefones'][0]['numero'] ?? null;

                        DB::table('customers')->updateOrInsert(
                            ['id' => $proprietario['usu_id']],
                            [
                                'name' => $proprietario['nome'] ?? null,
                                'phone' => $telefone,
                                'email' => $proprietario['email'] ?? null,
                                'type' => '"[\"Propriet\\u00e1rio\"]"',
                                'rg' => $proprietario['rg'] ?? null,
                                'cpf' => $proprietario['cpf'] ?? null,
                            ]
                        );
                    } else {
                        $this->warn("Proprietário inválido ou ausente no JSON para prop_id {$propId}");
                    }
                } else {
                    $this->warn("Falha na API de proprietários para prop_id {$propId}");
                }
            }


            // Sincronizar características (amenities)
            DB::table('amenity_property')->where('property_id', $property->id)->delete();

            if (!empty($data['caracteristicas']) && is_array($data['caracteristicas'])) {
                foreach ($data['caracteristicas'] as $caracteristica) {
                    $amenity = DB::table('amenities')
                        ->whereRaw('LOWER(descricao) = ?', [strtolower($caracteristica)])
                        ->first();

                    if ($amenity) {
                        DB::table('amenity_property')->insert([
                            'property_id' => $property->id,
                            'amenity_id' => $amenity->id,
                        ]);
                    }
                }
            }


            // Atualizar property
            DB::table('properties')->where('id', $property->id)->update([
                'city_id' => $cityId,
                'type_id' => $typeId,
                'proprietario_imobiliaria' => $data['prop_id'],
                'imv_obs' => nl2br($data['descricao']),
                'imv_titulo' => $data['titulo'],
                'slug' => Str::slug($data['titulo'] . '-' . $property->imv_cod_gaia),
                'imv_videourl' => $data['url_video'],
                'imv_preco_venda' => $data['valor_venda'] ?? 0,
                'imv_preco_locacao' => $data['valor_aluguel'] ?? 0,
                'imv_preco_cond' => $data['valor_condominio'] ?? 0,
                'imv_preco_iptu' => $data['valor_iptu'] ?? 0,
                'agent_id' => $agentId,
            ]);

            
            // Apagar imagens anteriores
            DB::table('property_images')->where('property_id', $property->id)->delete();

            // Processar imagens
            if (!empty($data['fotos']) && is_array($data['fotos'])) {
                foreach ($data['fotos'] as $foto) {
                    $url = $foto['url'] ?? null;
                    $ordem = $foto['ordem'] ?? 0;

                    if ($url) {
                        try {
                            $imageData = Http::timeout(15)->get($url)->body();
                            $basename = basename($url);

                            // Caminho baseado no código Gaia
                            $path = "public/properties/{$property->imv_cod_gaia}/$basename";

                            Storage::put($path, $imageData);

                            DB::table('property_images')->insert([
                                'property_id' => $property->id,
                                'image_path' => "properties/{$property->imv_cod_gaia}/$basename",
                                'order' => $ordem, // salva a ordem no banco
                            ]);
                        } catch (\Exception $e) {
                            $this->warn("Erro ao baixar imagem: $url");
                        }
                    }
                }
            }

            $this->info("Imóvel ID {$property->id} atualizado com sucesso.");
        }

        $this->info("Sincronização de imóveis finalizada!");
    }
}
