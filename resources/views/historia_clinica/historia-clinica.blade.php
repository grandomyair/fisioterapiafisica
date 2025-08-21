<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Historia Clínica - Expediente {{ $numeroExpediente }}</title>
    @vite('resources/css/clinica.css')
</head>
<body>
    <form id="historiaClinicaForm">
        @csrf
        <input type="hidden" name="expediente" value="{{ $historia->expediente ?? '' }}">
        
        <div class="container">
            <div class="header">
                <div class="logo">
                    <div>
                        <div style="color: #1976d2; font-weight: bold;">Clínica</div>
                        <div style="color: #4caf50; font-weight: bold;">Universitaria</div>
                        <div style="font-size: 10px;">de Rehabilitación Física</div>
                        <div style="font-size: 8px;">Ciencia, cuidado y crecimiento para una vida plena</div>
                    </div>
                </div>
                <div class="title">HISTORIA CLÍNICA FISIOTERAPIA</div>
                <div class="info-boxes">
                    <div class="info-box">
                        <strong>NO. EXPEDIENTE</strong>
                        <input type="text" value="{{ $numeroExpediente }}" class="small-input" readonly>
                    </div>
                    <div class="info-box">
                        <strong>FECHA Y HORA</strong>
                        <input type="text" value="{{ $fechaHora }}" class="medium-input" readonly>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <div class="section-header">DATOS DEL PACIENTE</div>
                <div class="section-content">
                    <div class="form-row">
                        <div class="form-group" style="flex: 2;">
                            <label>Nombre completo:</label>
                            <input type="text" name="nombre_completo" class="full-width" value="{{ $historia->datos_paciente['nombre_completo'] ?? '' }}">
                        </div>
                        <div class="form-group">
                            <label>Sexo:</label>
                            <input type="text" name="sexo" class="small-input" value="{{ $historia->datos_paciente['sexo'] ?? '' }}">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Ocupación:</label>
                            <input type="text" name="ocupacion" class="large-input" value="{{ $historia->datos_paciente['ocupacion'] ?? '' }}">
                        </div>
                        <div class="form-group">
                            <label>Edad:</label>
                            <input type="text" name="edad" class="small-input" value="{{ $historia->datos_paciente['edad'] ?? '' }}">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Escolaridad:</label>
                            <input type="text" name="escolaridad" class="medium-input" value="{{ $historia->datos_paciente['escolaridad'] ?? '' }}">
                        </div>
                        <div class="form-group">
                            <label>Estado civil:</label>
                            <input type="text" name="estado_civil" class="medium-input" value="{{ $historia->datos_paciente['estado_civil'] ?? '' }}">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group" style="flex: 1;">
                            <label>Domicilio:</label>
                            <input type="text" name="domicilio" class="full-width" value="{{ $historia->datos_paciente['domicilio'] ?? '' }}">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Teléfono:</label>
                            <input type="text" name="telefono" class="medium-input" value="{{ $historia->datos_paciente['telefono'] ?? '' }}">
                        </div>
                        <div class="form-group">
                            <label>Tel. de emergencia:</label>
                            <input type="text" name="tel_emergencia" class="medium-input" value="{{ $historia->datos_paciente['tel_emergencia'] ?? '' }}">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Tipo de sangre:</label>
                            <input type="text" name="tipo_sangre" class="small-input" value="{{ $historia->datos_paciente['tipo_sangre'] ?? '' }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-section" style="flex: 1;">
                    <div class="section-header">EXPLORACIÓN FÍSICA</div>
                    <div class="section-content">
                        <div class="form-group">
                            <label>Peso (kg):</label>
                            <input type="text" name="peso" class="small-input" value="{{ $historia->datos_paciente['peso'] ?? '' }}">
                        </div>
                        <div class="form-group">
                            <label>Estatura (m):</label>
                            <input type="text" name="estatura" class="small-input" value="{{ $historia->datos_paciente['estatura'] ?? '' }}">
                        </div>
                        <div class="form-group">
                            <label>IMC:</label>
                            <input type="text" name="imc" class="small-input" value="{{ $historia->datos_paciente['imc'] ?? '' }}" readonly>
                        </div>
                    </div>
                </div>

                <div class="form-section" style="flex: 1;">
                    <div class="section-header">SIGNOS VITALES</div>
                    <div class="section-content">
                        <div class="form-group">
                            <label>T/A:</label>
                            <input type="text" name="tension" class="small-input" value="{{ $historia->datos_paciente['tension'] ?? '' }}">
                        </div>
                        <div class="form-group">
                            <label>Temperatura:</label>
                            <input type="text" name="temperatura" class="small-input" value="{{ $historia->datos_paciente['temperatura'] ?? '' }}">
                        </div>
                        <div class="form-group">
                            <label>FC:</label>
                            <input type="text" name="fc" class="small-input" value="{{ $historia->datos_paciente['fc'] ?? '' }}">
                        </div>
                        <div class="form-group">
                            <label>FR:</label>
                            <input type="text" name="fr" class="small-input" value="{{ $historia->datos_paciente['fr'] ?? '' }}">
                        </div>
                    </div>
                </div>

                <div class="form-section" style="flex: 2;">
                    <div class="section-header">MOTIVO DE LA CONSULTA</div>
                    <div class="section-content">
                        <textarea name="motivo_consulta" placeholder="Describir motivo de consulta...">{{ $historia->datos_paciente['motivo_consulta'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-section" style="flex: 1;">
                    <div class="section-header">TERAPEUTA</div>
                    <div class="section-content">
                        <input type="text" name="terapeuta" class="full-width" value="{{ $historia->terapeuta ?? '' }}">
                    </div>
                </div>

                <div class="form-section" style="flex: 1;">
                    <div class="section-header">TRATAMIENTOS PREVIOS</div>
                    <div class="section-content">
                        <textarea name="tratamientos_previos">{{ $historia->datos_paciente['tratamientos_previos'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <h2>ANTECEDENTES PATOLÓGICOS Y HEREDOFAMILIARES</h2>
            <table>
                <tr>
                    <th>Enfermedad</th><th></th><th>Especifique</th>
                    <th>Enfermedad</th><th></th><th>Especifique</th>
                    <th>Enfermedad</th><th></th><th>Especifique</th>
                </tr>
                <tr>
                    <td>Diabetes</td><td><input type="text" name="diabetes" value="{{ $historia->datos_paciente['diabetes'] ?? '' }}"></td><td><input type="text" name="diabetes_esp" value="{{ $historia->datos_paciente['diabetes_esp'] ?? '' }}"></td>
                    <td>Reumática</td><td><input type="text" name="reumatica" value="{{ $historia->datos_paciente['reumatica'] ?? '' }}"></td><td><input type="text" name="reumatica_esp" value="{{ $historia->datos_paciente['reumatica_esp'] ?? '' }}"></td>
                    <td>Neurológica</td><td><input type="text" name="neurologica" value="{{ $historia->datos_paciente['neurologica'] ?? '' }}"></td><td><input type="text" name="neurologica_esp" value="{{ $historia->datos_paciente['neurologica_esp'] ?? '' }}"></td>
                </tr>
                <tr>
                    <td>Alergia</td><td><input type="text" name="alergia" value="{{ $historia->datos_paciente['alergia'] ?? '' }}"></td><td><input type="text" name="alergia_esp" value="{{ $historia->datos_paciente['alergia_esp'] ?? '' }}"></td>
                    <td>Cardiopatía</td><td><input type="text" name="cardiopatia" value="{{ $historia->datos_paciente['cardiopatia'] ?? '' }}"></td><td><input type="text" name="cardiopatia_esp" value="{{ $historia->datos_paciente['cardiopatia_esp'] ?? '' }}"></td>
                    <td>Convulsión</td><td><input type="text" name="convulsion" value="{{ $historia->datos_paciente['convulsion'] ?? '' }}"></td><td><input type="text" name="convulsion_esp" value="{{ $historia->datos_paciente['convulsion_esp'] ?? '' }}"></td>
                </tr>
                <tr>
                    <td>HTA</td><td><input type="text" name="hta" value="{{ $historia->datos_paciente['hta'] ?? '' }}"></td><td><input type="text" name="hta_esp" value="{{ $historia->datos_paciente['hta_esp'] ?? '' }}"></td>
                    <td>Respiratoria</td><td><input type="text" name="respiratoria" value="{{ $historia->datos_paciente['respiratoria'] ?? '' }}"></td><td><input type="text" name="respiratoria_esp" value="{{ $historia->datos_paciente['respiratoria_esp'] ?? '' }}"></td>
                    <td>Cirugía</td><td><input type="text" name="cirugia_ant" value="{{ $historia->datos_paciente['cirugia_ant'] ?? '' }}"></td><td><input type="text" name="cirugia_ant_esp" value="{{ $historia->datos_paciente['cirugia_ant_esp'] ?? '' }}"></td>
                </tr>
                <tr>
                    <td>Cáncer</td><td><input type="text" name="cancer" value="{{ $historia->datos_paciente['cancer'] ?? '' }}"></td><td><input type="text" name="cancer_esp" value="{{ $historia->datos_paciente['cancer_esp'] ?? '' }}"></td>
                    <td>Accidente</td><td><input type="text" name="accidente" value="{{ $historia->datos_paciente['accidente'] ?? '' }}"></td><td><input type="text" name="accidente_esp" value="{{ $historia->datos_paciente['accidente_esp'] ?? '' }}"></td>
                    <td>Traumatismo</td><td><input type="text" name="traumatismo" value="{{ $historia->datos_paciente['traumatismo'] ?? '' }}"></td><td><input type="text" name="traumatismo_esp" value="{{ $historia->datos_paciente['traumatismo_esp'] ?? '' }}"></td>
                </tr>
            </table>

            <!-- HÁBITOS DE SALUD -->
            <h2>HÁBITOS DE SALUD</h2>
            <table>
                <tr>
                    <th>Antecedente</th><th></th><th>Especifique</th>
                    <th>Antecedente</th><th></th><th>Especifique</th>
                </tr>
                <tr>
                    <td>Toxicomanías</td><td><input type="text" name="toxicomanias" value="{{ $historia->datos_paciente['toxicomanias'] ?? '' }}"></td><td><input type="text" name="toxicomanias_esp" value="{{ $historia->datos_paciente['toxicomanias_esp'] ?? '' }}"></td>
                    <td>Actividad física</td><td><input type="text" name="actividad_fisica" value="{{ $historia->datos_paciente['actividad_fisica'] ?? '' }}"></td><td><input type="text" name="actividad_fisica_esp" value="{{ $historia->datos_paciente['actividad_fisica_esp'] ?? '' }}"></td>
                </tr>
                <tr>
                    <td>Automedicación</td><td><input type="text" name="automedicacion" value="{{ $historia->datos_paciente['automedicacion'] ?? '' }}"></td><td><input type="text" name="automedicacion_esp" value="{{ $historia->datos_paciente['automedicacion_esp'] ?? '' }}"></td>
                    <td>Pasatiempos</td><td><input type="text" name="pasatiempos" value="{{ $historia->datos_paciente['pasatiempos'] ?? '' }}"></td><td><input type="text" name="pasatiempos_esp" value="{{ $historia->datos_paciente['pasatiempos_esp'] ?? '' }}"></td>
                </tr>
                <tr>
                    <td>Trastornos del sueño</td><td><input type="text" name="trastornos_sueno" value="{{ $historia->datos_paciente['trastornos_sueno'] ?? '' }}"></td><td><input type="text" name="trastornos_sueno_esp" value="{{ $historia->datos_paciente['trastornos_sueno_esp'] ?? '' }}"></td>
                    <td>Inmunizaciones</td><td><input type="text" name="inmunizaciones" value="{{ $historia->datos_paciente['inmunizaciones'] ?? '' }}"></td><td><input type="text" name="inmunizaciones_esp" value="{{ $historia->datos_paciente['inmunizaciones_esp'] ?? '' }}"></td>
                </tr>
            </table>

            <h2>MUJER (Antecedentes Gineco-obstétricos)</h2>
            <table>
                <tr><th>Antecedente</th><th></th><th>Especifique</th></tr>
                <tr><td>Embarazada</td><td><input type="text" name="embarazada" value="{{ $historia->datos_paciente['embarazada'] ?? '' }}"></td><td><input type="text" name="embarazada_esp" value="{{ $historia->datos_paciente['embarazada_esp'] ?? '' }}"></td></tr>
                <tr><td>No. partos</td><td><input type="text" name="num_partos" value="{{ $historia->datos_paciente['num_partos'] ?? '' }}"></td><td><input type="text" name="num_partos_esp" value="{{ $historia->datos_paciente['num_partos_esp'] ?? '' }}"></td></tr>
                <tr><td>Abortos</td><td><input type="text" name="abortos" value="{{ $historia->datos_paciente['abortos'] ?? '' }}"></td><td><input type="text" name="abortos_esp" value="{{ $historia->datos_paciente['abortos_esp'] ?? '' }}"></td></tr>
            </table>

            <h2>MARCHA / DEAMBULACIÓN</h2>
            <table>
                <tr><th>Marcha</th><th></th><th>Especifique</th></tr>
                <tr><td>Libre</td><td><input type="text" name="marcha_libre" value="{{ $historia->datos_paciente['marcha_libre'] ?? '' }}"></td><td><input type="text" name="marcha_libre_esp" value="{{ $historia->datos_paciente['marcha_libre_esp'] ?? '' }}"></td></tr>
                <tr><td>Claudicante</td><td><input type="text" name="marcha_claudicante" value="{{ $historia->datos_paciente['marcha_claudicante'] ?? '' }}"></td><td><input type="text" name="marcha_claudicante_esp" value="{{ $historia->datos_paciente['marcha_claudicante_esp'] ?? '' }}"></td></tr>
                <tr><td>Con ayuda</td><td><input type="text" name="marcha_ayuda" value="{{ $historia->datos_paciente['marcha_ayuda'] ?? '' }}"></td><td><input type="text" name="marcha_ayuda_esp" value="{{ $historia->datos_paciente['marcha_ayuda_esp'] ?? '' }}"></td></tr>
                <tr><td>Espástica</td><td><input type="text" name="marcha_espastica" value="{{ $historia->datos_paciente['marcha_espastica'] ?? '' }}"></td><td><input type="text" name="marcha_espastica_esp" value="{{ $historia->datos_paciente['marcha_espastica_esp'] ?? '' }}"></td></tr>
                <tr><td>Atáxica</td><td><input type="text" name="marcha_ataxica" value="{{ $historia->datos_paciente['marcha_ataxica'] ?? '' }}"></td><td><input type="text" name="marcha_ataxica_esp" value="{{ $historia->datos_paciente['marcha_ataxica_esp'] ?? '' }}"></td></tr>
            </table>

            <h2>MOVILIDAD / TRASLADOS</h2>
            <table>
                <tr><th>Tipo</th><th></th><th>Especifique</th></tr>
                <tr><td>Independiente</td><td><input type="text" name="movilidad_independiente" value="{{ $historia->datos_paciente['movilidad_independiente'] ?? '' }}"></td><td><input type="text" name="movilidad_independiente_esp" value="{{ $historia->datos_paciente['movilidad_independiente_esp'] ?? '' }}"></td></tr>
                <tr><td>Dependiente</td><td><input type="text" name="movilidad_dependiente" value="{{ $historia->datos_paciente['movilidad_dependiente'] ?? '' }}"></td><td><input type="text" name="movilidad_dependiente_esp" value="{{ $historia->datos_paciente['movilidad_dependiente_esp'] ?? '' }}"></td></tr>
                <tr><td>Silla de ruedas</td><td><input type="text" name="silla_ruedas" value="{{ $historia->datos_paciente['silla_ruedas'] ?? '' }}"></td><td><input type="text" name="silla_ruedas_esp" value="{{ $historia->datos_paciente['silla_ruedas_esp'] ?? '' }}"></td></tr>
                <tr><td>Andadera</td><td><input type="text" name="andadera" value="{{ $historia->datos_paciente['andadera'] ?? '' }}"></td><td><input type="text" name="andadera_esp" value="{{ $historia->datos_paciente['andadera_esp'] ?? '' }}"></td></tr>
                <tr><td>Muletas o bastón</td><td><input type="text" name="muletas_baston" value="{{ $historia->datos_paciente['muletas_baston'] ?? '' }}"></td><td><input type="text" name="muletas_baston_esp" value="{{ $historia->datos_paciente['muletas_baston_esp'] ?? '' }}"></td></tr>
            </table>

            <h2>FACIES</h2>
            <table>
                <tr><th>Tipo</th><th></th><th>Especifique</th></tr>
                <tr><td>Normal</td><td><input type="text" name="facies_normal" value="{{ $historia->datos_paciente['facies_normal'] ?? '' }}"></td><td><input type="text" name="facies_normal_esp" value="{{ $historia->datos_paciente['facies_normal_esp'] ?? '' }}"></td></tr>
                <tr><td>Dolorosa</td><td><input type="text" name="facies_dolorosa" value="{{ $historia->datos_paciente['facies_dolorosa'] ?? '' }}"></td><td><input type="text" name="facies_dolorosa_esp" value="{{ $historia->datos_paciente['facies_dolorosa_esp'] ?? '' }}"></td></tr>
                <tr><td>Ansiosa</td><td><input type="text" name="facies_ansiosa" value="{{ $historia->datos_paciente['facies_ansiosa'] ?? '' }}"></td><td><input type="text" name="facies_ansiosa_esp" value="{{ $historia->datos_paciente['facies_ansiosa_esp'] ?? '' }}"></td></tr>
                <tr><td>Pálida</td><td><input type="text" name="facies_palida" value="{{ $historia->datos_paciente['facies_palida'] ?? '' }}"></td><td><input type="text" name="facies_palida_esp" value="{{ $historia->datos_paciente['facies_palida_esp'] ?? '' }}"></td></tr>
                <tr><td>Cianótica</td><td><input type="text" name="facies_cianotica" value="{{ $historia->datos_paciente['facies_cianotica'] ?? '' }}"></td><td><input type="text" name="facies_cianotica_esp" value="{{ $historia->datos_paciente['facies_cianotica_esp'] ?? '' }}"></td></tr>
                <tr><td>Rubicunda</td><td><input type="text" name="facies_rubicunda" value="{{ $historia->datos_paciente['facies_rubicunda'] ?? '' }}"></td><td><input type="text" name="facies_rubicunda_esp" value="{{ $historia->datos_paciente['facies_rubicunda_esp'] ?? '' }}"></td></tr>
                <tr><td>Ictérica</td><td><input type="text" name="facies_icterica" value="{{ $historia->datos_paciente['facies_icterica'] ?? '' }}"></td><td><input type="text" name="facies_icterica_esp" value="{{ $historia->datos_paciente['facies_icterica_esp'] ?? '' }}"></td></tr>
                <tr><td>Lúpica</td><td><input type="text" name="facies_lupica" value="{{ $historia->datos_paciente['facies_lupica'] ?? '' }}"></td><td><input type="text" name="facies_lupica_esp" value="{{ $historia->datos_paciente['facies_lupica_esp'] ?? '' }}"></td></tr>
                <tr><td>Hipertiroidea</td><td><input type="text" name="facies_hipertiroidea" value="{{ $historia->datos_paciente['facies_hipertiroidea'] ?? '' }}"></td><td><input type="text" name="facies_hipertiroidea_esp" value="{{ $historia->datos_paciente['facies_hipertiroidea_esp'] ?? '' }}"></td></tr>
                <tr><td>Hipotiroidea</td><td><input type="text" name="facies_hipotiroidea" value="{{ $historia->datos_paciente['facies_hipotiroidea'] ?? '' }}"></td><td><input type="text" name="facies_hipotiroidea_esp" value="{{ $historia->datos_paciente['facies_hipotiroidea_esp'] ?? '' }}"></td></tr>
            </table>

            <h2>ACTITUD</h2>
            <table>
                <tr><th>Tipo</th><th></th><th>Especifique</th></tr>
                <tr><td>Neutra</td><td><input type="text" name="actitud_neutra" value="{{ $historia->datos_paciente['actitud_neutra'] ?? '' }}"></td><td><input type="text" name="actitud_neutra_esp" value="{{ $historia->datos_paciente['actitud_neutra_esp'] ?? '' }}"></td></tr>
                <tr><td>Colaboradora</td><td><input type="text" name="actitud_colaboradora" value="{{ $historia->datos_paciente['actitud_colaboradora'] ?? '' }}"></td><td><input type="text" name="actitud_colaboradora_esp" value="{{ $historia->datos_paciente['actitud_colaboradora_esp'] ?? '' }}"></td></tr>
                <tr><td>Pesimista</td><td><input type="text" name="actitud_pesimista" value="{{ $historia->datos_paciente['actitud_pesimista'] ?? '' }}"></td><td><input type="text" name="actitud_pesimista_esp" value="{{ $historia->datos_paciente['actitud_pesimista_esp'] ?? '' }}"></td></tr>
                <tr><td>Agresiva</td><td><input type="text" name="actitud_agresiva" value="{{ $historia->datos_paciente['actitud_agresiva'] ?? '' }}"></td><td><input type="text" name="actitud_agresiva_esp" value="{{ $historia->datos_paciente['actitud_agresiva_esp'] ?? '' }}"></td></tr>
            </table>

            <h2>CIRUGÍA</h2>
            <table>
                <tr><th>Tipo</th><th></th><th>Especifique</th></tr>
                <tr><td>Sitio</td><td><input type="text" name="cirugia_sitio" value="{{ $historia->datos_paciente['cirugia_sitio'] ?? '' }}"></td><td><input type="text" name="cirugia_sitio_esp" value="{{ $historia->datos_paciente['cirugia_sitio_esp'] ?? '' }}"></td></tr>
                <tr><td>Queloide</td><td><input type="text" name="cirugia_queloide" value="{{ $historia->datos_paciente['cirugia_queloide'] ?? '' }}"></td><td><input type="text" name="cirugia_queloide_esp" value="{{ $historia->datos_paciente['cirugia_queloide_esp'] ?? '' }}"></td></tr>
                <tr><td>Retráctil</td><td><input type="text" name="cirugia_retractil" value="{{ $historia->datos_paciente['cirugia_retractil'] ?? '' }}"></td><td><input type="text" name="cirugia_retractil_esp" value="{{ $historia->datos_paciente['cirugia_retractil_esp'] ?? '' }}"></td></tr>
                <tr><td>Abierta</td><td><input type="text" name="cirugia_abierta" value="{{ $historia->datos_paciente['cirugia_abierta'] ?? '' }}"></td><td><input type="text" name="cirugia_abierta_esp" value="{{ $historia->datos_paciente['cirugia_abierta_esp'] ?? '' }}"></td></tr>
                <tr><th>Con adherencia</th><td><input type="text" name="cirugia_adherencia" value="{{ $historia->datos_paciente['cirugia_adherencia'] ?? '' }}"></td><td><input type="text" name="cirugia_adherencia_esp" value="{{ $historia->datos_paciente['cirugia_adherencia_esp'] ?? '' }}"></td></tr>
                <tr><th>Hipertrófica</th><td><input type="text" name="cirugia_hipertrofica" value="{{ $historia->datos_paciente['cirugia_hipertrofica'] ?? '' }}"></td><td><input type="text" name="cirugia_hipertrofica_esp" value="{{ $historia->datos_paciente['cirugia_hipertrofica_esp'] ?? '' }}"></td></tr>
            </table>

            <div class="form-section">
                <div class="section-header">ESCALA DEL DOLOR</div>
                <div class="section-content">
                    <div class="pain-scale">
                        <div class="pain-scale-visual">
                            <div class="pain-number pain-0">0</div>
                            <div class="pain-number pain-1-2">1</div>
                            <div class="pain-number pain-1-2">2</div>
                            <div class="pain-number pain-3-4">3</div>
                            <div class="pain-number pain-3-4">4</div>
                            <div class="pain-number pain-5-6">5</div>
                            <div class="pain-number pain-5-6">6</div>
                            <div class="pain-number pain-7-8">7</div>
                            <div class="pain-number pain-7-8">8</div>
                            <div class="pain-number pain-9-10">9</div>
                            <div class="pain-number pain-9-10">10</div>
                        </div>
                        <div class="pain-labels">
                            <span>Sin dolor</span>
                            <span>Poco dolor</span>
                            <span>Dolor moderado</span>
                            <span>Dolor fuerte</span>
                            <span>Dolor muy fuerte</span>
                            <span>Dolor insoportable</span>
                        </div>
                        <div class="form-group" style="margin-top: 10px;">
                            <label>Segmento evaluado:</label>
                            <input type="text" name="dolor_segmento" class="medium-input" value="{{ $historia->datos_paciente['dolor_segmento'] ?? '' }}">
                            <label style="margin-left: 20px;">Resultado:</label>
                            <input type="text" name="dolor_resultado" class="small-input" value="{{ $historia->datos_paciente['dolor_resultado'] ?? '' }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <div class="section-header">SEMIOLOGÍA DEL DOLOR</div>
                <div class="section-content">
                    <div class="two-column">
                        <div>
                            <div class="form-group">
                                <label>Circunstancias:</label>
                                <input type="text" name="dolor_circunstancias" class="full-width" value="{{ $historia->datos_paciente['dolor_circunstancias'] ?? '' }}">
                            </div>
                            <div class="form-group">
                                <label>Tipo:</label>
                                <input type="text" name="dolor_tipo" class="full-width" value="{{ $historia->datos_paciente['dolor_tipo'] ?? '' }}">
                            </div>
                            <div class="form-group">
                                <label>Antigüedad:</label>
                                <input type="text" name="dolor_antiguedad" class="full-width" value="{{ $historia->datos_paciente['dolor_antiguedad'] ?? '' }}">
                            </div>
                            <div class="form-group">
                                <label>Localización:</label>
                                <input type="text" name="dolor_localizacion" class="full-width" value="{{ $historia->datos_paciente['dolor_localizacion'] ?? '' }}">
                            </div>
                            <div class="form-group">
                                <label>Actividades que le cuentan realizar:</label>
                                <input type="text" name="dolor_actividades" class="full-width" value="{{ $historia->datos_paciente['dolor_actividades'] ?? '' }}">
                            </div>
                        </div>
                        <div>
                            <div class="form-group">
                                <label>Irradiación:</label>
                                <input type="text" name="dolor_irradiacion" class="full-width" value="{{ $historia->datos_paciente['dolor_irradiacion'] ?? '' }}">
                            </div>
                            <div class="form-group">
                                <label>Aumento:</label>
                                <input type="text" name="dolor_aumento" class="full-width" value="{{ $historia->datos_paciente['dolor_aumento'] ?? '' }}">
                            </div>
                            <div class="form-group">
                                <label>Atenuantes:</label>
                                <input type="text" name="dolor_atenuantes" class="full-width" value="{{ $historia->datos_paciente['dolor_atenuantes'] ?? '' }}">
                            </div>
                            <div class="form-group">
                                <label>Duración:</label>
                                <input type="text" name="dolor_duracion" class="full-width" value="{{ $historia->datos_paciente['dolor_duracion'] ?? '' }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

           <div style="margin: 20px 0; text-align: center;">
    <button type="button" id="btnGuardarCompleto" class="btn btn-primary">Guardar Completo</button>

    </form>
    

    <script>
        document.getElementById('btnGuardarCompleto').addEventListener('click', function() {
            guardarHistoria(true);
        });

        function guardarHistoria(completo = false) {
            const formData = new FormData(document.getElementById('historiaClinicaForm'));
            
            if (completo) {
                formData.append('documento_html', document.documentElement.outerHTML);
            }

            fetch('{{ route("historia.guardar") }}', {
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
                    document.querySelector('.info-box input').value = data.numero_expediente;
                }
            })
            .catch(error => {
                mostrarMensaje('Error al guardar la historia clínica', 'error');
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
    </script>
</body>
</html>