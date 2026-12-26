<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('villages', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100);
            $table->foreignId('chefferie_id')->nullable()->constrained('chefferies')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('ndab_village', function (Blueprint $table) {
            $table->foreignId('ndab_id')->constrained('ndabs')->cascadeOnDelete();
            $table->foreignId('village_id')->constrained('villages')->cascadeOnDelete();
            $table->primary(['ndab_id', 'village_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ndab_village');
        Schema::dropIfExists('villages');
    }
};
