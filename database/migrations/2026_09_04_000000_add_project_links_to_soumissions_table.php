<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('soumissions', function (Blueprint $table) {
            $table->string('lienSiteWeb', 2048)->nullable();
            $table->string('lienVideoDemo', 2048)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('soumissions', function (Blueprint $table) {
            $table->dropColumn(['lienSiteWeb', 'lienVideoDemo']);
        });
    }
};
