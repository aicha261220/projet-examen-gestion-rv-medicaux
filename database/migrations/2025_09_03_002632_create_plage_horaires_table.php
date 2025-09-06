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
        Schema::create('plage_horaires', function (Blueprint $table) {
        $table->id();
        $table->foreignId('medecin_id')->constrained()->cascadeOnDelete();
        $table->date('jour');
        $table->time('debut');
        $table->time('fin');
        $table->boolean('active')->default(true);
        $table->timestamps();
        $table->unique(['medecin_id','jour','debut','fin']);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plage_horaires');
    }
};
