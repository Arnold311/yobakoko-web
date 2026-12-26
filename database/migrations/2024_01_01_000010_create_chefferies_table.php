<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chefferies', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100);
            $table->string('departement', 100)->default('Ndé');
            $table->string('arrondissement', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chefferies');
    }
};
