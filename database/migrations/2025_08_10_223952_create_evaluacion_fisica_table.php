<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEvaluacionFisicaTable extends Migration
{
    public function up()
    {
        Schema::create('evaluacion_fisica', function (Blueprint $table) {
            $table->id();

            // Observaciones generales
            $table->text('observaciones_generales_1')->nullable();
            $table->text('observaciones_generales_2')->nullable();
            $table->text('observaciones_generales_3')->nullable();
            $table->text('observaciones_generales_4')->nullable();
            $table->text('observaciones_generales_5')->nullable();
            $table->text('observaciones_generales_6')->nullable();
            $table->text('observaciones_generales_7')->nullable();

            // FASE DE APOYO - checkbox sí/no + texto especificar
            $table->boolean('fase_apoyo_contacto_inicial_si')->default(false);
            $table->boolean('fase_apoyo_contacto_inicial_no')->default(false);
            $table->text('fase_apoyo_contacto_inicial_especifique')->nullable();

            $table->boolean('fase_apoyo_respuesta_carga_si')->default(false);
            $table->boolean('fase_apoyo_respuesta_carga_no')->default(false);
            $table->text('fase_apoyo_respuesta_carga_especifique')->nullable();

            $table->boolean('fase_apoyo_apoyo_medio_inicial_si')->default(false);
            $table->boolean('fase_apoyo_apoyo_medio_inicial_no')->default(false);
            $table->text('fase_apoyo_apoyo_medio_inicial_especifique')->nullable();

            $table->boolean('fase_apoyo_apoyo_medio_si')->default(false);
            $table->boolean('fase_apoyo_apoyo_medio_no')->default(false);
            $table->text('fase_apoyo_apoyo_medio_especifique')->nullable();

            $table->boolean('fase_apoyo_apoyo_medio_final_si')->default(false);
            $table->boolean('fase_apoyo_apoyo_medio_final_no')->default(false);
            $table->text('fase_apoyo_apoyo_medio_final_especifique')->nullable();

            // FASE DE BALANCE
            $table->boolean('fase_balance_apoyo_final_si')->default(false);
            $table->boolean('fase_balance_apoyo_final_no')->default(false);
            $table->text('fase_balance_apoyo_final_especifique')->nullable();

            $table->boolean('fase_balance_pre_balanceo_si')->default(false);
            $table->boolean('fase_balance_pre_balanceo_no')->default(false);
            $table->text('fase_balance_pre_balanceo_especifique')->nullable();

            $table->boolean('fase_balance_balanceo_inicial_si')->default(false);
            $table->boolean('fase_balance_balanceo_inicial_no')->default(false);
            $table->text('fase_balance_balanceo_inicial_especifique')->nullable();

            $table->boolean('fase_balance_balanceo_medio_si')->default(false);
            $table->boolean('fase_balance_balanceo_medio_no')->default(false);
            $table->text('fase_balance_balanceo_medio_especifique')->nullable();

            $table->boolean('fase_balance_balanceo_final_si')->default(false);
            $table->boolean('fase_balance_balanceo_final_no')->default(false);
            $table->text('fase_balance_balanceo_final_especifique')->nullable();

            // Antebrazo
            $table->text('antebrazo_externa_1')->nullable();
            $table->text('antebrazo_interna_1')->nullable();
            $table->text('antebrazo_externa_2')->nullable();
            $table->text('antebrazo_interna_2')->nullable();
            $table->text('antebrazo_externa_3')->nullable();
            $table->text('antebrazo_interna_3')->nullable();
            $table->text('antebrazo_externa_4')->nullable();
            $table->text('antebrazo_interna_4')->nullable();

            // Desviación
            $table->text('desviacion_flexion_1')->nullable();
            $table->text('desviacion_ext_1')->nullable();
            $table->text('desviacion_flexion_2')->nullable();
            $table->text('desviacion_ext_2')->nullable();
            $table->text('desviacion_flexion_3')->nullable();
            $table->text('desviacion_ext_3')->nullable();
            $table->text('desviacion_flexion_4')->nullable();
            $table->text('desviacion_ext_4')->nullable();

            // Reflexión
            $table->text('reflexion_palmar_1')->nullable();
            $table->text('reflexion_dorsal_1')->nullable();
            $table->text('reflexion_palmar_2')->nullable();
            $table->text('reflexion_dorsal_2')->nullable();
            $table->text('reflexion_palmar_3')->nullable();
            $table->text('reflexion_dorsal_3')->nullable();
            $table->text('reflexion_palmar_4')->nullable();
            $table->text('reflexion_dorsal_4')->nullable();

            // Dedos
            $table->text('dedos_indice_mcf')->nullable();
            $table->text('dedos_indice_ifp')->nullable();
            $table->text('dedos_indice_ifd')->nullable();
            $table->text('dedos_indice_abd')->nullable();
            $table->text('dedos_medio_mcf')->nullable();
            $table->text('dedos_medio_ifp')->nullable();
            $table->text('dedos_medio_ifd')->nullable();
            $table->text('dedos_medio_abd')->nullable();
            $table->text('dedos_anular_mcf')->nullable();
            $table->text('dedos_anular_ifp')->nullable();
            $table->text('dedos_anular_ifd')->nullable();
            $table->text('dedos_anular_abd')->nullable();
            $table->text('dedos_menique_mcf')->nullable();
            $table->text('dedos_menique_ifp')->nullable();
            $table->text('dedos_menique_ifd')->nullable();
            $table->text('dedos_menique_abd')->nullable();
            $table->text('dedos_pulgar_mcf')->nullable();
            $table->text('dedos_pulgar_ifp')->nullable();
            $table->text('dedos_pulgar_abd')->nullable();

            // Movilidad miembros inferiores
            $table->text('flexion_cadera_c_rod_ext_1')->nullable();
            $table->text('flexion_cadera_c_rod_ext_2')->nullable();
            $table->text('flexion_cadera_c_rod_ext_3')->nullable();
            $table->text('flexion_cadera_c_rod_ext_4')->nullable();
            $table->text('extension_cadera_1')->nullable();
            $table->text('extension_cadera_2')->nullable();
            $table->text('extension_cadera_3')->nullable();
            $table->text('extension_cadera_4')->nullable();

            $table->text('flexion_cadera_rod_doblada_1')->nullable();
            $table->text('flexion_cadera_rod_doblada_2')->nullable();
            $table->text('flexion_cadera_rod_doblada_3')->nullable();
            $table->text('flexion_cadera_rod_doblada_4')->nullable();

            $table->text('rodilla_flexionada_1')->nullable();
            $table->text('rodilla_extendida_1')->nullable();
            $table->text('rodilla_flexionada_2')->nullable();
            $table->text('rodilla_extendida_2')->nullable();
            $table->text('rodilla_flexionada_3')->nullable();
            $table->text('rodilla_extendida_3')->nullable();
            $table->text('rodilla_flexionada_4')->nullable();
            $table->text('rodilla_extendida_4')->nullable();

            $table->text('cadera_abd_1')->nullable();
            $table->text('cadera_add_1')->nullable();
            $table->text('flexion_plant_1')->nullable();
            $table->text('flexion_dors_1')->nullable();

            $table->text('cadera_abd_2')->nullable();
            $table->text('cadera_add_2')->nullable();
            $table->text('flexion_plant_2')->nullable();
            $table->text('flexion_dors_2')->nullable();

            $table->text('cadera_abd_3')->nullable();
            $table->text('cadera_add_3')->nullable();
            $table->text('flexion_plant_3')->nullable();
            $table->text('flexion_dors_3')->nullable();

            $table->text('cadera_abd_4')->nullable();
            $table->text('cadera_add_4')->nullable();
            $table->text('flexion_plant_4')->nullable();
            $table->text('flexion_dors_4')->nullable();

            $table->text('rotacion_ext_1')->nullable();
            $table->text('rotacion_int_1')->nullable();
            $table->text('tobillo_inv_1')->nullable();
            $table->text('tobillo_eve_1')->nullable();

            $table->text('rotacion_ext_2')->nullable();
            $table->text('rotacion_int_2')->nullable();
            $table->text('tobillo_inv_2')->nullable();
            $table->text('tobillo_eve_2')->nullable();

            $table->text('rotacion_ext_3')->nullable();
            $table->text('rotacion_int_3')->nullable();
            $table->text('tobillo_inv_3')->nullable();
            $table->text('tobillo_eve_3')->nullable();

            $table->text('rotacion_ext_4')->nullable();
            $table->text('rotacion_int_4')->nullable();
            $table->text('tobillo_inv_4')->nullable();
            $table->text('tobillo_eve_4')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('evaluacion_fisica');
    }
}
