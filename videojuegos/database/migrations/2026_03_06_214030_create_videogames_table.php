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
    Schema::create('videogames', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->foreignId('genre_id')->constrained()->cascadeOnDelete();
        $table->string('developer');
        $table->decimal('price', 8, 2);
        $table->date('release_date');
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('videogames');
    }
};