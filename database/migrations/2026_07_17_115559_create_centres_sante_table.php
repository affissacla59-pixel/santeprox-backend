<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('centres_sante', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nom');
            $table->enum('type', ['hopital', 'clinique', 'centre_sante', 'cabinet_medical'])->default('centre_sante');
            $table->string('adresse');
            $table->string('ville');
            $table->string('commune');
            $table->string('telephone')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->timestamps();

            $table->index(['ville', 'commune']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('centres_sante');
    }
};