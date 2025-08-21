<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Evaluación Física</title>
    @vite('resources/css/evaluacion.css')
</head>
<body>
    <form id="evaluacionFisicaForm">
        @csrf
        <input type="hidden" name="expediente" value="{{ $evaluacion->expediente ?? '' }}">
        
        <div class="container">
            <div class="header">
                <div class="logo">
                    Clínica<br>Universitaria
                </div>
                <div class="header-text">
                    <div class="clinic-name">Clínica Universitaria de Rehabilitación Física</div>
                    <div class="subtitle">Ciencia, cuidado y movimiento para una vida plena</div>
                </div>
            </div>

            <div class="gait-analysis">
                <div class="section-title">ANÁLISIS CUALITATIVO DE LA MARCHA</div>
                
                <div class="phase-container">
                    <div class="phase-header">FASE DE APOYO</div>
                    <table class="evaluation-table">
                        <thead>
                            <tr>
                                <th>Estadio</th>
                                <th>Sí</th>
                                <th>No</th>
                                <th>Especifique</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1. Contacto inicial</td>
                                <td><input type="checkbox" name="contacto_inicial_si" {{ isset($evaluacion) && isset($evaluacion->datos_evaluacion['contacto_inicial_si']) ? 'checked' : '' }}></td>
                                <td><input type="checkbox" name="contacto_inicial_no" {{ isset($evaluacion) && isset($evaluacion->datos_evaluacion['contacto_inicial_no']) ? 'checked' : '' }}></td>
                                <td><input type="text" name="contacto_inicial_esp" value="{{ $evaluacion->datos_evaluacion['contacto_inicial_esp'] ?? '' }}"></td>
                            </tr>
                            <tr>
                                <td>2. Respuesta a la carga</td>
                                <td><input type="checkbox" name="respuesta_carga_si" {{ isset($evaluacion) && isset($evaluacion->datos_evaluacion['respuesta_carga_si']) ? 'checked' : '' }}></td>
                                <td><input type="checkbox" name="respuesta_carga_no" {{ isset($evaluacion) && isset($evaluacion->datos_evaluacion['respuesta_carga_no']) ? 'checked' : '' }}></td>
                                <td><input type="text" name="respuesta_carga_esp" value="{{ $evaluacion->datos_evaluacion['respuesta_carga_esp'] ?? '' }}"></td>
                            </tr>
                            <tr>
                                <td>3. Apoyo medio (fase inicial)</td>
                                <td><input type="checkbox" name="apoyo_medio_inicial_si" {{ isset($evaluacion) && isset($evaluacion->datos_evaluacion['apoyo_medio_inicial_si']) ? 'checked' : '' }}></td>
                                <td><input type="checkbox" name="apoyo_medio_inicial_no" {{ isset($evaluacion) && isset($evaluacion->datos_evaluacion['apoyo_medio_inicial_no']) ? 'checked' : '' }}></td>
                                <td><input type="text" name="apoyo_medio_inicial_esp" value="{{ $evaluacion->datos_evaluacion['apoyo_medio_inicial_esp'] ?? '' }}"></td>
                            </tr>
                            <tr>
                                <td>4. Apoyo medio</td>
                                <td><input type="checkbox" name="apoyo_medio_si" {{ isset($evaluacion) && isset($evaluacion->datos_evaluacion['apoyo_medio_si']) ? 'checked' : '' }}></td>
                                <td><input type="checkbox" name="apoyo_medio_no" {{ isset($evaluacion) && isset($evaluacion->datos_evaluacion['apoyo_medio_no']) ? 'checked' : '' }}></td>
                                <td><input type="text" name="apoyo_medio_esp" value="{{ $evaluacion->datos_evaluacion['apoyo_medio_esp'] ?? '' }}"></td>
                            </tr>
                            <tr>
                                <td>5. Apoyo medio (fase final)</td>
                                <td><input type="checkbox" name="apoyo_medio_final_si" {{ isset($evaluacion) && isset($evaluacion->datos_evaluacion['apoyo_medio_final_si']) ? 'checked' : '' }}></td>
                                <td><input type="checkbox" name="apoyo_medio_final_no" {{ isset($evaluacion) && isset($evaluacion->datos_evaluacion['apoyo_medio_final_no']) ? 'checked' : '' }}></td>
                                <td><input type="text" name="apoyo_medio_final_esp" value="{{ $evaluacion->datos_evaluacion['apoyo_medio_final_esp'] ?? '' }}"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="phase-container">
                    <div class="phase-header">FASE DE BALANCE</div>
                    <table class="evaluation-table">
                        <thead>
                            <tr>
                                <th>Estadio</th>
                                <th>Sí</th>
                                <th>No</th>
                                <th>Especifique</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>6. Apoyo final</td>
                                <td><input type="checkbox" name="apoyo_final_si" {{ isset($evaluacion) && isset($evaluacion->datos_evaluacion['apoyo_final_si']) ? 'checked' : '' }}></td>
                                <td><input type="checkbox" name="apoyo_final_no" {{ isset($evaluacion) && isset($evaluacion->datos_evaluacion['apoyo_final_no']) ? 'checked' : '' }}></td>
                                <td><input type="text" name="apoyo_final_esp" value="{{ $evaluacion->datos_evaluacion['apoyo_final_esp'] ?? '' }}"></td>
                            </tr>
                            <tr>
                                <td>7. Pre-balanceo</td>
                                <td><input type="checkbox" name="pre_balanceo_si" {{ isset($evaluacion) && isset($evaluacion->datos_evaluacion['pre_balanceo_si']) ? 'checked' : '' }}></td>
                                <td><input type="checkbox" name="pre_balanceo_no" {{ isset($evaluacion) && isset($evaluacion->datos_evaluacion['pre_balanceo_no']) ? 'checked' : '' }}></td>
                                <td><input type="text" name="pre_balanceo_esp" value="{{ $evaluacion->datos_evaluacion['pre_balanceo_esp'] ?? '' }}"></td>
                            </tr>
                            <tr>
                                <td>8. Balanceo inicial</td>
                                <td><input type="checkbox" name="balanceo_inicial_si" {{ isset($evaluacion) && isset($evaluacion->datos_evaluacion['balanceo_inicial_si']) ? 'checked' : '' }}></td>
                                <td><input type="checkbox" name="balanceo_inicial_no" {{ isset($evaluacion) && isset($evaluacion->datos_evaluacion['balanceo_inicial_no']) ? 'checked' : '' }}></td>
                                <td><input type="text" name="balanceo_inicial_esp" value="{{ $evaluacion->datos_evaluacion['balanceo_inicial_esp'] ?? '' }}"></td>
                            </tr>
                            <tr>
                                <td>9. Balanceo medio</td>
                                <td><input type="checkbox" name="balanceo_medio_si" {{ isset($evaluacion) && isset($evaluacion->datos_evaluacion['balanceo_medio_si']) ? 'checked' : '' }}></td>
                                <td><input type="checkbox" name="balanceo_medio_no" {{ isset($evaluacion) && isset($evaluacion->datos_evaluacion['balanceo_medio_no']) ? 'checked' : '' }}></td>
                                <td><input type="text" name="balanceo_medio_esp" value="{{ $evaluacion->datos_evaluacion['balanceo_medio_esp'] ?? '' }}"></td>
                            </tr>
                            <tr>
                                <td>10. Balanceo final</td>
                                <td><input type="checkbox" name="balanceo_final_si" {{ isset($evaluacion) && isset($evaluacion->datos_evaluacion['balanceo_final_si']) ? 'checked' : '' }}></td>
                                <td><input type="checkbox" name="balanceo_final_no" {{ isset($evaluacion) && isset($evaluacion->datos_evaluacion['balanceo_final_no']) ? 'checked' : '' }}></td>
                                <td><input type="text" name="balanceo_final_esp" value="{{ $evaluacion->datos_evaluacion['balanceo_final_esp'] ?? '' }}"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="observations-section">
                <div class="observations-header">Observaciones Generales</div>
                <div class="observations-box">
                    <textarea name="observaciones_generales" placeholder="Escriba sus observaciones aquí...">{{ $evaluacion->datos_evaluacion['observaciones_generales'] ?? '' }}</textarea>
                </div>
            </div>

            <div class="two-column-section">
                <div>
                    <table class="small-table">
                        <thead>
                            <tr>
                                <th colspan="2">Antebrazo</th>
                            </tr>
                            <tr>
                                <th>Externa</th>
                                <th>Interna</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for ($i = 1; $i <= 4; $i++)
                            <tr>
                                <td><input type="text" name="antebrazo_externa_{{ $i }}" value="{{ $evaluacion->datos_evaluacion['antebrazo_externa_' . $i] ?? '' }}"></td>
                                <td><input type="text" name="antebrazo_interna_{{ $i }}" value="{{ $evaluacion->datos_evaluacion['antebrazo_interna_' . $i] ?? '' }}"></td>
                            </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
                <div>
                    <table class="small-table">
                        <thead>
                            <tr>
                                <th colspan="2">Desviación</th>
                            </tr>
                            <tr>
                                <th>Flexión</th>
                                <th>Ext.</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for ($i = 1; $i <= 4; $i++)
                            <tr>
                                <td><input type="text" name="desviacion_flexion_{{ $i }}" value="{{ $evaluacion->datos_evaluacion['desviacion_flexion_' . $i] ?? '' }}"></td>
                                <td><input type="text" name="desviacion_ext_{{ $i }}" value="{{ $evaluacion->datos_evaluacion['desviacion_ext_' . $i] ?? '' }}"></td>
                            </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="observations-section">
                <div class="observations-header">Observaciones Antebrazo</div>
                <div class="observations-box">
                    <textarea name="observaciones_antebrazo" placeholder="Escriba sus observaciones aquí...">{{ $evaluacion->datos_evaluacion['observaciones_antebrazo'] ?? '' }}</textarea>
                </div>
            </div>

            <div class="reflex-section">
                <div class="reflex-table">
                    <table class="small-table">
                        <thead>
                            <tr>
                                <th colspan="2">Reflexión</th>
                            </tr>
                            <tr>
                                <th>Palmar</th>
                                <th>Dorsal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for ($i = 1; $i <= 4; $i++)
                            <tr>
                                <td><input type="text" name="reflexion_palmar_{{ $i }}" value="{{ $evaluacion->datos_evaluacion['reflexion_palmar_' . $i] ?? '' }}"></td>
                                <td><input type="text" name="reflexion_dorsal_{{ $i }}" value="{{ $evaluacion->datos_evaluacion['reflexion_dorsal_' . $i] ?? '' }}"></td>
                            </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
                <div class="reflex-table">
                    <table class="small-table">
                        <thead>
                            <tr>
                                <th>Dedos</th>
                                <th>MCF</th>
                                <th>IFP</th>
                                <th>IFD</th>
                                <th>ABD</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Índice</td>
                                <td><input type="text" name="dedo_indice_mcf" value="{{ $evaluacion->datos_evaluacion['dedo_indice_mcf'] ?? '' }}"></td>
                                <td><input type="text" name="dedo_indice_ifp" value="{{ $evaluacion->datos_evaluacion['dedo_indice_ifp'] ?? '' }}"></td>
                                <td><input type="text" name="dedo_indice_ifd" value="{{ $evaluacion->datos_evaluacion['dedo_indice_ifd'] ?? '' }}"></td>
                                <td><input type="text" name="dedo_indice_ifd" value="{{ $evaluacion->datos_evaluacion['dedo_indice_ifd'] ?? '' }}"></td>
                            </tr>
                            <tr>
                                <td>Medio</td>
                                <td><input type="text" name="dedo_medio_mcf" value="{{ $evaluacion->datos_evaluacion['dedo_medio_mcf'] ?? '' }}"></td>
                                <td><input type="text" name="dedo_medio_ifp" value="{{ $evaluacion->datos_evaluacion['dedo_medio_ifp'] ?? '' }}"></td>
                                <td><input type="text" name="dedo_medio_ifd" value="{{ $evaluacion->datos_evaluacion['dedo_medio_ifd'] ?? '' }}"></td>
                                <td><input type="text" name="dedo_medio_abd" value="{{ $evaluacion->datos_evaluacion['dedo_medio_abd'] ?? '' }}"></td>
                            </tr>
                            <tr>
                                <td>Anular</td>
                                <td><input type="text" name="dedo_anular_mcf" value="{{ $evaluacion->datos_evaluacion['dedo_anular_mcf'] ?? '' }}"></td>
                                <td><input type="text" name="dedo_anular_ifp" value="{{ $evaluacion->datos_evaluacion['dedo_anular_ifp'] ?? '' }}"></td>
                                <td><input type="text" name="dedo_anular_ifd" value="{{ $evaluacion->datos_evaluacion['dedo_anular_ifd'] ?? '' }}"></td>
                                <td><input type="text" name="dedo_anular_abd" value="{{ $evaluacion->datos_evaluacion['dedo_anular_abd'] ?? '' }}"></td>
                            </tr>
                            <tr>
                                <td>Meñique</td>
                                <td><input type="text" name="dedo_menique_mcf" value="{{ $evaluacion->datos_evaluacion['dedo_menique_mcf'] ?? '' }}"></td>
                                <td><input type="text" name="dedo_menique_ifp" value="{{ $evaluacion->datos_evaluacion['dedo_menique_ifp'] ?? '' }}"></td>
                                <td><input type="text" name="dedo_menique_ifd" value="{{ $evaluacion->datos_evaluacion['dedo_menique_ifd'] ?? '' }}"></td>
                                <td><input type="text" name="dedo_menique_abd" value="{{ $evaluacion->datos_evaluacion['dedo_menique_abd'] ?? '' }}"></td>
                            </tr>
                            <tr>
                                <td>Pulgar</td>
                                <td><input type="text" name="dedo_pulgar_mcf" value="{{ $evaluacion->datos_evaluacion['dedo_pulgar_mcf'] ?? '' }}"></td>
                                <td><input type="text" name="dedo_pulgar_ifp" value="{{ $evaluacion->datos_evaluacion['dedo_pulgar_ifp'] ?? '' }}"></td>
                                <td><input type="text" name="dedo_pulgar_abd" value="{{ $evaluacion->datos_evaluacion['dedo_pulgar_abd'] ?? '' }}"></td>
                                <td><input type="text" name="dedo_pulgar_abd" value="{{ $evaluacion->datos_evaluacion['dedo_pulgar_abd'] ?? '' }}"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="observations-section">
                <div class="observations-header">Observaciones Reflexión</div>
                <div class="observations-box">
                    <textarea name="observaciones_reflexion" placeholder="Escriba sus observaciones aquí...">{{ $evaluacion->datos_evaluacion['observaciones_reflexion'] ?? '' }}</textarea>
                </div>
            </div>

            <div class="section-title">PRUEBA DE ARCOS DE MOVILIDAD<br>PARA MIEMBROS INFERIORES</div>

            <div class="movement-row">
                <div class="goniometer-image">
                    <div class="person-silhouette"></div>
                </div>
                <div class="movement-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Flexión cadera c/rod. Ext.</th>
                                <th>Extensión de cadera</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for ($i = 1; $i <= 4; $i++)
                            <tr>
                                <td><input type="text" name="flexion_cadera_ext_{{ $i }}" value="{{ $evaluacion->datos_evaluacion['flexion_cadera_ext_' . $i] ?? '' }}"></td>
                                <td><input type="text" name="extension_cadera_{{ $i }}" value="{{ $evaluacion->datos_evaluacion['extension_cadera_' . $i] ?? '' }}"></td>
                            </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
                <div class="goniometer-image">
                    <div class="person-silhouette"></div>
                </div>
            </div>

            <div class="observations-section">
                <div class="observations-header">Observaciones Movilidad Cadera</div>
                <div class="observations-box">
                    <textarea name="observaciones_movilidad_cadera" placeholder="Escriba sus observaciones aquí...">{{ $evaluacion->datos_evaluacion['observaciones_movilidad_cadera'] ?? '' }}</textarea>
                </div>
            </div>

            <div class="movement-row">
                <div class="goniometer-image">
                    <div class="person-silhouette"></div>
                </div>
                <div class="movement-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Flexión cadera c/rodilla doblada</th>
                                <th colspan="2">Rodilla</th>
                            </tr>
                            <tr>
                                <th></th>
                                <th>Flexionada</th>
                                <th>Extendida</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for ($i = 1; $i <= 4; $i++)
                            <tr>
                                <td><input type="text" name="flexion_cadera_doblada_{{ $i }}" value="{{ $evaluacion->datos_evaluacion['flexion_cadera_doblada_' . $i] ?? '' }}"></td>
                                <td><input type="text" name="rodilla_flexionada_{{ $i }}" value="{{ $evaluacion->datos_evaluacion['rodilla_flexionada_' . $i] ?? '' }}"></td>
                                <td><input type="text" name="rodilla_extendida_{{ $i }}" value="{{ $evaluacion->datos_evaluacion['rodilla_extendida_' . $i] ?? '' }}"></td>
                            </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
                <div class="goniometer-image">
                    <div class="person-silhouette"></div>
                </div>
            </div>

            <div class="observations-section">
                <div class="observations-header">Observaciones Movilidad Rodilla</div>
                <div class="observations-box">
                    <textarea name="observaciones_movilidad_rodilla" placeholder="Escriba sus observaciones aquí...">{{ $evaluacion->datos_evaluacion['observaciones_movilidad_rodilla'] ?? '' }}</textarea>
                </div>
            </div>

            <div class="movement-row">
                <div class="goniometer-image">
                    <div class="person-silhouette"></div>
                </div>
                <div class="movement-table">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="2">Cadera</th>
                                <th colspan="2">Flexión</th>
                            </tr>
                            <tr>
                                <th>ABD.</th>
                                <th>ADD.</th>
                                <th>PLANT.</th>
                                <th>DORS.</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for ($i = 1; $i <= 4; $i++)
                            <tr>
                                <td><input type="text" name="abd_{{ $i }}" value="{{ $evaluacion->datos_evaluacion['abd_' . $i] ?? '' }}"></td>
                                <td><input type="text" name="add_{{ $i }}" value="{{ $evaluacion->datos_evaluacion['add_' . $i] ?? '' }}"></td>
                                <td><input type="text" name="plant_{{ $i }}" value="{{ $evaluacion->datos_evaluacion['plant_' . $i] ?? '' }}"></td>
                                <td><input type="text" name="dors_{{ $i }}" value="{{ $evaluacion->datos_evaluacion['dors_' . $i] ?? '' }}"></td>
                            </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
                <div class="goniometer-image">
                    <div class="person-silhouette"></div>
                </div>
            </div>

            <div class="observations-section">
                <div class="observations-header">Observaciones Abducción/Aducción</div>
                <div class="observations-box">
                    <textarea name="observaciones_abd_add" placeholder="Escriba sus observaciones aquí...">{{ $evaluacion->datos_evaluacion['observaciones_abd_add'] ?? '' }}</textarea>
                </div>
            </div>

            <div class="movement-row">
                <div class="goniometer-image">
                    <div class="person-silhouette"></div>
                </div>
                <div class="movement-table">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="2">Rotación</th>
                                <th colspan="2">Tobillo</th>
                            </tr>
                            <tr>
                                <th>EXT.</th>
                                <th>INT.</th>
                                <th>INV.</th>
                                <th>EVE.</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for ($i = 1; $i <= 4; $i++)
                            <tr>
                                <td><input type="text" name="rotacion_ext_{{ $i }}" value="{{ $evaluacion->datos_evaluacion['rotacion_ext_' . $i] ?? '' }}"></td>
                                <td><input type="text" name="rotacion_int_{{ $i }}" value="{{ $evaluacion->datos_evaluacion['rotacion_int_' . $i] ?? '' }}"></td>
                                <td><input type="text" name="tobillo_inv_{{ $i }}" value="{{ $evaluacion->datos_evaluacion['tobillo_inv_' . $i] ?? '' }}"></td>
                                <td><input type="text" name="tobillo_eve_{{ $i }}" value="{{ $evaluacion->datos_evaluacion['tobillo_eve_' . $i] ?? '' }}"></td>
                            </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
                <div class="goniometer-image">
                    <div class="person-silhouette"></div>
                </div>
            </div>

            <div class="observations-section">
                <div class="observations-header">Observaciones Rotación y Tobillo</div>
                <div class="observations-box">
                    <textarea name="observaciones_rotacion_tobillo" placeholder="Escriba sus observaciones aquí...">{{ $evaluacion->datos_evaluacion['observaciones_rotacion_tobillo'] ?? '' }}</textarea>
                </div>
            </div>

            <div class="clinic-header">
                <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjEyMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KICA8IS0tIFBlcnNvbmEgZW4gbW92aW1pZW50byAtLT4KICA8Y2lyY2xlIGN4PSI0NSIgY3k9IjMwIiByPSI4IiBmaWxsPSIjMDA2Njk5IiBzdHJva2U9IiMwMDY2OTkiIHN0cm9rZS13aWR0aD0iMiIvPgogIDxwYXRoIGQ9Ik0zNSA0NUw0NSAzOEw1NSA0NUw0NSA1NUwzNSA0NSIgZmlsbD0iIzAwNjY5OSIvPgogIDxwYXRoIGQ9Ik0yNSA0NUMzMCA0MCA0MCA0NSA0NSA0MEM1MCA0NSA2MCA0MCA2NSA0NSIgc3Ryb2tlPSIjMDA5OTAwIiBzdHJva2Utd2lkdGg9IjMiIGZpbGw9Im5vbmUiLz4KICA8IS0tIFB1bnRvcyBkZSBtb3ZpbWllbnRvIC0tPgogIDxjaXJjbGUgY3g9IjIwIiBjeT0iNDAiIHI9IjIiIGZpbGw9IiMwMDk5MDAiLz4KICA8Y2lyY2xlIGN4PSIxNSIgY3k9IjQ1IiByPSIyIiBmaWxsPSIjMDA5OTAwIi8+CiAgPGNpcmNsZSBjeD0iMTAiIGN5PSI1MCIgcj0iMiIgZmlsbD0iIzAwOTkwMCIvPgogIDx0ZXh0IHg9IjkwIiB5PSIzNSIgZm9udC1mYW1pbHk9IkFyaWFsLCBzYW5zLXNlcmlmIiBmb250LXNpemU9IjI4IiBmb250LXdlaWdodD0iYm9sZCIgZmlsbD0iIzAwNjY5OSI+Q2zDrW5pY2E8L3RleHQ+CiAgPHRleHQgeD0iOTAiIHk9IjU4IiBmb250LWZhbWlseT0iQXJpYWwsIHNhbnMtc2VyaWYiIGZvbnQtc2l6ZT0iMjQiIGZvbnQtd2VpZ2h0PSJib2xkIiBmaWxsPSIjMDA5OTAwIj51bml2ZXJzaXRhcmlhPC90ZXh0PgogIDx0ZXh0IHg9IjkwIiB5PSI3OCIgZm9udC1mYW1pbHk9IkFyaWFsLCBzYW5zLXNlcmlmIiBmb250LXNpemU9IjE2IiBmaWxsPSIjMDA2Njk5Ij5kZSBSZWhhYmlsaXRhY2nDs24gRsOtc2ljYTwvdGV4dD4KICA8dGV4dCB4PSI5MCIgeT0iMTAwIiBmb250LWZhbWlseT0iQXJpYWwsIHNhbnMtc2VyaWYiIGZvbnQtc2l6ZT0iMTIiIGZpbGw9IiM2NjY2NjYiPkNpZW5jaWEsIGN1aWRhZG8geSBtb3ZpbWllbnRvIHBhcmEgdW5hIHZpZGEgcGxlbmE8L3RleHQ+Cjwvc3ZnPg==" alt="Clínica Universitaria de Rehabilitación Física" class="clinic-logo">
            </div>
        </div>
        
        <div id="mensaje" style="display: none; margin: 10px 0; padding: 10px; border-radius: 4px;"></div>
        
        <div style="margin: 20px 0; text-align: center;">
            <button type="button" id="btnGuardarEvaluacion" class="btn btn-primary">Guardar Evaluación Física</button>
        </div>
    </form>

    <script>
        document.getElementById('btnGuardarEvaluacion').addEventListener('click', function() {
            guardarEvaluacionFisica();
        });

        function guardarEvaluacionFisica() {
            const formData = new FormData(document.getElementById('evaluacionFisicaForm'));
            
            formData.append('documento_html', document.documentElement.outerHTML);

            fetch('{{ route("evaluacionfisica.guardar") }}', {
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
                mostrarMensaje('Error al guardar la evaluación física', 'error');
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
            .black-cell {
                background-color: #333;
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>