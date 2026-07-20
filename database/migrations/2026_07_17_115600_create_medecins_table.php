<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medecins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('centre_sante_id')->constrained('centres_sante')->cascadeOnDelete();
            $table->string('nom');
            $table->string('specialite');
            $table->string('telephone')->nullable();
            $table->json('disponibilites')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medecins');
    }
};