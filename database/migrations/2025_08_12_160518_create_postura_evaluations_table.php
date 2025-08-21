<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePosturaEvaluationsTable extends Migration
{
    public function up()
    {
        Schema::create('postura_evaluations', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            // Postura general (booleans)
            $table->boolean('postura_ideal')->default(false);
            $table->boolean('postura_cifotica')->default(false);
            $table->boolean('postura_espalda_arqueada')->default(false);
            $table->boolean('postura_militar')->default(false);
            $table->boolean('postura_aplanada')->default(false);

            // Biotipo (strings, nullable)
            $table->string('biotipo_ectomorfo')->nullable();
    $table->string('biotipo_mesomorfo')->nullable();
    $table->string('biotipo_endomorfo')->nullable();

            // Vista frontal
            $table->boolean('vista_frontal_inclinacion_lateral_cabeza')->default(false);
            $table->string('vista_frontal_inclinacion_lateral_cabeza_especificar')->nullable();
            $table->boolean('vista_frontal_cabeza_rotada')->default(false);
            $table->string('vista_frontal_cabeza_rotada_especificar')->nullable();
            $table->boolean('vista_frontal_asimetria_maxilar')->default(false);
            $table->string('vista_frontal_asimetria_maxilar_especificar')->nullable();
            $table->boolean('vista_frontal_claviculas_asimetricas')->default(false);
            $table->string('vista_frontal_claviculas_asimetricas_especificar')->nullable();
            $table->boolean('vista_frontal_hombro_caido')->default(false);
            $table->string('vista_frontal_hombro_caido_especificar')->nullable();
            $table->boolean('vista_frontal_hombro_elevado')->default(false);
            $table->string('vista_frontal_hombro_elevado_especificar')->nullable();
            $table->boolean('vista_frontal_cubito_valgo')->default(false);
            $table->string('vista_frontal_cubito_valgo_especificar')->nullable();
            $table->boolean('vista_frontal_cubito_varo')->default(false);
            $table->string('vista_frontal_cubito_varo_especificar')->nullable();
            $table->boolean('vista_frontal_rotacion_interna_cadera')->default(false);
            $table->string('vista_frontal_rotacion_interna_cadera_especificar')->nullable();
            $table->boolean('vista_frontal_rotacion_externa_cadera')->default(false);
            $table->string('vista_frontal_rotacion_externa_cadera_especificar')->nullable();
            $table->boolean('vista_frontal_genu_varum')->default(false);
            $table->string('vista_frontal_genu_varum_especificar')->nullable();
            $table->boolean('vista_frontal_genu_valgum')->default(false);
            $table->string('vista_frontal_genu_valgum_especificar')->nullable();
            $table->boolean('vista_frontal_torsion_tibial_interna')->default(false);
            $table->string('vista_frontal_torsion_tibial_interna_especificar')->nullable();
            $table->boolean('vista_frontal_torsion_tibial_externa')->default(false);
            $table->string('vista_frontal_torsion_tibial_externa_especificar')->nullable();
            $table->boolean('vista_frontal_hallux_valgus')->default(false);
            $table->string('vista_frontal_hallux_valgus_especificar')->nullable();
            $table->boolean('vista_frontal_dedos_en_garra')->default(false);
            $table->string('vista_frontal_dedos_en_garra_especificar')->nullable();
            $table->boolean('vista_frontal_dedos_en_martillo')->default(false);
            $table->string('vista_frontal_dedos_en_martillo_especificar')->nullable();

            // Vista lateral
            $table->boolean('vista_lateral_desplazamiento_anterior_cuerpo')->default(false);
            $table->string('vista_lateral_desplazamiento_anterior_cuerpo_especificar')->nullable();
            $table->boolean('vista_lateral_desplazamiento_posterior_cuerpo')->default(false);
            $table->string('vista_lateral_desplazamiento_posterior_cuerpo_especificar')->nullable();
            $table->boolean('vista_lateral_cabeza_adelantada')->default(false);
            $table->string('vista_lateral_cabeza_adelantada_especificar')->nullable();
            $table->boolean('vista_lateral_cifosis')->default(false);
            $table->string('vista_lateral_cifosis_especificar')->nullable();
            $table->boolean('vista_lateral_pectus_excavatum')->default(false);
            $table->string('vista_lateral_pectus_excavatum_especificar')->nullable();
            $table->boolean('vista_lateral_pecho_en_tonel')->default(false);
            $table->string('vista_lateral_pecho_en_tonel_especificar')->nullable();
            $table->boolean('vista_lateral_pectus_carinatum')->default(false);
            $table->string('vista_lateral_pectus_carinatum_especificar')->nullable();
            $table->boolean('vista_lateral_lordosis')->default(false);
            $table->string('vista_lateral_lordosis_especificar')->nullable();
            $table->boolean('vista_lateral_espalda_cifotica')->default(false);
            $table->string('vista_lateral_espalda_cifotica_especificar')->nullable();
            $table->boolean('vista_lateral_espalda_plana')->default(false);
            $table->string('vista_lateral_espalda_plana_especificar')->nullable();
            $table->boolean('vista_lateral_inclinacion_anterior_pelvis_cadera')->default(false);
            $table->string('vista_lateral_inclinacion_anterior_pelvis_cadera_especificar')->nullable();
            $table->boolean('vista_lateral_inclinacion_posterior_pelvis_cadera')->default(false);
            $table->string('vista_lateral_inclinacion_posterior_pelvis_cadera_especificar')->nullable();
            $table->boolean('vista_lateral_genu_recurvatum')->default(false);
            $table->string('vista_lateral_genu_recurvatum_especificar')->nullable();
            $table->boolean('vista_lateral_rodillas_flexionadas')->default(false);
            $table->string('vista_lateral_rodillas_flexionadas_especificar')->nullable();

            // Vista posterior
            $table->boolean('vista_posterior_cabeza_inclinada')->default(false);
            $table->string('vista_posterior_cabeza_inclinada_especificar')->nullable();
            $table->boolean('vista_posterior_cabeza_rotada')->default(false);
            $table->string('vista_posterior_cabeza_rotada_especificar')->nullable();
            $table->boolean('vista_posterior_hombro_caido')->default(false);
            $table->string('vista_posterior_hombro_caido_especificar')->nullable();
            $table->boolean('vista_posterior_hombro_elevado')->default(false);
            $table->string('vista_posterior_hombro_elevado_especificar')->nullable();
            $table->boolean('vista_posterior_espalda_plana')->default(false);
            $table->string('vista_posterior_espalda_plana_especificar')->nullable();
            $table->boolean('vista_posterior_abduccion_escapulas')->default(false);
            $table->string('vista_posterior_abduccion_escapulas_especificar')->nullable();
            $table->boolean('vista_posterior_aduccion_escapulas')->default(false);
            $table->string('vista_posterior_aduccion_escapulas_especificar')->nullable();
            $table->boolean('vista_posterior_escapulas_aladas')->default(false);
            $table->string('vista_posterior_escapulas_aladas_especificar')->nullable();
            $table->boolean('vista_posterior_curvatura_lateral_columna')->default(false);
            $table->string('vista_posterior_curvatura_lateral_columna_especificar')->nullable();
            $table->boolean('vista_posterior_rotacion_interna_cadera_tronco')->default(false);
            $table->string('vista_posterior_rotacion_interna_cadera_tronco_especificar')->nullable();
            $table->boolean('vista_posterior_rotacion_externa_cadera')->default(false);
            $table->string('vista_posterior_rotacion_externa_cadera_especificar')->nullable();
            $table->boolean('vista_posterior_inclinacion_lateral_pelvis')->default(false);
            $table->string('vista_posterior_inclinacion_lateral_pelvis_especificar')->nullable();
            $table->boolean('vista_posterior_rotacion_pelvica')->default(false);
            $table->string('vista_posterior_rotacion_pelvica_especificar')->nullable();
            $table->boolean('vista_posterior_cadera_abducida')->default(false);
            $table->string('vista_posterior_cadera_abducida_especificar')->nullable();
            $table->boolean('vista_posterior_pie_pronado')->default(false);
            $table->string('vista_posterior_pie_pronado_especificar')->nullable();
            $table->boolean('vista_posterior_pie_supinado')->default(false);
            $table->string('vista_posterior_pie_supinado_especificar')->nullable();
            $table->boolean('vista_posterior_pie_plano')->default(false);
            $table->string('vista_posterior_pie_plano_especificar')->nullable();
            $table->boolean('vista_posterior_pie_cavo')->default(false);
            $table->string('vista_posterior_pie_cavo_especificar')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('postura_evaluations');
    }
}
