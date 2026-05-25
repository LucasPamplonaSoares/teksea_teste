<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Property;

class UpdatePropertySlugs extends Command
{
    /**
     * Nome do comando.
     */
    protected $signature = 'properties:update-slugs';

    /**
     * Descrição.
     */
    protected $description = 'Atualiza o slug de todos os imóveis existentes conforme o padrão atual do modelo';

    /**
     * Execução do comando.
     */
    public function handle()
    {
        $this->info('🔄 Atualizando slugs dos imóveis...');

        $count = 0;

        Property::with(['type', 'city'])->chunk(100, function ($properties) use (&$count) {
            foreach ($properties as $property) {
                $newSlug = Property::generateUniqueSlug($property);

                // Só atualiza se mudou
                if ($property->slug !== $newSlug) {
                    $property->slug = $newSlug;
                    $property->saveQuietly(); // Evita disparar observers/boot duplicados
                    $count++;
                }
            }
        });

        $this->info("✅ {$count} slugs atualizados com sucesso!");
    }
}
