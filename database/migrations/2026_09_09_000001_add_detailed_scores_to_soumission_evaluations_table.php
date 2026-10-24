<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('soumission_evaluations', function (Blueprint $table) {
            $table->json('criteria_scores')->nullable()->after('jury_id');
            $table->decimal('total_note', 5, 2)->nullable()->after('note');
        });
    }

    public function down(): void
    {
        Schema::table('soumission_evaluations', function (Blueprint $table) {
            $table->dropColumn(['criteria_scores', 'total_note']);
        });
    }
};
