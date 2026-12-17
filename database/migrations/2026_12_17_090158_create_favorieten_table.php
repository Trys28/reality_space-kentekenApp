<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Favorieten zonder login: gekoppeld aan een bezoekers-id in een cookie.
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

    public function down(): void
    {
        Schema::dropIfExists('favorieten');
    }
};
