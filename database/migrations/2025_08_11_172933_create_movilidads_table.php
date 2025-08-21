<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMovilidadsTable extends Migration
{
    public function up()
    {
        Schema::create('movilidad', function (Blueprint $table) {
            $table->id();

            // Miembros superiores - hombro
            $table->decimal('hombro_flexion_1', 5, 2)->nullable();
            $table->decimal('hombro_extension_1', 5, 2)->nullable();
            $table->decimal('hombro_abd_1', 5, 2)->nullable();
            $table->decimal('hombro_add_1', 5, 2)->nullable();

            $table->decimal('hombro_flexion_2', 5, 2)->nullable();
            $table->decimal('hombro_extension_2', 5, 2)->nullable();
            $table->decimal('hombro_abd_2', 5, 2)->nullable();
            $table->decimal('hombro_add_2', 5, 2)->nullable();

            $table->decimal('hombro_flexion_3', 5, 2)->nullable();
            $table->decimal('hombro_extension_3', 5, 2)->nullable();
            $table->decimal('hombro_abd_3', 5, 2)->nullable();
            $table->decimal('hombro_add_3', 5, 2)->nullable();

            $table->decimal('hombro_flexion_4', 5, 2)->nullable();
            $table->decimal('hombro_extension_4', 5, 2)->nullable();
            $table->decimal('hombro_abd_4', 5, 2)->nullable();
            $table->decimal('hombro_add_4', 5, 2)->nullable();

            // Miembros superiores - rotación y codo
            $table->decimal('rotacion_externa_1', 5, 2)->nullable();
            $table->decimal('rotacion_interna_1', 5, 2)->nullable();
            $table->decimal('codo_flexion_1', 5, 2)->nullable();
            $table->decimal('codo_extension_1', 5, 2)->nullable();

            $table->decimal('rotacion_externa_2', 5, 2)->nullable();
            $table->decimal('rotacion_interna_2', 5, 2)->nullable();
            $table->decimal('codo_flexion_2', 5, 2)->nullable();
            $table->decimal('codo_extension_2', 5, 2)->nullable();

            $table->decimal('rotacion_externa_3', 5, 2)->nullable();
            $table->decimal('rotacion_interna_3', 5, 2)->nullable();
            $table->decimal('codo_flexion_3', 5, 2)->nullable();
            $table->decimal('codo_extension_3', 5, 2)->nullable();

            $table->decimal('rotacion_externa_4', 5, 2)->nullable();
            $table->decimal('rotacion_interna_4', 5, 2)->nullable();
            $table->decimal('codo_flexion_4', 5, 2)->nullable();
            $table->decimal('codo_extension_4', 5, 2)->nullable();

            // Miembros superiores - antebrazo y desviación
            $table->decimal('antebrazo_supinacion_1', 5, 2)->nullable();
            $table->decimal('antebrazo_pronacion_1', 5, 2)->nullable();
            $table->decimal('desviacion_flexion_1', 5, 2)->nullable();
            $table->decimal('desviacion_extension_1', 5, 2)->nullable();

            $table->decimal('antebrazo_supinacion_2', 5, 2)->nullable();
            $table->decimal('antebrazo_pronacion_2', 5, 2)->nullable();
            $table->decimal('desviacion_flexion_2', 5, 2)->nullable();
            $table->decimal('desviacion_extension_2', 5, 2)->nullable();

            $table->decimal('antebrazo_supinacion_3', 5, 2)->nullable();
            $table->decimal('antebrazo_pronacion_3', 5, 2)->nullable();
            $table->decimal('desviacion_flexion_3', 5, 2)->nullable();
            $table->decimal('desviacion_extension_3', 5, 2)->nullable();

            $table->decimal('antebrazo_supinacion_4', 5, 2)->nullable();
            $table->decimal('antebrazo_pronacion_4', 5, 2)->nullable();
            $table->decimal('desviacion_flexion_4', 5, 2)->nullable();
            $table->decimal('desviacion_extension_4', 5, 2)->nullable();

            // Miembros superiores - reflexión y dedos
            $table->decimal('reflexion_palmar_1', 5, 2)->nullable();
            $table->decimal('reflexion_dorsal_1', 5, 2)->nullable();
            $table->string('dedo_indice_1')->nullable();  // Si es texto, string está bien
            $table->decimal('mcf_1', 5, 2)->nullable();
            $table->decimal('ifp_1', 5, 2)->nullable();
            $table->decimal('ifd_1', 5, 2)->nullable();
            $table->decimal('abd_1', 5, 2)->nullable();

            $table->decimal('reflexion_palmar_2', 5, 2)->nullable();
            $table->decimal('reflexion_dorsal_2', 5, 2)->nullable();
            $table->string('dedo_anular_2')->nullable();
            $table->decimal('mcf_2', 5, 2)->nullable();
            $table->decimal('ifp_2', 5, 2)->nullable();
            $table->decimal('ifd_2', 5, 2)->nullable();
            $table->decimal('abd_2', 5, 2)->nullable();

            $table->decimal('reflexion_palmar_3', 5, 2)->nullable();
            $table->decimal('reflexion_dorsal_3', 5, 2)->nullable();
            $table->string('dedo_menique_3')->nullable();
            $table->decimal('mcf_3', 5, 2)->nullable();
            $table->decimal('ifp_3', 5, 2)->nullable();
            $table->decimal('ifd_3', 5, 2)->nullable();
            $table->decimal('abd_3', 5, 2)->nullable();

            $table->decimal('reflexion_palmar_4', 5, 2)->nullable();
            $table->decimal('reflexion_dorsal_4', 5, 2)->nullable();
            $table->string('dedo_pulgar_4')->nullable();
            $table->decimal('mcf_4', 5, 2)->nullable();
            $table->decimal('ifp_4', 5, 2)->nullable();
            $table->decimal('ifd_4', 5, 2)->nullable();
            $table->decimal('abd_4', 5, 2)->nullable();

            // Miembros inferiores - flexion cadera decúbito
            $table->decimal('flexion_cadera_decubito_1', 5, 2)->nullable();
            $table->decimal('flexion_cadera_decubito_2', 5, 2)->nullable();
            $table->decimal('flexion_cadera_decubito_3', 5, 2)->nullable();
            $table->decimal('flexion_cadera_decubito_4', 5, 2)->nullable();

            // Extensión cadera
            $table->decimal('extension_cadera_1', 5, 2)->nullable();
            $table->decimal('extension_cadera_2', 5, 2)->nullable();
            $table->decimal('extension_cadera_3', 5, 2)->nullable();
            $table->decimal('extension_cadera_4', 5, 2)->nullable();

            // Flexión cadera con rodilla doblada
            $table->decimal('flexion_cadera_rodilla_doblada_1', 5, 2)->nullable();
            $table->decimal('flexion_cadera_rodilla_doblada_2', 5, 2)->nullable();
            $table->decimal('flexion_cadera_rodilla_doblada_3', 5, 2)->nullable();
            $table->decimal('flexion_cadera_rodilla_doblada_4', 5, 2)->nullable();

            // Rodilla flexionada y extendida
            $table->decimal('rodilla_flexionada_1', 5, 2)->nullable();
            $table->decimal('rodilla_extendida_1', 5, 2)->nullable();
            $table->decimal('rodilla_flexionada_2', 5, 2)->nullable();
            $table->decimal('rodilla_extendida_2', 5, 2)->nullable();
            $table->decimal('rodilla_flexionada_3', 5, 2)->nullable();
            $table->decimal('rodilla_extendida_3', 5, 2)->nullable();
            $table->decimal('rodilla_flexionada_4', 5, 2)->nullable();
            $table->decimal('rodilla_extendida_4', 5, 2)->nullable();

            // Cadera ABD y ADD
            $table->decimal('cadera_abd_1', 5, 2)->nullable();
            $table->decimal('cadera_add_1', 5, 2)->nullable();
            $table->decimal('cadera_abd_2', 5, 2)->nullable();
            $table->decimal('cadera_add_2', 5, 2)->nullable();
            $table->decimal('cadera_abd_3', 5, 2)->nullable();
            $table->decimal('cadera_add_3', 5, 2)->nullable();
            $table->decimal('cadera_abd_4', 5, 2)->nullable();
            $table->decimal('cadera_add_4', 5, 2)->nullable();

            // Flexión plantar y dorsal
            $table->decimal('flexion_plantar_1', 5, 2)->nullable();
            $table->decimal('flexion_dorsal_1', 5, 2)->nullable();
            $table->decimal('flexion_plantar_2', 5, 2)->nullable();
            $table->decimal('flexion_dorsal_2', 5, 2)->nullable();
            $table->decimal('flexion_plantar_3', 5, 2)->nullable();
            $table->decimal('flexion_dorsal_3', 5, 2)->nullable();
            $table->decimal('flexion_plantar_4', 5, 2)->nullable();
            $table->decimal('flexion_dorsal_4', 5, 2)->nullable();

            // Rotación tobillo
            $table->decimal('rotacion_ext_1', 5, 2)->nullable();
            $table->decimal('rotacion_int_1', 5, 2)->nullable();
            $table->decimal('rotacion_ext_2', 5, 2)->nullable();
            $table->decimal('rotacion_int_2', 5, 2)->nullable();
            $table->decimal('rotacion_ext_3', 5, 2)->nullable();
            $table->decimal('rotacion_int_3', 5, 2)->nullable();
            $table->decimal('rotacion_ext_4', 5, 2)->nullable();
            $table->decimal('rotacion_int_4', 5, 2)->nullable();

            // Tobillo INV y EVE
            $table->decimal('tobillo_inv_1', 5, 2)->nullable();
            $table->decimal('tobillo_eve_1', 5, 2)->nullable();
            $table->decimal('tobillo_inv_2', 5, 2)->nullable();
            $table->decimal('tobillo_eve_2', 5, 2)->nullable();
            $table->decimal('tobillo_inv_3', 5, 2)->nullable();
            $table->decimal('tobillo_eve_3', 5, 2)->nullable();
            $table->decimal('tobillo_inv_4', 5, 2)->nullable();
            $table->decimal('tobillo_eve_4', 5, 2)->nullable();

            // Observaciones (textos largos)
            $table->text('observaciones_miembros_superiores')->nullable();
            $table->text('observaciones_miembros_inferiores')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('movilidad');
    }
}
