<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('familles', function (Blueprint $table) {
            $table->id();
            $table->string('nom_mveu', 150);
            $table->string('quartier', 100)->nullable();
            $table->string('type_famille', 10);
            $table->foreignId('chefferie_residence_id')->constrained('chefferies')->cascadeOnDelete();
            $table->foreignId('chefferie_origine_id')->nullable()->constrained('chefferies')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('familles');
    }
};
