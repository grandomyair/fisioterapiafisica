<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('historia_clinica_fisioterapia')) {
            Schema::table('historia_clinica_fisioterapia', function (Blueprint $table) {
                if (!Schema::hasColumn('historia_clinica_fisioterapia', 'sexo')) {
                    $table->string('sexo')->nullable();
                }
                if (!Schema::hasColumn('historia_clinica_fisioterapia', 'ocupacion')) {
                    $table->string('ocupacion')->nullable();
                }
                if (!Schema::hasColumn('historia_clinica_fisioterapia', 'edad')) {
                    $table->integer('edad')->nullable();
                }
                if (!Schema::hasColumn('historia_clinica_fisioterapia', 'escolaridad')) {
                    $table->string('escolaridad')->nullable();
                }
                if (!Schema::hasColumn('historia_clinica_fisioterapia', 'estado_civil')) {
                    $table->string('estado_civil')->nullable();
                }
                if (!Schema::hasColumn('historia_clinica_fisioterapia', 'domicilio')) {
                    $table->string('domicilio')->nullable();
                }
                if (!Schema::hasColumn('historia_clinica_fisioterapia', 'telefono')) {
                    $table->string('telefono')->nullable();
                }
                if (!Schema::hasColumn('historia_clinica_fisioterapia', 'telefono_emergencia')) {
                    $table->string('telefono_emergencia')->nullable();
                }
                if (!Schema::hasColumn('historia_clinica_fisioterapia', 'tipo_sangre')) {
                    $table->string('tipo_sangre')->nullable();
                }
                if (!Schema::hasColumn('historia_clinica_fisioterapia', 'peso')) {
                    $table->decimal('peso', 5, 2)->nullable();
                }
                if (!Schema::hasColumn('historia_clinica_fisioterapia', 'estatura')) {
                    $table->decimal('estatura', 5, 2)->nullable();
                }
                if (!Schema::hasColumn('historia_clinica_fisioterapia', 'imc')) {
                    $table->decimal('imc', 5, 2)->nullable();
                }
                if (!Schema::hasColumn('historia_clinica_fisioterapia', 'ta')) {
                    $table->string('ta')->nullable();
                }
                if (!Schema::hasColumn('historia_clinica_fisioterapia', 'temperatura')) {
                    $table->decimal('temperatura', 4, 1)->nullable();
                }
                if (!Schema::hasColumn('historia_clinica_fisioterapia', 'fc')) {
                    $table->integer('fc')->nullable();
                }
                if (!Schema::hasColumn('historia_clinica_fisioterapia', 'fr')) {
                    $table->integer('fr')->nullable();
                }
                if (!Schema::hasColumn('historia_clinica_fisioterapia', 'motivo_consulta')) {
                    $table->text('motivo_consulta')->nullable();
                }
                if (!Schema::hasColumn('historia_clinica_fisioterapia', 'terapeuta')) {
                    $table->string('terapeuta')->nullable();
                }
                if (!Schema::hasColumn('historia_clinica_fisioterapia', 'tratamientos_previos')) {
                    $table->text('tratamientos_previos')->nullable();
                }
                if (!Schema::hasColumn('historia_clinica_fisioterapia', 'no_expediente')) {
                    $table->string('no_expediente')->nullable();
                }
                if (!Schema::hasColumn('historia_clinica_fisioterapia', 'fecha_hora')) {
                    $table->dateTime('fecha_hora')->nullable();
                }
                if (!Schema::hasColumn('historia_clinica_fisioterapia', 'fecha_termino')) {
                    $table->dateTime('fecha_termino')->nullable();
                }
                if (!Schema::hasColumn('historia_clinica_fisioterapia', 'created_at') && !Schema::hasColumn('historia_clinica_fisioterapia', 'updated_at')) {
                    $table->timestamps();
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('historia_clinica_fisioterapia')) {
            Schema::table('historia_clinica_fisioterapia', function (Blueprint $table) {
                $columnas = [
                    'sexo',
                    'ocupacion',
                    'edad',
                    'escolaridad',
                    'estado_civil',
                    'domicilio',
                    'telefono',
                    'telefono_emergencia',
                    'tipo_sangre',
                    'peso',
                    'estatura',
                    'imc',
                    'ta',
                    'temperatura',
                    'fc',
                    'fr',
                    'motivo_consulta',
                    'terapeuta',
                    'tratamientos_previos',
                    'no_expediente',
                    'fecha_hora',
                    'fecha_termino',
                    'created_at',
                    'updated_at'
                ];

                foreach ($columnas as $columna) {
                    if (Schema::hasColumn('historia_clinica_fisioterapia', $columna)) {
                        $table->dropColumn($columna);
                    }
                }
            });
        }
    }
};
