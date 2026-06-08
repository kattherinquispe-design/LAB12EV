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
        Schema::create('obras', function (Blueprint $table) {
    $table->id();
    $table->string('titulo');
    $table->string('tecnica');
    $table->integer('anio');
    $table->decimal('precio',10,2);
    $table->string('imagen')->nullable();

    $table->foreignId('artista_id')
          ->constrained()
          ->onDelete('cascade');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('obras');
    }
};
