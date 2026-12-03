<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cartels', function (Blueprint $table) {
            $table->id();
            // Clé étrangère vers la table artworks (supprime le cartel si l'œuvre est supprimée)
            $table->foreignId('artwork_id')->constrained('artworks')->onDelete('cascade');
            $table->enum('status', ['généré', 'non_généré'])->default('non_généré');
            $table->timestamp('generated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cartels');
    }
};
