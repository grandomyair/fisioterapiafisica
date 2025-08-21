<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Prueba de Arcos de Movilidad</title>
    @vite('resources/css/mobilidad.css')
</head>
<body>
    <form id="movilidadForm">
        @csrf
        <input type="hidden" name="expediente" value="{{ $movilidad->expediente ?? '' }}">
        
        <div class="header">
            <div class="container">
                <div class="clinic-header">
                    <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjEyMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KICA8IS0tIFBlcnNvbmEgZW4gbW92aW1pZW50byAtLT4KICA8Y2lyY2xlIGN4PSI0NSIgY3k9IjMwIiByPSI4IiBmaWxsPSIjMDA2Njk5IiBzdHJva2U9IiMwMDY2OTkiIHN0cm9rZS13aWR0aD0iMiIvPgogIDxwYXRoIGQ9Ik0zNSA0NUw0NSAzOEw1NSA0NUw0NSA1NUwzNSA0NSIgZmlsbD0iIzAwNjY5OSIvPgogIDxwYXRoIGQ9Ik0yNSA0NUMzMCA0MCA0MCA0NSA0NSA0MEM1MCA0NSA2MCA0MCA2NSA0NSIgc3Ryb2tlPSIjMDA5OTAwIiBzdHJva2Utd2lkdGg9IjMiIGZpbGw9Im5vbmUiLz4KICA8IS0tIFB1bnRvcyBkZSBtb3ZpbWllbnRvIC0tPgogIDxjaXJjbGUgY3g9IjIwIiBjeT0iNDAiIHI9IjIiIGZpbGw9IiMwMDk5MDAiLz4KICA8Y2lyY2xlIGN4PSIxNSIgY3k9IjQ1IiByPSIyIiBmaWxsPSIjMDA5OTAwIi8+CiAgPGNpcmNsZSBjeD0iMTAiIGN5PSI1MCIgcj0iMiIgZmlsbD0iIzAwOTkwMCIvPgogIDx0ZXh0IHg9IjkwIiB5PSIzNSIgZm9udC1mYW1pbHk9IkFyaWFsLCBzYW5zLXNlcmlmIiBmb250LXNpemU9IjI4IiBmb250LXdlaWdodD0iYm9sZCIgZmlsbD0iIzAwNjY5OSI+Q2zDrW5pY2E8L3RleHQ+CiAgPHRleHQgeD0iOTAiIHk9IjU4IiBmb250LWZhbWlseT0iQXJpYWwsIHNhbnMtc2VyaWYiIGZvbnQtc2l6ZT0iMjQiIGZvbnQtd2VpZ2h0PSJib2xkIiBmaWxsPSIjMDA5OTAwIj51bml2ZXJzaXRhcmlhPC90ZXh0PgogIDx0ZXh0IHg9IjkwIiB5PSI3OCIgZm9udC1mYW1pbHk9IkFyaWFsLCBzYW5zLXNlcmlmIiBmb250LXNpemU9IjE2IiBmaWxsPSIjMDA2Njk5Ij5kZSBSZWhhYmlsaXRhY2nDs24gRsOtc2ljYTwvdGV4dD4KICA8dGV4dCB4PSI5MCIgeT0iMTAwIiBmb250LWZhbWlseT0iQXJpYWwsIHNhbnMtc2VyaWYiIGZvbnQtc2l6ZT0iMTIiIGZpbGw9IiM2NjY2NjYiPkNpZW5jaWEsIGN1aWRhZG8geSBtb3ZpbWllbnRvIHBhcmEgdW5hIHZpZGEgcGxlbmE8L3RleHQ+Cjwvc3ZnPg==" alt="Clínica Universitaria de Rehabilitación Física" class="clinic-logo">
                </div>
            </div>
        </div>

        <div class="measurement-section">
            <div class="main-title">PRUEBA DE ARCOS DE MOVILIDAD</div>
            <div class="section-subtitle">PARA MIEMBROS SUPERIORES<br><em>Movimientos</em></div>
            
            <div class="measurement-table">
                <table>
                    <thead>
                        <tr>
                            <th colspan="2">Hombro</th>
                            <th colspan="2">Hombro</th>
                        </tr>
                        <tr>
                            <th>Flexión</th>
                            <th>Extensión</th>
                            <th>ABD</th>
                            <th>ADD</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="text" name="hombro_flexion_1"></td>
                            <td><input type="text" name="hombro_extension_1"></td>
                            <td><input type="text" name="hombro_abd_1"></td>
                            <td><input type="text" name="hombro_add_1"></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="hombro_flexion_2"></td>
                            <td><input type="text" name="hombro_extension_2"></td>
                            <td><input type="text" name="hombro_abd_2"></td>
                            <td><input type="text" name="hombro_add_2"></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="hombro_flexion_3"></td>
                            <td><input type="text" name="hombro_extension_3"></td>
                            <td><input type="text" name="hombro_abd_3"></td>
                            <td><input type="text" name="hombro_add_3"></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="hombro_flexion_4"></td>
                            <td><input type="text" name="hombro_extension_4"></td>
                            <td><input type="text" name="hombro_abd_4"></td>
                            <td><input type="text" name="hombro_add_4"></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="observations">
                <div class="observations-title">Observaciones</div>
                <textarea name="observaciones_hombro" class="observations-box"></textarea>
            </div>

            <div class="measurement-table">
                <table>
                    <thead>
                        <tr>
                            <th colspan="2">Rotación</th>
                            <th colspan="2">Codo</th>
                        </tr>
                        <tr>
                            <th>Externa</th>
                            <th>Interna</th>
                            <th>Flexión</th>
                            <th>Ext.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="text" name="rotacion_externa_1"></td>
                            <td><input type="text" name="rotacion_interna_1"></td>
                            <td><input type="text" name="codo_flexion_1"></td>
                            <td><input type="text" name="codo_ext_1"></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="rotacion_externa_2"></td>
                            <td><input type="text" name="rotacion_interna_2"></td>
                            <td><input type="text" name="codo_flexion_2"></td>
                            <td><input type="text" name="codo_ext_2"></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="rotacion_externa_3"></td>
                            <td><input type="text" name="rotacion_interna_3"></td>
                            <td><input type="text" name="codo_flexion_3"></td>
                            <td><input type="text" name="codo_ext_3"></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="rotacion_externa_4"></td>
                            <td><input type="text" name="rotacion_interna_4"></td>
                            <td><input type="text" name="codo_flexion_4"></td>
                            <td><input type="text" name="codo_ext_4"></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="observations">
                <div class="observations-title">Observaciones</div>
                <textarea name="observaciones_rotacion_codo" class="observations-box"></textarea>
            </div>

            <div class="measurement-table">
                <table>
                    <thead>
                        <tr>
                            <th colspan="2">Antebrazo</th>
                            <th colspan="2">Desviación</th>
                        </tr>
                        <tr>
                            <th>Externa</th>
                            <th>Interna</th>
                            <th>Flexión</th>
                            <th>Ext.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="text" name="antebrazo_externa_1"></td>
                            <td><input type="text" name="antebrazo_interna_1"></td>
                            <td><input type="text" name="desviacion_flexion_1"></td>
                            <td><input type="text" name="desviacion_ext_1"></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="antebrazo_externa_2"></td>
                            <td><input type="text" name="antebrazo_interna_2"></td>
                            <td><input type="text" name="desviacion_flexion_2"></td>
                            <td><input type="text" name="desviacion_ext_2"></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="antebrazo_externa_3"></td>
                            <td><input type="text" name="antebrazo_interna_3"></td>
                            <td><input type="text" name="desviacion_flexion_3"></td>
                            <td><input type="text" name="desviacion_ext_3"></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="antebrazo_externa_4"></td>
                            <td><input type="text" name="antebrazo_interna_4"></td>
                            <td><input type="text" name="desviacion_flexion_4"></td>
                            <td><input type="text" name="desviacion_ext_4"></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="observations">
                <div class="observations-title">Observaciones</div>
                <textarea name="observaciones_antebrazo" class="observations-box"></textarea>
            </div>

            <div class="measurement-table" style="flex: 2;">
                <table>
                    <thead>
                        <tr>
                            <th colspan="2">Reflexión</th>
                            <th rowspan="2">Ded.<br>Índice</th>
                            <th>MCF</th>
                            <th>IFP</th>
                            <th>IFD</th>
                            <th>ABD</th>
                        </tr>
                        <tr>
                            <th>Palmar</th>
                            <th>Dorsal</th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="text" name="reflexion_palmar_1"></td>
                            <td><input type="text" name="reflexion_dorsal_1"></td>
                            <td>Índice</td>
                            <td><input type="text" name="indice_mcf"></td>
                            <td><input type="text" name="indice_ifp"></td>
                            <td><input type="text" name="indice_ifd"></td>
                            <td><input type="text" name="indice_abd"></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="reflexion_palmar_2"></td>
                            <td><input type="text" name="reflexion_dorsal_2"></td>
                            <td>Medio</td>
                            <td><input type="text" name="medio_mcf"></td>
                            <td><input type="text" name="medio_ifp"></td>
                            <td><input type="text" name="medio_ifd"></td>
                            <td><input type="text" name="medio_abd"></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="reflexion_palmar_3"></td>
                            <td><input type="text" name="reflexion_dorsal_3"></td>
                            <td>Anular</td>
                            <td><input type="text" name="anular_mcf"></td>
                            <td><input type="text" name="anular_ifp"></td>
                            <td><input type="text" name="anular_ifd"></td>
                            <td><input type="text" name="anular_abd"></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="reflexion_palmar_4"></td>
                            <td><input type="text" name="reflexion_dorsal_4"></td>
                            <td>Meñique</td>
                            <td><input type="text" name="menique_mcf"></td>
                            <td><input type="text" name="menique_ifp"></td>
                            <td><input type="text" name="menique_ifd"></td>
                            <td><input type="text" name="menique_abd"></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="reflexion_palmar_5"></td>
                            <td><input type="text" name="reflexion_dorsal_5"></td>
                            <td>Pulgar</td>
                            <td><input type="text" name="pulgar_mcf"></td>
                            <td><input type="text" name="pulgar_ifp"></td>
                            <td><input type="text" name="pulgar_ifd"></td>
                            <td><input type="text" name="pulgar_abd"></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="observations">
                <div class="observations-title">Observaciones</div>
                <textarea name="observaciones_dedos" class="observations-box"></textarea>
            </div>
        </div>

        <div class="measurement-section">
            <div class="main-title">PRUEBA DE ARCOS DE MOVILIDAD</div>
            <div class="section-subtitle">PARA MIEMBROS INFERIORES<br><em>Movimientos</em></div>
            
            <div class="hip-extension-table">
                <table>
                    <thead>
                        <tr>
                            <th>Flexión cadera c/rod. Ext.</th>
                            <th>Extensión de cadera</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="text" name="flexion_cadera_rod_ext_1"></td>
                            <td><input type="text" name="extension_cadera_1"></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="flexion_cadera_rod_ext_2"></td>
                            <td><input type="text" name="extension_cadera_2"></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="flexion_cadera_rod_ext_3"></td>
                            <td><input type="text" name="extension_cadera_3"></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="flexion_cadera_rod_ext_4"></td>
                            <td><input type="text" name="extension_cadera_4"></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="observations">
                <div class="observations-title">Observaciones</div>
                <textarea name="observaciones_cadera_1" class="observations-box"></textarea>
            </div>

            <div class="measurement-row">
                <div>
                    <div class="joint-labels">
                        <span>Flexión cadera c/rodilla doblada</span>
                    </div>
                    <div class="goniometer">
                        <div class="goniometer-inner"></div>
                    </div>
                </div>
                <div class="measurement-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Flexión cadera c/rodilla doblada</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td><input type="text" name="flexion_cadera_rodilla_doblada_1"></td></tr>
                            <tr><td><input type="text" name="flexion_cadera_rodilla_doblada_2"></td></tr>
                            <tr><td><input type="text" name="flexion_cadera_rodilla_doblada_3"></td></tr>
                            <tr><td><input type="text" name="flexion_cadera_rodilla_doblada_4"></td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="measurement-table">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="2">Rodilla</th>
                            </tr>
                            <tr>
                                <th>Flexionada</th>
                                <th>Extendida</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="text" name="rodilla_flexionada_1"></td>
                                <td><input type="text" name="rodilla_extendida_1"></td>
                            </tr>
                            <tr>
                                <td><input type="text" name="rodilla_flexionada_2"></td>
                                <td><input type="text" name="rodilla_extendida_2"></td>
                            </tr>
                            <tr>
                                <td><input type="text" name="rodilla_flexionada_3"></td>
                                <td><input type="text" name="rodilla_extendida_3"></td>
                            </tr>
                            <tr>
                                <td><input type="text" name="rodilla_flexionada_4"></td>
                                <td><input type="text" name="rodilla_extendida_4"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="goniometer">
                    <div class="goniometer-inner"></div>
                </div>
            </div>

            <div class="observations">
                <div class="observations-title">Observaciones</div>
                <textarea name="observaciones_cadera_rodilla" class="observations-box"></textarea>
            </div>

            <div class="measurement-row">
                <div>
                    <div class="joint-labels">
                        <span>Cadera</span>
                    </div>
                    <div class="goniometer">
                        <div class="goniometer-inner"></div>
                    </div>
                </div>
                <div class="measurement-table">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="2">Cadera</th>
                            </tr>
                            <tr>
                                <th>ABD.</th>
                                <th>ADD.</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="text" name="cadera_abd_1"></td>
                                <td><input type="text" name="cadera_add_1"></td>
                            </tr>
                            <tr>
                                <td><input type="text" name="cadera_abd_2"></td>
                                <td><input type="text" name="cadera_add_2"></td>
                            </tr>
                            <tr>
                                <td><input type="text" name="cadera_abd_3"></td>
                                <td><input type="text" name="cadera_add_3"></td>
                            </tr>
                            <tr>
                                <td><input type="text" name="cadera_abd_4"></td>
                                <td><input type="text" name="cadera_add_4"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="measurement-table">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="2">Flexión</th>
                            </tr>
                            <tr>
                                <th>PLANT.</th>
                                <th>DORS.</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="text" name="flexion_plantar_1"></td>
                                <td><input type="text" name="flexion_dorsal_1"></td>
                            </tr>
                            <tr>
                                <td><input type="text" name="flexion_plantar_2"></td>
                                <td><input type="text" name="flexion_dorsal_2"></td>
                            </tr>
                            <tr>
                                <td><input type="text" name="flexion_plantar_3"></td>
                                <td><input type="text" name="flexion_dorsal_3"></td>
                            </tr>
                            <tr>
                                <td><input type="text" name="flexion_plantar_4"></td>
                                <td><input type="text" name="flexion_dorsal_4"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="goniometer">
                    <div class="goniometer-inner"></div>
                </div>
            </div>

            <div class="observations">
                <div class="observations-title">Observaciones</div>
                <textarea name="observaciones_flexion" class="observations-box"></textarea>
            </div>

            <div class="ankle-section">
                <div>
                    <div class="joint-labels">
                        <span>Rotación</span>
                    </div>
                    <div class="goniometer">
                        <div class="goniometer-inner"></div>
                    </div>
                </div>
                <div class="measurement-table">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="2">Rotacion</th>
                            </tr>
                            <tr>
                                <th>EXT.</th>
                                <th>INT.</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="text" name="rotacion_ext_1"></td>
                                <td><input type="text" name="rotacion_int_1"></td>
                            </tr>
                            <tr>
                                <td><input type="text" name="rotacion_ext_2"></td>
                                <td><input type="text" name="rotacion_int_2"></td>
                            </tr>
                            <tr>
                                <td><input type="text" name="rotacion_ext_3"></td>
                                <td><input type="text" name="rotacion_int_3"></td>
                            </tr>
                            <tr>
                                <td><input type="text" name="rotacion_ext_4"></td>
                                <td><input type="text" name="rotacion_int_4"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="measurement-table">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="2">Tobillo</th>
                            </tr>
                            <tr>
                                <th>INV.</th>
                                <th>EVE.</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="text" name="tobillo_inv_1"></td>
                                <td><input type="text" name="tobillo_eve_1"></td>
                            </tr>
                            <tr>
                                <td><input type="text" name="tobillo_inv_2"></td>
                                <td><input type="text" name="tobillo_eve_2"></td>
                            </tr>
                            <tr>
                                <td><input type="text" name="tobillo_inv_3"></td>
                                <td><input type="text" name="tobillo_eve_3"></td>
                            </tr>
                            <tr>
                                <td><input type="text" name="tobillo_inv_4"></td>
                                <td><input type="text" name="tobillo_eve_4"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="goniometer">
                    <div class="goniometer-inner"></div>
                </div>
            </div>

            <div class="observations">
                <div class="observations-title">Observaciones</div>
                <textarea name="observaciones_tobillo" class="observations-box"></textarea>
            </div>
        </div>

        <div class="footer">
            <div class="container">
                <div class="clinic-header">
                    <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjEyMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KICA8IS0tIFBlcnNvbmEgZW4gbW92aW1pZW50byAtLT4KICA8Y2lyY2xlIGN4PSI0NSIgY3k9IjMwIiByPSI4IiBmaWxsPSIjMDA2Njk5IiBzdHJva2U9IiMwMDY2OTkiIHN0cm9rZS13aWR0aD0iMiIvPgogIDxwYXRoIGQ9Ik0zNSA0NUw0NSAzOEw1NSA0NUw0NSA1NUwzNSA0NSIgZmlsbD0iIzAwNjY5OSIvPgogIDxwYXRoIGQ9Ik0yNSA0NUMzMCA0MCA0MCA0NSA0NSA0MEM1MCA0NSA2MCA0MCA2NSA0NSIgc3Ryb2tlPSIjMDA5OTAwIiBzdHJva2Utd2lkdGg9IjMiIGZpbGw9Im5vbmUiLz4KICA8IS0tIFB1bnRvcyBkZSBtb3ZpbWllbnRvIC0tPgogIDxjaXJjbGUgY3g9IjIwIiBjeT0iNDAiIHI9IjIiIGZpbGw9IiMwMDk5MDAiLz4KICA8Y2lyY2xlIGN4PSIxNSIgY3k9IjQ1IiByPSIyIiBmaWxsPSIjMDA5OTAwIi8+CiAgPGNpcmNsZSBjeD0iMTAiIGN5PSI1MCIgcj0iMiIgZmlsbD0iIzAwOTkwMCIvPgogIDx0ZXh0IHg9IjkwIiB5PSIzNSIgZm9udC1mYW1pbHk9IkFyaWFsLCBzYW5zLXNlcmlmIiBmb250LXNpemU9IjI4IiBmb250LXdlaWdodD0iYm9sZCIgZmlsbD0iIzAwNjY5OSI+Q2zDrW5pY2E8L3RleHQ+CiAgPHRleHQgeD0iOTAiIHk9IjU4IiBmb250LWZhbWlseT0iQXJpYWwsIHNhbnMtc2VyaWYiIGZvbnQtc2l6ZT0iMjQiIGZvbnQtd2VpZ2h0PSJib2xkIiBmaWxsPSIjMDA5OTAwIj51bml2ZXJzaXRhcmlhPC90ZXh0PgogIDx0ZXh0IHg9IjkwIiB5PSI3OCIgZm9udC1mYW1pbHk9IkFyaWFsLCBzYW5zLXNlcmlmIiBmb250LXNpemU9IjE2IiBmaWxsPSIjMDA2Njk5Ij5kZSBSZWhhYmlsaXRhY2nDs24gRsOtc2ljYTwvdGV4dD4KICA8dGV4dCB4PSI5MCIgeT0iMTAwIiBmb250LWZhbWlseT0iQXJpYWwsIHNhbnMtc2VyaWYiIGZvbnQtc2l6ZT0iMTIiIGZpbGw9IiM2NjY2NjYiPkNpZW5jaWEsIGN1aWRhZG8geSBtb3ZpbWllbnRvIHBhcmEgdW5hIHZpZGEgcGxlbmE8L3RleHQ+Cjwvc3ZnPg==" alt="Clínica Universitaria de Rehabilitación Física" class="clinic-logo">
                </div>
            </div>
        </div>

        <div id="mensaje" style="display: none; margin: 10px 0; padding: 10px; border-radius: 4px;"></div>
        
        <div style="margin: 20px 0; text-align: center;">
            <button type="button" id="btnGuardarMovilidad" class="btn btn-primary">Guardar Evaluación de Movilidad</button>
        </div>
    </form>

    <script>
        document.getElementById('btnGuardarMovilidad').addEventListener('click', function() {
            guardarMovilidad();
        });

        function guardarMovilidad() {
            const formData = new FormData(document.getElementById('movilidadForm'));
            
            // Agregar el documento HTML completo
            formData.append('documento_html', document.documentElement.outerHTML);

            fetch('{{ route("movilidad.guardar") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                mostrarMensaje(data.message, data.success ? 'success' : 'error');
                
                if (data.success && data.archivo) {
                    console.log('Archivo guardado:', data.archivo);
                }
            })
            .catch(error => {
                mostrarMensaje('Error al guardar la evaluación de movilidad', 'error');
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

        // Estilos para los mensajes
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
            .observations-box {
                width: 100%;
                min-height: 60px;
                padding: 8px;
                border: 1px solid #ddd;
                border-radius: 4px;
                resize: vertical;
                font-family: inherit;
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>