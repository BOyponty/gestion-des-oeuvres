<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artworks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('artist_name');
            $table->string('year')->nullable();
            $table->string('technique')->nullable();
            $table->string('dimensions')->nullable();
            $table->string('image_path')->nullable();
            $table->string('series')->nullable();
            $table->enum('status', ['disponible', 'vendue'])->default('disponible');
            $table->decimal('price', 10, 2)->nullable();
            $table->date('acquisition_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artworks');
    }
};
