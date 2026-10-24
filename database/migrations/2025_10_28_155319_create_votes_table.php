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
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('nominee_id');
            $table->foreign('nominee_id')->references('id')->on('nominees')->onDelete('cascade');
            $table->string('phone')->nullable();
            $table->decimal('montant', 10, 2)->nullable();
            $table->integer('nombre')->default(1);
            $table->string('transaction_id')->nullable();
            $table->string('statut')->default('en_attente');
            $table->enum('type', ['Gratuit', 'Payant'])->default('Gratuit');
            $table->string('ip_address')->nullable();
            $table->string('browser_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};
