<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pharmacies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nom');
            $table->string('adresse');
            $table->string('ville');
            $table->string('commune');
            $table->string('telephone')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->boolean('de_garde')->default(false);
            $table->dateTime('garde_debut')->nullable();
            $table->dateTime('garde_fin')->nullable();
            $table->timestamps();

            $table->index(['ville', 'commune']);
            $table->index('de_garde');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pharmacies');
    }
};