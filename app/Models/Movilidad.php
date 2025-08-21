<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movilidad extends Model
{
    use HasFactory;

    // Nombre de la tabla si no sigue el plural 'movilidads'
    protected $table = 'movilidad';

    // Campos asignables masivamente (debes ajustar con los nombres reales de los inputs)
    protected $fillable = [
        // Miembros superiores - hombro
        'hombro_flexion_1', 'hombro_extension_1', 'hombro_abd_1', 'hombro_add_1',
        'hombro_flexion_2', 'hombro_extension_2', 'hombro_abd_2', 'hombro_add_2',
        'hombro_flexion_3', 'hombro_extension_3', 'hombro_abd_3', 'hombro_add_3',
        'hombro_flexion_4', 'hombro_extension_4', 'hombro_abd_4', 'hombro_add_4',

        // Rotación y codo
        'rotacion_externa_1', 'rotacion_interna_1', 'codo_flexion_1', 'codo_extension_1',
        'rotacion_externa_2', 'rotacion_interna_2', 'codo_flexion_2', 'codo_extension_2',
        'rotacion_externa_3', 'rotacion_interna_3', 'codo_flexion_3', 'codo_extension_3',
        'rotacion_externa_4', 'rotacion_interna_4', 'codo_flexion_4', 'codo_extension_4',

        // Antebrazo y desviación
        'antebrazo_supinacion_1', 'antebrazo_pronacion_1', 'desviacion_flexion_1', 'desviacion_extension_1',
        'antebrazo_supinacion_2', 'antebrazo_pronacion_2', 'desviacion_flexion_2', 'desviacion_extension_2',
        'antebrazo_supinacion_3', 'antebrazo_pronacion_3', 'desviacion_flexion_3', 'desviacion_extension_3',
        'antebrazo_supinacion_4', 'antebrazo_pronacion_4', 'desviacion_flexion_4', 'desviacion_extension_4',

        // Reflexión y dedos
        'reflexion_palmar_1', 'reflexion_dorsal_1', 'dedo_indice_1', 'mcf_1', 'ifp_1', 'ifd_1', 'abd_1',
        'reflexion_palmar_2', 'reflexion_dorsal_2', 'dedo_anular_2', 'mcf_2', 'ifp_2', 'ifd_2', 'abd_2',
        'reflexion_palmar_3', 'reflexion_dorsal_3', 'dedo_menique_3', 'mcf_3', 'ifp_3', 'ifd_3', 'abd_3',
        'reflexion_palmar_4', 'reflexion_dorsal_4', 'dedo_pulgar_4', 'mcf_4', 'ifp_4', 'ifd_4', 'abd_4',

        // Miembros inferiores - cadera, rodilla, tobillo
        'flexion_cadera_decubito_1', 'flexion_cadera_decubito_2', 'flexion_cadera_decubito_3', 'flexion_cadera_decubito_4',
        'extension_cadera_1', 'extension_cadera_2', 'extension_cadera_3', 'extension_cadera_4',

        'flexion_cadera_rodilla_doblada_1', 'flexion_cadera_rodilla_doblada_2', 'flexion_cadera_rodilla_doblada_3', 'flexion_cadera_rodilla_doblada_4',

        'rodilla_flexionada_1', 'rodilla_extendida_1',
        'rodilla_flexionada_2', 'rodilla_extendida_2',
        'rodilla_flexionada_3', 'rodilla_extendida_3',
        'rodilla_flexionada_4', 'rodilla_extendida_4',

        'cadera_abd_1', 'cadera_add_1',
        'cadera_abd_2', 'cadera_add_2',
        'cadera_abd_3', 'cadera_add_3',
        'cadera_abd_4', 'cadera_add_4',

        'flexion_plantar_1', 'flexion_dorsal_1',
        'flexion_plantar_2', 'flexion_dorsal_2',
        'flexion_plantar_3', 'flexion_dorsal_3',
        'flexion_plantar_4', 'flexion_dorsal_4',

        'rotacion_ext_1', 'rotacion_int_1',
        'rotacion_ext_2', 'rotacion_int_2',
        'rotacion_ext_3', 'rotacion_int_3',
        'rotacion_ext_4', 'rotacion_int_4',

        'tobillo_inv_1', 'tobillo_eve_1',
        'tobillo_inv_2', 'tobillo_eve_2',
        'tobillo_inv_3', 'tobillo_eve_3',
        'tobillo_inv_4', 'tobillo_eve_4',

        // Observaciones generales (puedes cambiar a texto largo si quieres)
        'observaciones_miembros_superiores',
        'observaciones_miembros_inferiores',
    ];
}
