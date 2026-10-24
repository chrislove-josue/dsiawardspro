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
        Schema::table('keynotes', function (Blueprint $table) {
            $table->integer('note_jury')->nullable()->after('statut');
            $table->text('commentaire_jury')->nullable()->after('note_jury');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('keynotes', function (Blueprint $table) {
            $table->dropColumn(['note_jury', 'commentaire_jury']);
        });
    }
};
