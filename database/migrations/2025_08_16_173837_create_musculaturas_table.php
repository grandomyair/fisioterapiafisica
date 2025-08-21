<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('musculaturas', function (Blueprint $table) {
    $table->id();

    // Sección muscular
    $table->string('m_sup_izq_eval1')->nullable();
    $table->string('m_sup_der_eval1')->nullable();
    $table->string('m_sup_izq_eval2')->nullable();
    $table->string('m_sup_der_eval2')->nullable();

    $table->string('m_inf_izq_eval1')->nullable();
    $table->string('m_inf_der_eval1')->nullable();
    $table->string('m_inf_izq_eval2')->nullable();
    $table->string('m_inf_der_eval2')->nullable();

    $table->string('tronco_izq_eval1')->nullable();
    $table->string('tronco_der_eval1')->nullable();
    $table->string('tronco_izq_eval2')->nullable();
    $table->string('tronco_der_eval2')->nullable();

    $table->string('cuello_izq_eval1')->nullable();
    $table->string('cuello_der_eval1')->nullable();
    $table->string('cuello_izq_eval2')->nullable();
    $table->string('cuello_der_eval2')->nullable();

    // Sección goniométrica
    $table->string('g_m_sup_izq_eval1')->nullable();
    $table->string('g_m_sup_der_eval1')->nullable();
    $table->string('g_m_sup_izq_eval2')->nullable();
    $table->string('g_m_sup_der_eval2')->nullable();

    $table->string('g_m_inf_izq_eval1')->nullable();
    $table->string('g_m_inf_der_eval1')->nullable();
    $table->string('g_m_inf_izq_eval2')->nullable();
    $table->string('g_m_inf_der_eval2')->nullable();

    $table->string('g_tronco_izq_eval1')->nullable();
    $table->string('g_tronco_der_eval1')->nullable();
    $table->string('g_tronco_izq_eval2')->nullable();
    $table->string('g_tronco_der_eval2')->nullable();

    $table->string('g_cuello_izq_eval1')->nullable();
    $table->string('g_cuello_der_eval1')->nullable();
    $table->string('g_cuello_izq_eval2')->nullable();
    $table->string('g_cuello_der_eval2')->nullable();

    // Textos largos
    $table->text('nota_clinica')->nullable();
    $table->text('subjetivo')->nullable();
    $table->text('analisis')->nullable();
    $table->text('plan_accion')->nullable();

    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('musculaturas');
    }
};
