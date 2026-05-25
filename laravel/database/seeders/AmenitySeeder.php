<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Amenity;

class AmenitySeeder extends Seeder
{
    public function run()
    {
        $json = file_get_contents(storage_path('app/amenities.json'));
        $items = json_decode($json, true);

        $inseridos = [];

        foreach ($items as $item) {
            $id = (int) $item['id'];
            $descricao = trim($item['descricao']);

            // Evita duplicações de descrição
            if (!in_array($descricao, $inseridos)) {
                Amenity::updateOrCreate(
                    ['descricao' => $descricao],
                    ['id' => $id] // Isso só funciona se o registro ainda não existir
                );
                $inseridos[] = $descricao;
            }
        }
    }


}
