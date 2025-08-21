<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/clinica.css')
</head>
<body>
    <form action="{{ route('historia.store') }}" method="POST">
        @csrf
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
    <div>{{ session('nuevo_expediente') ?? 'Se generará al guardar' }}</div>
</div>
<div class="info-box">
    <strong>FECHA Y HORA</strong>
    <div>{{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</div>
</div>
<div class="info-box">
    <strong>FECHA DE TÉRMINO</strong>
    <div>{{ session('fecha_termino') ?? 'Se generará al guardar' }}</div>
</div>

                </div>
                
            </div>
            
            {{-- Botón para volver al menú --}}
        <div class="flex justify-end mb-4">
            <a href="{{ route('dashboard') }}"
               class="menu-button">
                Menú Principal
            </a>
        </div>

            <div class="form-section">
                <div class="section-header">DATOS DEL PACIENTE</div>
                <div class="section-content">
                    <div class="form-row">
                        <div class="form-group" style="flex: 2;">
                            <label>Nombre completo:</label>
                            <input type="text" name="nombre_completo" class="full-width">
                        </div>
                        <div class="form-group">
                            <label>Sexo:</label>
                            <input type="text" name="sexo" class="small-input">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Ocupación:</label>
                            <input type="text" name="ocupacion" class="large-input">
                        </div>
                        <div class="form-group">
                            <label>Edad:</label>
                            <input type="text" name="edad" class="small-input">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Escolaridad:</label>
                            <input type="text" name="escolaridad" class="medium-input">
                        </div>
                        <div class="form-group">
                            <label>Estado civil:</label>
                            <input type="text" name="estado_civil" class="medium-input">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group" style="flex: 1;">
                            <label>Domicilio:</label>
                            <input type="text" name="domicilio" class="full-width">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Teléfono:</label>
                            <input type="text" name="telefono" class="medium-input">
                        </div>
                        <div class="form-group">
                            <label>Tel. de emergencia:</label>
                            <input type="text" name="telefono_emergencia" class="medium-input">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Tipo de sangre:</label>
                            <input type="text" name="tipo_sangre" class="small-input">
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
                            <input type="text" name="peso" class="small-input">
                        </div>
                        <div class="form-group">
                            <label>Estatura (m):</label>
                            <input type="text" name="estatura" class="small-input">
                        </div>
                        <div class="form-group">
                            <label>IMC:</label>
                            <input type="text" name="imc"  class="small-input">
                            <label style="margin-left: 10px;">#;DM/DT</label>
                        </div>
                    </div>
                </div>

                <div class="form-section" style="flex: 1;">
                    <div class="section-header">SIGNOS VITALES</div>
                    <div class="section-content">
                        <div class="form-group">
                            <label>T/A:</label>
                            <input type="text" name="ta" class="small-input">
                        </div>
                        <div class="form-group">
                            <label>Temperatura:</label>
                            <input type="text" name="temperatura" class="small-input">
                        </div>
                        <div class="form-group">
                            <label>FC:</label>
                            <input type="text" name="fc" class="small-input">
                        </div>
                        <div class="form-group">
                            <label>FR:</label>
                            <input type="text" name="fr" class="small-input">
                        </div>
                    </div>
                </div>

                <div class="form-section" style="flex: 2;">
                    <div class="section-header">MOTIVO DE LA CONSULTA</div>
                    <div class="section-content">
                        <textarea name="motivo_consulta" placeholder="Describir motivo de consulta..."></textarea>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-section" style="flex: 1;">
                    <div class="section-header">TERAPEUTA</div>
                    <div class="section-content">
                        <input type="text" name="terapeuta" class="full-width">
                    </div>
                </div>

                <div class="form-section" style="flex: 1;">
                    <div class="section-header">TRATAMIENTOS PREVIOS</div>
                    <div class="section-content">
                        <textarea name="tratamientos_previos"></textarea>
                    </div>
                </div>
            </div>
<!------------------------------------------------------------------------------------>

        <div class="form-section">
            <div class="section-header">ANTECEDENTES PATOLÓGICOS Y HEREDOFAMILIARES</div>
            <div class="section-content">
                <div class="three-column">
                    <div>
                        
  <div class="checkbox-group">
    <input type="checkbox" name="diabetes" id="diabetes_check" value="1">
    <label for="diabetes_check">Diabetes</label>
    <input type="text" name="diabetes_descripcion" placeholder="Especifique">
  </div>
  <div class="checkbox-group">
    <input type="checkbox" name="alergia" id="alergia_check" value="1">
    <label for="alergia_check">Alergia</label>
    <input type="text" name="alergia_descripcion" placeholder="Especifique">
  </div>
  <div class="checkbox-group">
    <input type="checkbox" name="hta" id="hta_check" value="1">
    <label for="hta_check">HTA</label>
    <input type="text" name="hta_descripcion" placeholder="Especifique">
  </div>
  <div class="checkbox-group">
    <input type="checkbox" name="cancer" id="cancer_check" value="1">
    <label for="cancer_check">Cáncer</label>
    <input type="text" name="cancer_descripcion" placeholder="Especifique">
  </div>
  <div class="checkbox-group">
    <input type="checkbox" name="reumatica" id="reumatica_check" value="1">
    <label for="reumatica_check">Reumática</label>
    <input type="text" name="reumatica_descripcion" placeholder="Especifique">
  </div>
  <div class="checkbox-group">
    <input type="checkbox" name="cardiopatia" id="cardiopatia_check" value="1">
    <label for="cardiopatia_check">Cardiopatía</label>
    <input type="text" name="cardiopatia_descripcion" placeholder="Especifique">
  </div>
  <div class="checkbox-group">
    <input type="checkbox" name="respiratoria" id="respiratoria_check" value="1">
    <label for="respiratoria_check">Respiratoria</label>
    <input type="text" name="respiratoria_descripcion" placeholder="Especifique">
  </div>
  <div class="checkbox-group">
    <input type="checkbox" name="accidente" id="accidente_check" value="1">
    <label for="accidente_check">Accidente</label>
    <input type="text" name="accidente_descripcion" placeholder="Especifique">
  </div>

                       
                        
                        
                        <div class="checkbox-group">
    <input type="checkbox" name="neurologica" id="neurologica_check" value="1">
    <label for="neurologica_check">Neurológica</label>
    <input type="text" name="neurologica_descripcion" placeholder="Especifique">
</div>

<div class="checkbox-group">
    <input type="checkbox" name="convulsion" id="convulsion_check" value="1">
    <label for="convulsion_check">Convulsión</label>
    <input type="text" name="convulsion_descripcion" placeholder="Especifique">
</div>

<div class="checkbox-group">
    <input type="checkbox" name="cirugia" id="cirugia_check" value="1">
    <label for="cirugia_check">Cirugía</label>
    <input type="text" name="cirugia_descripcion" placeholder="Especifique">
</div>

<div class="checkbox-group">
    <input type="checkbox" name="traumatismo" id="traumatismo_check" value="1">
    <label for="traumatismo_check">Traumatismo</label>
    <input type="text" name="traumatismo_descripcion" placeholder="Especifique">
</div>



<div class="form-row">
    <!-- HÁBITOS DE SALUD -->
    <div class="form-section" style="flex: 1;">
        <div class="section-header">HÁBITOS DE SALUD</div>
        <div class="section-content">
            <div class="two-column">
                <div>
                    <div class="form-group">
                        <label>Antecedente</label>
                        <label style="margin-left: 30px;">Especifique</label>
                    </div>
                    <div class="checkbox-group">
                        <input type="checkbox" name="toxicomanias"id="traumatismo_check" value="1"> 
                        <label>Toxicomanías</label> 
                        <input type="text" name="toxicomanias_detalle" placeholder="Especifique">
                    </div>
                    <div class="checkbox-group">
                        <input type="checkbox" name="automedicacion"> 
                        <label>Automedicación</label> 
                        <input type="text" name="automedicacion_detalle" placeholder="Especifique">
                    </div>
                    <div class="checkbox-group">
                        <input type="checkbox" name="trastornos_sueno"> 
                        <label>Trastornos del sueño</label> 
                        <input type="text" name="trastornos_sueno_detalle" placeholder="Especifique">
                    </div>
                </div>
                <div>
                    <div class="form-group">
                        <label>Antecedente</label>
                        <label style="margin-left: 30px;">Especifique</label>
                    </div>
                    <div class="checkbox-group">
                        <input type="checkbox" name="actividad_fisica"> 
                        <label>Actividad física</label> 
                        <input type="text" name="actividad_fisica_detalle" placeholder="Especifique">
                    </div>
                    <div class="checkbox-group">
                        <input type="checkbox" name="pasatiempos"> 
                        <label>Pasatiempos</label> 
                        <input type="text" name="pasatiempos_detalle" placeholder="Especifique">
                    </div>
                    <div class="checkbox-group">
                        <input type="checkbox" name="inmunizaciones"> 
                        <label>Inmunizaciones</label> 
                        <input type="text" name="inmunizaciones_detalle" placeholder="Especifique">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MUJER (Antecedentes Gineco-obstétricos) -->
    <div class="form-section" style="flex: 1;">
        <div class="section-header">MUJER (Antecedentes Gineco-obstétricos)</div>
        <div class="section-content">
            <div class="form-group">
                <label>Antecedente</label>
                <label style="margin-left: 50px;">Especifique</label>
            </div>
            <div class="checkbox-group">
                <input type="checkbox" name="embarazada"> 
                <label>Embarazada</label> 
                <input type="text" name="embarazada_detalle" placeholder="Especifique">
            </div>
            <div class="checkbox-group">
                <input type="checkbox" name="partos"> 
                <label>No. partos</label> 
                <input type="text" name="partos_detalle" placeholder="Especifique">
            </div>
            <div class="checkbox-group">
                <input type="checkbox" name="abortos"> 
                <label>Abortos</label> 
                <input type="text" name="abortos_detalle" placeholder="Especifique">
            </div>
        </div>
    </div>
</div>


<div class="three-column">
    <div class="form-section">
        <div class="section-header">MARCHA/DEAMBULACIÓN</div>
        <div class="section-content">
            <div class="form-group">
                <label>Marcha</label>
                <label style="margin-left: 50px;">Especifique</label>
            </div>
            <div class="checkbox-group">
                <input type="checkbox" name="marcha_libre" value="1"> <label>Libre</label>
                <input type="text" name="marcha_libre_descripcion" placeholder="Especifique">
            </div>
            <div class="checkbox-group">
                <input type="checkbox" name="marcha_claudicante" value="1"> <label>Claudicante</label>
                <input type="text" name="marcha_claudicante_descripcion" placeholder="Especifique">
            </div>
            <div class="checkbox-group">
                <input type="checkbox" name="marcha_con_ayuda" value="1"> <label>Con ayuda</label>
                <input type="text" name="marcha_con_ayuda_descripcion" placeholder="Especifique">
            </div>
            <div class="checkbox-group">
                <input type="checkbox" name="marcha_espastica" value="1"> <label>Espástica</label>
                <input type="text" name="marcha_espastica_descripcion" placeholder="Especifique">
            </div>
            <div class="checkbox-group">
                <input type="checkbox" name="marcha_ataxica" value="1"> <label>Atáxica</label>
                <input type="text" name="marcha_ataxica_descripcion" placeholder="Especifique">
            </div>
            <div class="checkbox-group">
                <input type="checkbox" name="marcha_otra" value="1"> <label>Otra</label>
                <input type="text" name="marcha_otra_descripcion" placeholder="Especifique">
            </div>
        </div>
    </div>

    <div class="form-section">
        <div class="section-header">MOVILIDAD/TRASLADOS</div>
        <div class="section-content">
            <div class="form-group">
                <label>Tipo</label>
                <label style="margin-left: 50px;">Especifique</label>
            </div>
            <div class="checkbox-group">
                <input type="checkbox" name="movilidad_independiente" value="1"> <label>Independiente</label>
                <input type="text" name="movilidad_independiente_descripcion" placeholder="Especifique">
            </div>
            <div class="checkbox-group">
                <input type="checkbox" name="movilidad_dependiente" value="1"> <label>Dependiente</label>
                <input type="text" name="movilidad_dependiente_descripcion" placeholder="Especifique">
            </div>
            <div class="checkbox-group">
                <input type="checkbox" name="movilidad_silla_ruedas" value="1"> <label>Silla de ruedas</label>
                <input type="text" name="movilidad_silla_ruedas_descripcion" placeholder="Especifique">
            </div>
            <div class="checkbox-group">
                <input type="checkbox" name="movilidad_andadera" value="1"> <label>Andadera</label>
                <input type="text" name="movilidad_andadera_descripcion" placeholder="Especifique">
            </div>
            <div class="checkbox-group">
                <input type="checkbox" name="movilidad_muletas_baston" value="1"> <label>Muletas o bastón</label>
                <input type="text" name="movilidad_muletas_baston_descripcion" placeholder="Especifique">
            </div>
            <div class="checkbox-group">
                <input type="checkbox" name="movilidad_otra" value="1"> <label>Otra</label>
                <input type="text" name="movilidad_otra_descripcion" placeholder="Especifique">
            </div>
        </div>
    </div>
       

            <div class="form-section">
    <div class="section-header">FACIES</div>
    <div class="section-content">
        <div class="form-group">
            <label>Tipos</label>
            <label style="margin-left: 50px;">Especifique</label>
        </div>
        <div class="checkbox-group">
            <input type="checkbox" name="facies_normal" value="1"> <label>Normal</label>
            <input type="text" name="facies_normal_descripcion" placeholder="Especifique">
        </div>
        <div class="checkbox-group">
            <input type="checkbox" name="facies_dolorosa" value="1"> <label>Dolorosa</label>
            <input type="text" name="facies_dolorosa_descripcion" placeholder="Especifique">
        </div>
        <div class="checkbox-group">
            <input type="checkbox" name="facies_ansiosa" value="1"> <label>Ansiosa</label>
            <input type="text" name="facies_ansiosa_descripcion" placeholder="Especifique">
        </div>
        <div class="checkbox-group">
            <input type="checkbox" name="facies_palida" value="1"> <label>Pálida</label>
            <input type="text" name="facies_palida_descripcion" placeholder="Especifique">
        </div>
        <div class="checkbox-group">
            <input type="checkbox" name="facies_cianotica" value="1"> <label>Cianótica</label>
            <input type="text" name="facies_cianotica_descripcion" placeholder="Especifique">
        </div>
        <div class="checkbox-group">
            <input type="checkbox" name="facies_rubicunda" value="1"> <label>Rubicunda</label>
            <input type="text" name="facies_rubicunda_descripcion" placeholder="Especifique">
        </div>
        <div class="checkbox-group">
            <input type="checkbox" name="facies_icterica" value="1"> <label>Ictérica</label>
            <input type="text" name="facies_icterica_descripcion" placeholder="Especifique">
        </div>
        <div class="checkbox-group">
            <input type="checkbox" name="facies_lupica" value="1"> <label>Lúpica</label>
            <input type="text" name="facies_lupica_descripcion" placeholder="Especifique">
        </div>
        <div class="checkbox-group">
            <input type="checkbox" name="facies_hipertiroidea" value="1"> <label>Hipertiroidea</label>
            <input type="text" name="facies_hipertiroidea_descripcion" placeholder="Especifique">
        </div>
        <div class="checkbox-group">
            <input type="checkbox" name="facies_hipotiroidea" value="1"> <label>Hipotiroidea</label>
            <input type="text" name="facies_hipotiroidea_descripcion" placeholder="Especifique">
        </div>
        <div class="checkbox-group">
            <input type="checkbox" name="facies_otra" value="1"> <label>Otra</label>
            <input type="text" name="facies_otra_descripcion" placeholder="Especifique">
        </div>
    </div>
</div>

<div class="form-section" style="flex: 1;">
    <div class="section-header">ACTITUD</div>
    <div class="section-content">
        <div class="form-group">
            <label>Tipos</label>
            <label style="margin-left: 50px;">Especifique</label>
        </div>
        <div class="checkbox-group">
            <input type="checkbox" name="actitud_neutra" value="1"> <label>Neutra</label>
            <input type="text" name="actitud_neutra_descripcion" placeholder="Especifique">
        </div>
        <div class="checkbox-group">
            <input type="checkbox" name="actitud_colaboradora" value="1"> <label>Colaboradora</label>
            <input type="text" name="actitud_colaboradora_descripcion" placeholder="Especifique">
        </div>
        <div class="checkbox-group">
            <input type="checkbox" name="actitud_pesimista" value="1"> <label>Pesimista</label>
            <input type="text" name="actitud_pesimista_descripcion" placeholder="Especifique">
        </div>
        <div class="checkbox-group">
            <input type="checkbox" name="actitud_agresiva" value="1"> <label>Agresiva</label>
            <input type="text" name="actitud_agresiva_descripcion" placeholder="Especifique">
        </div>
        <div class="checkbox-group">
            <input type="checkbox" name="actitud_otra" value="1"> <label>Otra</label>
            <input type="text" name="actitud_otra_descripcion" placeholder="Especifique">
        </div>
    </div>
</div>


           <div class="form-section" style="flex: 1;">
    <div class="section-header">CIRUGÍA</div>
    <div class="section-content">
        <div class="form-group">
            <label for="cirugia_sitio">Sitio</label>
            <input type="text" id="cirugia_sitio" name="cirugia_sitio" class="form-control">
        </div>
        <div class="form-group">
            <label for="cirugia_queloide">Queloide</label>
            <input type="text" id="cirugia_queloide" name="cirugia_queloide" class="form-control">
        </div>
        <div class="form-group">
            <label for="cirugia_retractil">Retráctil</label>
            <input type="text" id="cirugia_retractil" name="cirugia_retractil" class="form-control">
        </div>
        <div class="form-group">
            <label for="cirugia_abierta">Abierta</label>
            <input type="text" id="cirugia_abierta" name="cirugia_abierta" class="form-control">
        </div>
        <div class="form-group">
            <label for="cirugia_adherencia">Con adherencia</label>
            <input type="text" id="cirugia_adherencia" name="cirugia_adherencia" class="form-control">
        </div>
        <div class="form-group">
            <label for="cirugia_hipertrofica">Hipertrófica</label>
            <input type="text" id="cirugia_hipertrofica" name="cirugia_hipertrofica" class="form-control">
        </div>
    </div>
</div>
</div>


        <div class="form-section">
    <div class="section-header">ESCALA DEL DOLOR</div>
    <div class="section-content">
        <div class="pain-scale">
            <!-- Escala de dolor con radios -->
            <div class="pain-scale-visual">
                <label class="pain-number pain-0">
                    <input type="radio" name="escala_dolor" value="0"> 0
                </label>
                <label class="pain-number pain-1-2">
                    <input type="radio" name="escala_dolor" value="1"> 1
                </label>
                <label class="pain-number pain-1-2">
                    <input type="radio" name="escala_dolor" value="2"> 2
                </label>
                <label class="pain-number pain-3-4">
                    <input type="radio" name="escala_dolor" value="3"> 3
                </label>
                <label class="pain-number pain-3-4">
                    <input type="radio" name="escala_dolor" value="4"> 4
                </label>
                <label class="pain-number pain-5-6">
                    <input type="radio" name="escala_dolor" value="5"> 5
                </label>
                <label class="pain-number pain-5-6">
                    <input type="radio" name="escala_dolor" value="6"> 6
                </label>
                <label class="pain-number pain-7-8">
                    <input type="radio" name="escala_dolor" value="7"> 7
                </label>
                <label class="pain-number pain-7-8">
                    <input type="radio" name="escala_dolor" value="8"> 8
                </label>
                <label class="pain-number pain-9-10">
                    <input type="radio" name="escala_dolor" value="9"> 9
                </label>
                <label class="pain-number pain-9-10">
                    <input type="radio" name="escala_dolor" value="10"> 10
                </label>
            </div>

            <!-- Etiquetas -->
            <div class="pain-labels">
                <span>Sin dolor</span>
                <span>Poco dolor</span>
                <span>Dolor moderado</span>
                <span>Dolor fuerte</span>
                <span>Dolor muy fuerte</span>
                <span>Dolor insoportable</span>
            </div>

            <!-- Segmento y resultado -->
            <div class="form-group" style="margin-top: 10px;">
                <label for="segmento_dolor">Segmento evaluado:</label>
                <input type="text" id="segmento_dolor" name="segmento_dolor" class="medium-input">

                <label style="margin-left: 20px;" for="resultado_dolor">Resultado:</label>
                <input type="text" id="resultado_dolor" name="resultado_dolor" class="small-input">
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
                    <input type="text" class="full-width" name="circunstancias">
                </div>
                <div class="form-group">
                    <label>Tipo:</label>
                    <input type="text" class="full-width" name="tipo_dolor">
                </div>
                <div class="form-group">
                    <label>Antigüedad:</label>
                    <input type="text" class="full-width" name="antiguedad_dolor">
                </div>
                <div class="form-group">
                    <label>Localización:</label>
                    <input type="text" class="full-width" name="localizacion_dolor">
                </div>
                <div class="form-group">
                    <label>Actividades que le cuestan realizar:</label>
                    <input type="text" class="full-width" name="actividades_dolor">
                </div>
            </div>
            <div>
                <div class="form-group">
                    <label>Irradiación:</label>
                    <input type="text" class="full-width" name="irradiacion">
                </div>
                <div class="form-group">
                    <label>Aumento:</label>
                    <input type="text" class="full-width" name="aumento">
                </div>
                <div class="form-group">
                    <label>Atenuantes:</label>
                    <input type="text" class="full-width" name="atenuantes">
                </div>
                <div class="form-group">
                    <label>Duración:</label>
                    <input type="text" class="full-width" name="duracion_dolor">
                </div>
            </div>
        </div>
    </div>
</div>
</div>

    </div>
    <div style="text-align: center; margin: 20px;">
    <button type="submit" style="padding: 10px 20px; font-size: 16px; background-color: #1976d2; color: white; border: none; border-radius: 5px; cursor: pointer;">
        Guardar Historia Clínica
    </button>

</div>

    </form>
</body>
</html>
<style>
    .boton-container {
  flex-basis: 100%;
  margin-top: 20px;
  text-align: center; /* opcional para centrar el botón */
}

.checkbox-container {
    display: grid;
    grid-template-columns: repeat(3, 1fr); /* 3 columnas iguales */
    gap: 20px 30px; /* espacio entre filas y columnas */
  }

  .checkbox-group {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .checkbox-group input[type="text"] {
    flex-grow: 1; /* El campo de texto ocupa el resto del espacio */
    padding: 4px 6px;
  }
</style>