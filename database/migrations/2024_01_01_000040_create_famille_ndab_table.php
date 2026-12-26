<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('famille_ndab', function (Blueprint $table) {
            $table->foreignId('famille_id')->constrained('familles')->cascadeOnDelete();
            $table->foreignId('ndab_id')->constrained('ndabs')->cascadeOnDelete();
            $table->primary(['famille_id', 'ndab_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('famille_ndab');
    }
};
