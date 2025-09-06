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
        Schema::create('paiements', function (Blueprint $table) {
        $table->id();
        $table->foreignId('rendez_vous_id')->constrained('rendez_vouses')->cascadeOnDelete();
        $table->string('provider')->default('simulateur'); // stripe|cinetpay|simulateur
        $table->string('provider_ref')->nullable();
        $table->integer('montant');
        $table->enum('statut',['en_attente','paye','echec','rembourse'])->default('en_attente');
        $table->json('meta')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
