<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('candidatures_experts', function (Blueprint $table) {
            $table->integer('note_jury')->nullable()->after('note_interne');
            $table->text('commentaire_jury')->nullable()->after('note_jury');
            $table->text('experience')->nullable()->after('motivation');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('candidatures_experts', function (Blueprint $table) {
            $table->dropColumn(['note_jury', 'commentaire_jury', 'experience']);
        });
    }
};
