<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('themes', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100);
            $table->unsignedTinyInteger('numero_tableau');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('ndab_theme', function (Blueprint $table) {
            $table->foreignId('ndab_id')->constrained('ndabs')->cascadeOnDelete();
            $table->foreignId('theme_id')->constrained('themes')->cascadeOnDelete();
            $table->primary(['ndab_id', 'theme_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ndab_theme');
        Schema::dropIfExists('themes');
    }
};
