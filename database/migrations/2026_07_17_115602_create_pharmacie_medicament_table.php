<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pharmacie_medicament', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pharmacie_id')->constrained('pharmacies')->cascadeOnDelete();
            $table->foreignId('medicament_id')->constrained('medicaments')->cascadeOnDelete();
            $table->unsignedInteger('quantite')->default(0);
            $table->boolean('disponible')->default(false);
            $table->decimal('prix', 10, 2)->nullable();
            $table->timestamp('derniere_maj')->nullable();
            $table->timestamps();

            $table->unique(['pharmacie_id', 'medicament_id']);
            $table->index('disponible');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pharmacie_medicament');
    }
};