<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('soumission_file_recovery_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('soumission_id')->constrained('soumissions')->cascadeOnDelete();
            $table->char('token_hash', 64)->unique();
            $table->json('requested_files');
            $table->string('status', 32)->default('pending');
            $table->timestamp('expires_at');
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['soumission_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('soumission_file_recovery_requests');
    }
};
