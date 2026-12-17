<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Favorieten horen nu bij een account. Oude cookie-favorieten hebben geen eigenaar en vervallen.
        Schema::dropIfExists('favorieten');

        Schema::create('favorieten', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('kenteken', 6);
            $table->string('omschrijving')->nullable();
            $table->unsignedInteger('verkoopwaarde')->nullable();
            $table->unsignedInteger('inkoopwaarde')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'kenteken']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorieten');

        Schema::create('favorieten', function (Blueprint $table) {
            $table->id();
            $table->string('bezoeker_id', 64)->index();
            $table->string('kenteken', 6);
            $table->string('omschrijving')->nullable();
            $table->unsignedInteger('verkoopwaarde')->nullable();
            $table->unsignedInteger('inkoopwaarde')->nullable();
            $table->timestamps();
            $table->unique(['bezoeker_id', 'kenteken']);
        });
    }
};
