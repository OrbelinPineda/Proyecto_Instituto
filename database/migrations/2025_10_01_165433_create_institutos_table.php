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
        Schema::create('institutos', function (Blueprint $table) {
            $table->id();
            $table->string('clave_centro_seit',10)->nullable();
            $table->string('rfc_director',13)->nullable();
            $table->string('rfc_subadmvo',13)->nullable();
            $table->string('rfc_subacademico',13)->nullable();
            $table->string('rfc_subplaneacion',13)->nullable();
            $table->string('rfc_jrechum',13)->nullable();
            $table->string('rfc_jescolares',13)->nullable();
            $table->string('director_per_seit',80)->nullable();
            $table->string('firma_per_seit',50)->nullable();
            $table->string('director_dgit',80)->nullable();
            $table->string('firma_dgit', 50)->nullable();
            
                $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('institutos');
    }
};
