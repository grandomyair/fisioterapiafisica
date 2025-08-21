<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Evaluación Postural</title>
    @vite('resources/css/postura.css')
</head>
<body>
    <form id="posturaForm">
        @csrf
        <input type="hidden" name="expediente" value="{{ $postura->expediente ?? '' }}">
        
        <div class="container">
            <div class="clinic-header">
                <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjEyMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KICA8IS0tIFBlcnNvbmEgZW4gbW92aW1pZW50byAtLT4KICA8Y2lyY2xlIGN4PSI0NSIgY3k9IjMwIiByPSI4IiBmaWxsPSIjMDA2Njk5IiBzdHJva2U9IiMwMDY2OTkiIHN0cm9rZS13aWR0aD0iMiIvPgogIDxwYXRoIGQ9Ik0zNSA0NUw0NSAzOEw1NSA0NUw0NSA1NUwzNSA0NSIgZmlsbD0iIzAwNjY5OSIvPgogIDxwYXRoIGQ9Ik0yNSA0NUMzMCA0MCA0MCA0NSA0NSA0MEM1MCA0NSA2MCA0MCA2NSA0NSIgc3Ryb2tlPSIjMDA5OTAwIiBzdHJva2Utd2lkdGg9IjMiIGZpbGw9Im5vbmUiLz4KICA8IS0tIFB1bnRvcyBkZSBtb3ZpbWllbnRvIC0tPgogIDxjaXJjbGUgY3g9IjIwIiBjeT0iNDAiIHI9IjIiIGZpbGw9IiMwMDk5MDAiLz4KICA8Y2lyY2xlIGN4PSIxNSIgY3k9IjQ1IiByPSIyIiBmaWxsPSIjMDA5OTAwIi8+CiAgPGNpcmNsZSBjeD0iMTAiIGN5PSI1MCIgcj0iMiIgZmlsbD0iIzAwOTkwMCIvPgogIDx0ZXh0IHg9IjkwIiB5PSIzNSIgZm9udC1mYW1pbHk9IkFyaWFsLCBzYW5zLXNlcmlmIiBmb250LXNpemU9IjI4IiBmb250LXdlaWdodD0iYm9sZCIgZmlsbD0iIzAwNjY5OSI+Q2zDrW5pY2E8L3RleHQ+CiAgPHRleHQgeD0iOTAiIHk9IjU4IiBmb250LWZhbWlseT0iQXJpYWwsIHNhbnMtc2VyaWYiIGZvbnQtc2l6ZT0iMjQiIGZvbnQtd2VpZ2h0PSJib2xkIiBmaWxsPSIjMDA5OTAwIj51bml2ZXJzaXRhcmlhPC90ZXh0PgogIDx0ZXh0IHg9IjkwIiB5PSI3OCIgZm9udC1mYW1pbHk9IkFyaWFsLCBzYW5zLXNlcmlmIiBmb250LXNpemU9IjE2IiBmaWxsPSIjMDA2Njk5Ij5kZSBSZWhhYmlsaXRhY2nDs24gRsOtc2ljYTwvdGV4dD4KICA8dGV4dCB4PSI5MCIgeT0iMTAwIiBmb250LWZhbWlseT0iQXJpYWwsIHNhbnMtc2VyaWYiIGZvbnQtc2l6ZT0iMTIiIGZpbGw9IiM2NjY2NjYiPkNpZW5jaWEsIGN1aWRhZG8geSBtb3ZpbWllbnRvIHBhcmEgdW5hIHZpZGEgcGxlbmE8L3RleHQ+Cjwvc3ZnPg==" alt="Clínica Universitaria de Rehabilitación Física" class="clinic-logo">
            </div>
            
            <h2 class="form-title">EVALUACIÓN POSTURAL</h2>
            
            <div class="header-row">
                <table class="section section-small">
                    <thead>
                        <tr>
                            <th colspan="3">POSTURA</th>
                        </tr>
                        <tr>
                            <th>Tipo</th>
                            <th colspan="2">Especifique</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="label">Ideal</td>
                            <td><input type="text" name="postura_ideal" class="editable" value="{{ $postura->datos_postura['postura_ideal'] ?? 'FALSO' }}"></td>
                            <td><input type="text" name="postura_ideal_esp" class="editable" value="{{ $postura->datos_postura['postura_ideal_esp'] ?? '' }}" placeholder=""></td>
                        </tr>
                        <tr>
                            <td class="label">Cifotordótica</td>
                            <td><input type="text" name="postura_cifotordotica" class="editable" value="{{ $postura->datos_postura['postura_cifotordotica'] ?? 'FALSO' }}"></td>
                            <td><input type="text" name="postura_cifotordotica_esp" class="editable" value="{{ $postura->datos_postura['postura_cifotordotica_esp'] ?? '' }}" placeholder=""></td>
                        </tr>
                        <tr>
                            <td class="label">Espalda arqueada</td>
                            <td><input type="text" name="postura_espalda_arqueada" class="editable" value="{{ $postura->datos_postura['postura_espalda_arqueada'] ?? 'FALSO' }}"></td>
                            <td><input type="text" name="postura_espalda_arqueada_esp" class="editable" value="{{ $postura->datos_postura['postura_espalda_arqueada_esp'] ?? '' }}" placeholder=""></td>
                        </tr>
                        <tr>
                            <td class="label">Militar</td>
                            <td><input type="text" name="postura_militar" class="editable" value="{{ $postura->datos_postura['postura_militar'] ?? 'FALSO' }}"></td>
                            <td><input type="text" name="postura_militar_esp" class="editable" value="{{ $postura->datos_postura['postura_militar_esp'] ?? '' }}" placeholder=""></td>
                        </tr>
                        <tr>
                            <td class="label">Aplanada</td>
                            <td><input type="text" name="postura_aplanada" class="editable" value="{{ $postura->datos_postura['postura_aplanada'] ?? 'FALSO' }}"></td>
                            <td><input type="text" name="postura_aplanada_esp" class="editable" value="{{ $postura->datos_postura['postura_aplanada_esp'] ?? '' }}" placeholder=""></td>
                        </tr>
                    </tbody>
                </table>

                <table class="section section-small">
                    <thead>
                        <tr>
                            <th colspan="3">BIOTIPO</th>
                        </tr>
                        <tr>
                            <th>Tipo</th>
                            <th colspan="2">Especifique</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="label">Ectomorfo</td>
                            <td><input type="text" name="biotipo_ectomorfo" class="editable" value="{{ $postura->datos_postura['biotipo_ectomorfo'] ?? 'Falso' }}"></td>
                            <td><input type="text" name="biotipo_ectomorfo_esp" class="editable" value="{{ $postura->datos_postura['biotipo_ectomorfo_esp'] ?? '' }}" placeholder=""></td>
                        </tr>
                        <tr>
                            <td class="label">Mesomorfo</td>
                            <td><input type="text" name="biotipo_mesomorfo" class="editable" value="{{ $postura->datos_postura['biotipo_mesomorfo'] ?? 'Falso' }}"></td>
                            <td><input type="text" name="biotipo_mesomorfo_esp" class="editable" value="{{ $postura->datos_postura['biotipo_mesomorfo_esp'] ?? '' }}" placeholder=""></td>
                        </tr>
                        <tr>
                            <td class="label">Endomorfo</td>
                            <td><input type="text" name="biotipo_endomorfo" class="editable" value="{{ $postura->datos_postura['biotipo_endomorfo'] ?? 'Falso' }}"></td>
                            <td><input type="text" name="biotipo_endomorfo_esp" class="editable" value="{{ $postura->datos_postura['biotipo_endomorfo_esp'] ?? '' }}" placeholder=""></td>
                        </tr>
                        <tr>
                            <td colspan="3" style="background-color: #e6e6e6; height: 20px;"></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <table class="section section-full">
                <thead>
                    <tr>
                        <th colspan="3">EVALUACIÓN DE LA POSTURA</th>
                    </tr>
                    <tr>
                        <th style="width: 40%;">VISTA FRONTAL</th>
                        <th class="normal" style="width: 15%;">Normal</th>
                        <th style="width: 45%;">Especifique</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="label">Inclinación lateral de la cabeza</td>
                        <td><input type="text" name="frontal_inclinacion_cabeza" class="editable" value="{{ $postura->datos_postura['frontal_inclinacion_cabeza'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="frontal_inclinacion_cabeza_esp" class="editable" value="{{ $postura->datos_postura['frontal_inclinacion_cabeza_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Cabeza rotada</td>
                        <td><input type="text" name="frontal_cabeza_rotada" class="editable" value="{{ $postura->datos_postura['frontal_cabeza_rotada'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="frontal_cabeza_rotada_esp" class="editable" value="{{ $postura->datos_postura['frontal_cabeza_rotada_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Asimetría maxilar</td>
                        <td><input type="text" name="frontal_asimetria_maxilar" class="editable" value="{{ $postura->datos_postura['frontal_asimetria_maxilar'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="frontal_asimetria_maxilar_esp" class="editable" value="{{ $postura->datos_postura['frontal_asimetria_maxilar_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Clavículas asimétricas</td>
                        <td><input type="text" name="frontal_claviculas_asimetricas" class="editable" value="{{ $postura->datos_postura['frontal_claviculas_asimetricas'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="frontal_claviculas_asimetricas_esp" class="editable" value="{{ $postura->datos_postura['frontal_claviculas_asimetricas_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Hombro caído</td>
                        <td><input type="text" name="frontal_hombro_caido" class="editable" value="{{ $postura->datos_postura['frontal_hombro_caido'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="frontal_hombro_caido_esp" class="editable" value="{{ $postura->datos_postura['frontal_hombro_caido_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Hombro elevado</td>
                        <td><input type="text" name="frontal_hombro_elevado" class="editable" value="{{ $postura->datos_postura['frontal_hombro_elevado'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="frontal_hombro_elevado_esp" class="editable" value="{{ $postura->datos_postura['frontal_hombro_elevado_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Cubito valgo</td>
                        <td><input type="text" name="frontal_cubito_valgo" class="editable" value="{{ $postura->datos_postura['frontal_cubito_valgo'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="frontal_cubito_valgo_esp" class="editable" value="{{ $postura->datos_postura['frontal_cubito_valgo_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Cubito varo</td>
                        <td><input type="text" name="frontal_cubito_varo" class="editable" value="{{ $postura->datos_postura['frontal_cubito_varo'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="frontal_cubito_varo_esp" class="editable" value="{{ $postura->datos_postura['frontal_cubito_varo_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Rotación interna de cadera</td>
                        <td><input type="text" name="frontal_rotacion_interna_cadera" class="editable" value="{{ $postura->datos_postura['frontal_rotacion_interna_cadera'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="frontal_rotacion_interna_cadera_esp" class="editable" value="{{ $postura->datos_postura['frontal_rotacion_interna_cadera_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Rotación externa de cadera</td>
                        <td><input type="text" name="frontal_rotacion_externa_cadera" class="editable" value="{{ $postura->datos_postura['frontal_rotacion_externa_cadera'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="frontal_rotacion_externa_cadera_esp" class="editable" value="{{ $postura->datos_postura['frontal_rotacion_externa_cadera_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Genu varum</td>
                        <td><input type="text" name="frontal_genu_varum" class="editable" value="{{ $postura->datos_postura['frontal_genu_varum'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="frontal_genu_varum_esp" class="editable" value="{{ $postura->datos_postura['frontal_genu_varum_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Genu valgum</td>
                        <td><input type="text" name="frontal_genu_valgum" class="editable" value="{{ $postura->datos_postura['frontal_genu_valgum'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="frontal_genu_valgum_esp" class="editable" value="{{ $postura->datos_postura['frontal_genu_valgum_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Torsión Tibial Interna</td>
                        <td><input type="text" name="frontal_torsion_tibial_interna" class="editable" value="{{ $postura->datos_postura['frontal_torsion_tibial_interna'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="frontal_torsion_tibial_interna_esp" class="editable" value="{{ $postura->datos_postura['frontal_torsion_tibial_interna_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Torsión Tibial Externa</td>
                        <td><input type="text" name="frontal_torsion_tibial_externa" class="editable" value="{{ $postura->datos_postura['frontal_torsion_tibial_externa'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="frontal_torsion_tibial_externa_esp" class="editable" value="{{ $postura->datos_postura['frontal_torsion_tibial_externa_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Hallux valgus</td>
                        <td><input type="text" name="frontal_hallux_valgus" class="editable" value="{{ $postura->datos_postura['frontal_hallux_valgus'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="frontal_hallux_valgus_esp" class="editable" value="{{ $postura->datos_postura['frontal_hallux_valgus_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Dedos en garra</td>
                        <td><input type="text" name="frontal_dedos_garra" class="editable" value="{{ $postura->datos_postura['frontal_dedos_garra'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="frontal_dedos_garra_esp" class="editable" value="{{ $postura->datos_postura['frontal_dedos_garra_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Dedos en martillo</td>
                        <td><input type="text" name="frontal_dedos_martillo" class="editable" value="{{ $postura->datos_postura['frontal_dedos_martillo'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="frontal_dedos_martillo_esp" class="editable" value="{{ $postura->datos_postura['frontal_dedos_martillo_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                </tbody>
            </table>

            <table class="section section-full">
                <thead>
                    <tr>
                        <th style="width: 40%;">VISTA LATERAL</th>
                        <th class="normal" style="width: 15%;">Normal</th>
                        <th style="width: 45%;">Especifique</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="label">Desplazamiento anterior del cuerpo</td>
                        <td><input type="text" name="lateral_desplazamiento_anterior" class="editable" value="{{ $postura->datos_postura['lateral_desplazamiento_anterior'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="lateral_desplazamiento_anterior_esp" class="editable" value="{{ $postura->datos_postura['lateral_desplazamiento_anterior_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Desplazamiento posterior del cuerpo</td>
                        <td><input type="text" name="lateral_desplazamiento_posterior" class="editable" value="{{ $postura->datos_postura['lateral_desplazamiento_posterior'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="lateral_desplazamiento_posterior_esp" class="editable" value="{{ $postura->datos_postura['lateral_desplazamiento_posterior_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Cabeza adelantada</td>
                        <td><input type="text" name="lateral_cabeza_adelantada" class="editable" value="{{ $postura->datos_postura['lateral_cabeza_adelantada'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="lateral_cabeza_adelantada_esp" class="editable" value="{{ $postura->datos_postura['lateral_cabeza_adelantada_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Vértebras torácicas: Cifosis</td>
                        <td><input type="text" name="lateral_cifosis" class="editable" value="{{ $postura->datos_postura['lateral_cifosis'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="lateral_cifosis_esp" class="editable" value="{{ $postura->datos_postura['lateral_cifosis_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Vértebras torácicas: Pectus excavatum</td>
                        <td><input type="text" name="lateral_pectus_excavatum" class="editable" value="{{ $postura->datos_postura['lateral_pectus_excavatum'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="lateral_pectus_excavatum_esp" class="editable" value="{{ $postura->datos_postura['lateral_pectus_excavatum_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Pecho en tonel</td>
                        <td><input type="text" name="lateral_pecho_tonel" class="editable" value="{{ $postura->datos_postura['lateral_pecho_tonel'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="lateral_pecho_tonel_esp" class="editable" value="{{ $postura->datos_postura['lateral_pecho_tonel_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Pectus carinatum</td>
                        <td><input type="text" name="lateral_pectus_carinatum" class="editable" value="{{ $postura->datos_postura['lateral_pectus_carinatum'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="lateral_pectus_carinatum_esp" class="editable" value="{{ $postura->datos_postura['lateral_pectus_carinatum_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Columna: Lordosis</td>
                        <td><input type="text" name="lateral_lordosis" class="editable" value="{{ $postura->datos_postura['lateral_lordosis'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="lateral_lordosis_esp" class="editable" value="{{ $postura->datos_postura['lateral_lordosis_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Espalda Cifótica (columna)</td>
                        <td><input type="text" name="lateral_espalda_cifotica" class="editable" value="{{ $postura->datos_postura['lateral_espalda_cifotica'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="lateral_espalda_cifotica_esp" class="editable" value="{{ $postura->datos_postura['lateral_espalda_cifotica_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Espalda plana (columna)</td>
                        <td><input type="text" name="lateral_espalda_plana" class="editable" value="{{ $postura->datos_postura['lateral_espalda_plana'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="lateral_espalda_plana_esp" class="editable" value="{{ $postura->datos_postura['lateral_espalda_plana_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Inclinación ant. de pelvis y cadera</td>
                        <td><input type="text" name="lateral_inclinacion_anterior_pelvis" class="editable" value="{{ $postura->datos_postura['lateral_inclinacion_anterior_pelvis'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="lateral_inclinacion_anterior_pelvis_esp" class="editable" value="{{ $postura->datos_postura['lateral_inclinacion_anterior_pelvis_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Inclinación post. de pelvis y cadera</td>
                        <td><input type="text" name="lateral_inclinacion_posterior_pelvis" class="editable" value="{{ $postura->datos_postura['lateral_inclinacion_posterior_pelvis'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="lateral_inclinacion_posterior_pelvis_esp" class="editable" value="{{ $postura->datos_postura['lateral_inclinacion_posterior_pelvis_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Genu recurvatum</td>
                        <td><input type="text" name="lateral_genu_recurvatum" class="editable" value="{{ $postura->datos_postura['lateral_genu_recurvatum'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="lateral_genu_recurvatum_esp" class="editable" value="{{ $postura->datos_postura['lateral_genu_recurvatum_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Rodillas flexionadas</td>
                        <td><input type="text" name="lateral_rodillas_flexionadas" class="editable" value="{{ $postura->datos_postura['lateral_rodillas_flexionadas'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="lateral_rodillas_flexionadas_esp" class="editable" value="{{ $postura->datos_postura['lateral_rodillas_flexionadas_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                </tbody>
            </table>

            <table class="section section-full">
                <thead>
                    <tr>
                        <th style="width: 40%;">VISTA POSTERIOR</th>
                        <th class="normal" style="width: 15%;">Normal</th>
                        <th style="width: 45%;">Especifique</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="label">Cabeza inclinada</td>
                        <td><input type="text" name="posterior_cabeza_inclinada" class="editable" value="{{ $postura->datos_postura['posterior_cabeza_inclinada'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="posterior_cabeza_inclinada_esp" class="editable" value="{{ $postura->datos_postura['posterior_cabeza_inclinada_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Cabeza rotada</td>
                        <td><input type="text" name="posterior_cabeza_rotada" class="editable" value="{{ $postura->datos_postura['posterior_cabeza_rotada'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="posterior_cabeza_rotada_esp" class="editable" value="{{ $postura->datos_postura['posterior_cabeza_rotada_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Hombro caído</td>
                        <td><input type="text" name="posterior_hombro_caido" class="editable" value="{{ $postura->datos_postura['posterior_hombro_caido'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="posterior_hombro_caido_esp" class="editable" value="{{ $postura->datos_postura['posterior_hombro_caido_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Hombro elevado</td>
                        <td><input type="text" name="posterior_hombro_elevado" class="editable" value="{{ $postura->datos_postura['posterior_hombro_elevado'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="posterior_hombro_elevado_esp" class="editable" value="{{ $postura->datos_postura['posterior_hombro_elevado_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Espalda plana</td>
                        <td><input type="text" name="posterior_espalda_plana" class="editable" value="{{ $postura->datos_postura['posterior_espalda_plana'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="posterior_espalda_plana_esp" class="editable" value="{{ $postura->datos_postura['posterior_espalda_plana_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Abducción de escapulas</td>
                        <td><input type="text" name="posterior_abduccion_escapulas" class="editable" value="{{ $postura->datos_postura['posterior_abduccion_escapulas'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="posterior_abduccion_escapulas_esp" class="editable" value="{{ $postura->datos_postura['posterior_abduccion_escapulas_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Aducción de escapulas</td>
                        <td><input type="text" name="posterior_aduccion_escapulas" class="editable" value="{{ $postura->datos_postura['posterior_aduccion_escapulas'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="posterior_aduccion_escapulas_esp" class="editable" value="{{ $postura->datos_postura['posterior_aduccion_escapulas_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Escapulas aladas</td>
                        <td><input type="text" name="posterior_escapulas_aladas" class="editable" value="{{ $postura->datos_postura['posterior_escapulas_aladas'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="posterior_escapulas_aladas_esp" class="editable" value="{{ $postura->datos_postura['posterior_escapulas_aladas_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Curvatura lateral de columna</td>
                        <td><input type="text" name="posterior_curvatura_lateral_columna" class="editable" value="{{ $postura->datos_postura['posterior_curvatura_lateral_columna'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="posterior_curvatura_lateral_columna_esp" class="editable" value="{{ $postura->datos_postura['posterior_curvatura_lateral_columna_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Rotación interna de cadera (tronco)</td>
                        <td><input type="text" name="posterior_rotacion_interna_cadera" class="editable" value="{{ $postura->datos_postura['posterior_rotacion_interna_cadera'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="posterior_rotacion_interna_cadera_esp" class="editable" value="{{ $postura->datos_postura['posterior_rotacion_interna_cadera_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Rotación externa de cadera</td>
                        <td><input type="text" name="posterior_rotacion_externa_cadera" class="editable" value="{{ $postura->datos_postura['posterior_rotacion_externa_cadera'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="posterior_rotacion_externa_cadera_esp" class="editable" value="{{ $postura->datos_postura['posterior_rotacion_externa_cadera_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Inclinación lateral de la pelvis</td>
                        <td><input type="text" name="posterior_inclinacion_lateral_pelvis" class="editable" value="{{ $postura->datos_postura['posterior_inclinacion_lateral_pelvis'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="posterior_inclinacion_lateral_pelvis_esp" class="editable" value="{{ $postura->datos_postura['posterior_inclinacion_lateral_pelvis_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Rotación pélvica</td>
                        <td><input type="text" name="posterior_rotacion_pelvica" class="editable" value="{{ $postura->datos_postura['posterior_rotacion_pelvica'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="posterior_rotacion_pelvica_esp" class="editable" value="{{ $postura->datos_postura['posterior_rotacion_pelvica_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Cadera abducida</td>
                        <td><input type="text" name="posterior_cadera_abducida" class="editable" value="{{ $postura->datos_postura['posterior_cadera_abducida'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="posterior_cadera_abducida_esp" class="editable" value="{{ $postura->datos_postura['posterior_cadera_abducida_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Pie pronado</td>
                        <td><input type="text" name="posterior_pie_pronado" class="editable" value="{{ $postura->datos_postura['posterior_pie_pronado'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="posterior_pie_pronado_esp" class="editable" value="{{ $postura->datos_postura['posterior_pie_pronado_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Pie supinado</td>
                        <td><input type="text" name="posterior_pie_supinado" class="editable" value="{{ $postura->datos_postura['posterior_pie_supinado'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="posterior_pie_supinado_esp" class="editable" value="{{ $postura->datos_postura['posterior_pie_supinado_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Pie plano</td>
                        <td><input type="text" name="posterior_pie_plano" class="editable" value="{{ $postura->datos_postura['posterior_pie_plano'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="posterior_pie_plano_esp" class="editable" value="{{ $postura->datos_postura['posterior_pie_plano_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                    <tr>
                        <td class="label">Pie cavo</td>
                        <td><input type="text" name="posterior_pie_cavo" class="editable" value="{{ $postura->datos_postura['posterior_pie_cavo'] ?? 'FALSO' }}"></td>
                        <td><input type="text" name="posterior_pie_cavo_esp" class="editable" value="{{ $postura->datos_postura['posterior_pie_cavo_esp'] ?? '' }}" placeholder=""></td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div id="mensaje" style="display: none; margin: 10px 0; padding: 10px; border-radius: 4px;"></div>
        
        <div style="margin: 20px 0; text-align: center;">
            <button type="button" id="btnGuardarPostura" class="btn btn-primary">Guardar Evaluación Postural</button>
        </div>
    </form>

    <script>
        document.getElementById('btnGuardarPostura').addEventListener('click', function() {
            guardarPostura();
        });

        function guardarPostura() {
            const formData = new FormData(document.getElementById('posturaForm'));
            
            formData.append('documento_html', document.documentElement.outerHTML);

            fetch('{{ route("postura.guardar") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                mostrarMensaje(data.message, data.success ? 'success' : 'error');
                
                if (data.success && data.expediente) {
                    document.querySelector('input[name="expediente"]').value = data.expediente;
                    console.log('Archivo guardado:', data.archivo);
                }
            })
            .catch(error => {
                mostrarMensaje('Error al guardar la evaluación postural', 'error');
                console.error('Error:', error);
            });
        }

        function mostrarMensaje(mensaje, tipo) {
            const div = document.getElementById('mensaje');
            div.textContent = mensaje;
            div.className = tipo === 'success' ? 'alert alert-success' : 'alert alert-danger';
            div.style.display = 'block';
            
            setTimeout(() => {
                div.style.display = 'none';
            }, 5000);
        }

        const style = document.createElement('style');
        style.textContent = `
            .alert {
                padding: 10px;
                border-radius: 4px;
                margin: 10px 0;
            }
            .alert-success {
                background-color: #d4edda;
                color: #155724;
                border: 1px solid #c3e6cb;
            }
            .alert-danger {
                background-color: #f8d7da;
                color: #721c24;
                border: 1px solid #f5c6cb;
            }
            .btn {
                display: inline-block;
                padding: 10px 20px;
                margin: 5px;
                text-decoration: none;
                border: none;
                border-radius: 4px;
                cursor: pointer;
                font-size: 14px;
            }
            .btn-primary {
                background-color: #007bff;
                color: white;
            }
            .btn-primary:hover {
                background-color: #0056b3;
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>