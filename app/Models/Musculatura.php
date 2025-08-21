<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Musculatura extends Model
{
    use HasFactory;

    protected $table = 'musculaturas';

    protected $fillable = [
        // Muscular
        'm_sup_izq_eval1', 'm_sup_der_eval1', 'm_sup_izq_eval2', 'm_sup_der_eval2',
        'm_inf_izq_eval1', 'm_inf_der_eval1', 'm_inf_izq_eval2', 'm_inf_der_eval2',
        'tronco_izq_eval1', 'tronco_der_eval1', 'tronco_izq_eval2', 'tronco_der_eval2',
        'cuello_izq_eval1', 'cuello_der_eval1', 'cuello_izq_eval2', 'cuello_der_eval2',

        // Goniométrica
        'g_m_sup_izq_eval1', 'g_m_sup_der_eval1', 'g_m_sup_izq_eval2', 'g_m_sup_der_eval2',
        'g_m_inf_izq_eval1', 'g_m_inf_der_eval1', 'g_m_inf_izq_eval2', 'g_m_inf_der_eval2',
        'g_tronco_izq_eval1', 'g_tronco_der_eval1', 'g_tronco_izq_eval2', 'g_tronco_der_eval2',
        'g_cuello_izq_eval1', 'g_cuello_der_eval1', 'g_cuello_izq_eval2', 'g_cuello_der_eval2',

        // Textos
        'nota_clinica',
        'subjetivo',
        'analisis',
        'plan_accion',
    ];
}
