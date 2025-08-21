<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('historias_clinicas', function (Blueprint $table) {
            $table->string('nombre_paciente')->nullable()->change();
            $table->longText('documento')->nullable()->change();
            $table->datetime('fecha_inicio')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('historias_clinicas', function (Blueprint $table) {
            $table->string('nombre_paciente')->nullable(false)->change();
            $table->longText('documento')->nullable(false)->change();
            $table->datetime('fecha_inicio')->nullable(false)->change();
        });
    }
};