<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('historias_clinicas', function (Blueprint $table) {
            $table->id('expediente'); 
            $table->string('nombre_paciente')->nullable(); 
            $table->longText('documento')->nullable(); 
            $table->datetime('fecha_inicio')->nullable();
            $table->datetime('fecha_termino')->nullable();
            $table->string('terapeuta')->nullable();
            $table->json('datos_paciente')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('historias_clinicas');
    }
};