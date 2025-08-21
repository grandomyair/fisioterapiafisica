<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class HistoriaClinica extends Model
{
    use HasFactory;

    protected $table = 'historias_clinicas';
    protected $primaryKey = 'expediente';
    
    protected $fillable = [
        'nombre_paciente',
        'terapeuta',
        'datos_paciente',
        'documento',
        'fecha_inicio',
        'fecha_termino'
    ];

    protected $casts = [
        'datos_paciente' => 'array', // Esto es importante para que Laravel maneje automáticamente el JSON
        'fecha_inicio' => 'datetime',
        'fecha_termino' => 'datetime',
    ];

    // Accessor para obtener el número de expediente (usando el ID)
    public function getNumeroExpedienteAttribute()
    {
        return str_pad($this->expediente, 6, '0', STR_PAD_LEFT); // Formato: 000001
    }

    // Scope para buscar por nombre de paciente
    public function scopeBuscarPorNombre($query, $nombre)
    {
        return $query->where('nombre_paciente', 'like', '%' . $nombre . '%');
    }

    // Scope para historias completadas (con PDF generado)
    public function scopeCompletadas($query)
    {
        return $query->whereNotNull('documento')->whereNotNull('fecha_termino');
    }

    // Scope para borradores (sin PDF)
    public function scopeBorradores($query)
    {
        return $query->whereNull('documento')->whereNull('fecha_termino');
    }
}