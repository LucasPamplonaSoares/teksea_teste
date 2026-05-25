<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use App\Models\Property;
use App\Models\PropertyImage;

class ImportarImoveis extends Command
{
    protected $signature = 'importar:imoveis';
    protected $description = 'Importa imóveis e imagens do JSON para o banco de dados';

    public function handle()
    {
        $jsonPath = storage_path('app/imoveis_extraidos.json');

        if (!file_exists($jsonPath)) {
            $this->error("Arquivo JSON não encontrado: $jsonPath");
            return;
        }

        $imoveis = json_decode(file_get_contents($jsonPath), true);
        $importados = 0;

        foreach ($imoveis as $registro) {
            $dados = $registro['dados_imovel'];

            $property = new Property();

            foreach ($dados as $campo => $valor) {
                if (Schema::hasColumn('properties', $campo)) {
                    if (in_array($campo, ['imv_preco_cond', 'imv_preco_iptu', 'imv_preco_locacao', 'imv_preco_venda'])) {
                        // Remove tudo que não for número ou vírgula
                        $valor = preg_replace('/[^\d,]/', '', $valor);
                        // Substitui vírgula por ponto
                        $valor = str_replace(',', '.', $valor);
                        // Converte para float ou define null
                        $valor = $valor === '' ? null : (float)$valor;
                    } else {
                        $valor = $valor === '' ? null : $valor;
                    }

                    $property->$campo = $valor;
                }
            }

            $property->save();
            $importados++;

            // Imagens
            /*
            foreach ($registro['imagens'] as $url) {
                $basename = basename($url);
                $imagemPath = "public/properties/$basename";

                try {
                    $response = Http::timeout(10)->get($url);
                    if ($response->successful()) {
                        Storage::put($imagemPath, $response->body());

                        PropertyImage::create([
                            'property_id' => $property->id,
                            'image_path' => "properties/$basename"
                        ]);
                    }
                } catch (\Exception $e) {
                    $this->warn("Erro ao baixar imagem: $url");
                }
            }*/
        }

        $this->info("Importação finalizada: $importados imóveis importados.");
    }
}
