<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('avisos', function (Blueprint $table) {
            $table->foreignId('sector_id')->nullable()->constrained('sectors')->nullOnDelete();
            $table->boolean('is_public')->default(true);
        });
    }

    public function down()
    {
        Schema::table('avisos', function (Blueprint $table) {
            $table->dropForeign(['sector_id']);
            $table->dropColumn(['sector_id', 'is_public']);
        });
    }

};
