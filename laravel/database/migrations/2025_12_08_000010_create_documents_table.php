<?php

// database/migrations/2025_12_08_000010_create_documents_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocumentsTable extends Migration
{
    public function up()
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('path'); // caminho do arquivo
            $table->foreignId('sector_id')->nullable()->constrained('sectors')->onDelete('set null');
            $table->boolean('is_public')->default(false); // se visível para todos setores
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('documents');
    }
}
