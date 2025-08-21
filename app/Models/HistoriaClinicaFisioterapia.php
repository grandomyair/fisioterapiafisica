<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoriaClinicaFisioterapia extends Model
{
    protected $fillable = [
    'nombre_completo',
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
    'antecedentes',
    'habitos_salud',
    'antecedentes_gineco',
    'marcha',
    'movilidad',
    'facies',
    'actitud',
    'cirugia',
    'escala_dolor_segmento',
    'escala_dolor_resultado',
    'circunstancias',
    'tipo_dolor',
    'antiguedad',
    'localizacion',
    'actividades',
    'irradiacion',
    'aumento',
    'atenuantes',
    'duracion',
    'no_expediente',
    'fecha_hora',
    'fecha_termino',
];
}
