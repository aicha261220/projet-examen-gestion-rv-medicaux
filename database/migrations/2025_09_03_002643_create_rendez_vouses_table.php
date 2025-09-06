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
       Schema::create('rendez_vouses', function (Blueprint $table) {
        $table->id();
        $table->string('reference')->unique();
        $table->foreignId('medecin_id')->constrained()->cascadeOnDelete();
        $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
        $table->date('date');
        $table->time('heure');
        $table->enum('mode_paiement',['en_ligne','au_cabinet'])->default('au_cabinet');
        $table->enum('statut',['en_attente','confirme','refuse','termine'])->default('en_attente');
        $table->enum('statut_paiement',['en_attente','paye','rembourse'])->default('en_attente');
        $table->integer('montant')->default(20000); // en FCFA par ex.
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rendez_vouses');
    }
};
