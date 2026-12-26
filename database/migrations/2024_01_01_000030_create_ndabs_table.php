<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ndabs', function (Blueprint $table) {
            $table->id();
            $table->string('nom_medumba', 250);
            $table->string('prononciation', 250)->nullable();
            $table->text('composition')->nullable();
            $table->text('traduction_fr')->nullable();
            $table->string('type_ndab', 20)->default('catalogue');
            $table->foreignId('chefferie_origine_id')->nullable()->constrained('chefferies')->nullOnDelete();
            $table->string('source', 20)->default('pdf_tableau2');
            $table->unsignedSmallInteger('numero_pdf')->nullable();
            $table->timestamps();

            $table->index('nom_medumba');
            $table->index('type_ndab');
            $table->index('source');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ndabs');
    }
};
