<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class EvaluacionFisicaController extends Controller
{
    public function mostrarFormulario()
    {
        return view('historia_clinica.evaluacionfisica');
    }

    public function guardar(Request $request)
    {
        try {
            $datosFormulario = $request->except(['_token']);

            $contenidoPdf = $this->generarContenidoPdf($datosFormulario);
            
            $pdf = Pdf::loadView('pdf.evaluacionfisicapdf', [
                'fecha' => Carbon::now()->format('d/m/Y H:i'),
                'contenido' => $contenidoPdf,
                'datos' => $datosFormulario
            ])
            ->setPaper('A4', 'portrait')
            ->setOptions([
                'dpi' => 100,
                'defaultFont' => 'DejaVu Sans',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true
            ]);

            $fileName = 'evaluacion_fisica_' . uniqid() . '.pdf';
            $ruta = 'documentos/' . $fileName;

            Storage::put($ruta, $pdf->output());

            return response()->json([
                'success' => true,
                'ruta' => $ruta,
                'archivo' => $fileName,
                'message' => 'Evaluación física guardada correctamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage()
            ], 500);
        }
    }

    private function generarContenidoPdf($datos)
    {
        $html = '<div style="font-family: Arial, sans-serif; font-size: 12px;">';
        
        // Header de la clínica
        $html .= '<div style="text-align: center; margin-bottom: 20px; border-bottom: 2px solid #1976d2; padding-bottom: 10px;">
            <h2 style="color: #1976d2; margin: 0; font-size: 18px;">Clínica Universitaria</h2>
            <h3 style="color: #4caf50; margin: 0; font-size: 16px;">de Rehabilitación Física</h3>
            <p style="font-size: 10px; margin: 5px 0; color: #666;">Ciencia, cuidado y movimiento para una vida plena</p>
            <h3 style="margin: 15px 0; color: #333; font-size: 14px;">EVALUACIÓN FÍSICA DE REHABILITACIÓN</h3>
            <p style="margin: 5px 0; font-size: 10px;">Fecha: ' . Carbon::now()->format('d/m/Y H:i') . '</p>
        </div>';

        // Análisis de la marcha
        $html .= $this->generarAnalisisMarcha($datos);
        
        // Observaciones Generales - después del análisis de marcha
        $html .= $this->generarObservacion($datos, 'observaciones_generales', 'Observaciones Generales');
        
        // Sección de Antebrazo y Desviación
        $html .= $this->generarSeccionAntebrazo($datos);
        
        // Observaciones Antebrazo
        $html .= $this->generarObservacion($datos, 'observaciones_antebrazo', 'Observaciones Antebrazo');
        
        // Sección de Reflexión
        $html .= $this->generarSeccionReflexion($datos);
        
        // Observaciones Reflexión
        $html .= $this->generarObservacion($datos, 'observaciones_reflexion', 'Observaciones Reflexión');
        
        // Pruebas de Movilidad
        $html .= $this->generarPruebasMovilidad($datos);
        
        // Todas las observaciones de movilidad
        $html .= $this->generarObservacion($datos, 'observaciones_movilidad_cadera', 'Observaciones Movilidad Cadera');
        $html .= $this->generarObservacion($datos, 'observaciones_movilidad_rodilla', 'Observaciones Movilidad Rodilla');
        $html .= $this->generarObservacion($datos, 'observaciones_abd_add', 'Observaciones Abducción/Aducción');
        $html .= $this->generarObservacion($datos, 'observaciones_rotacion_tobillo', 'Observaciones Rotación y Tobillo');

        $html .= '</div>';

        return $html;
    }

    private function generarObservacion($datos, $campo, $titulo)
    {
        if (!empty($datos[$campo])) {
            $html = '<div style="margin-bottom: 20px; page-break-inside: avoid;">
                <div style="background: #e8eaf6; padding: 8px; margin: 0 0 10px 0; border-left: 4px solid #3f51b5; font-size: 13px; font-weight: bold;">' . $titulo . '</div>
                <div style="border: 1px solid #ddd; padding: 15px; background: #f9f9f9; font-size: 11px; line-height: 1.6; min-height: 60px;">' . 
                nl2br(htmlspecialchars($datos[$campo])) . '</div>
            </div>';
            return $html;
        }
        return '';
    }

    private function generarAnalisisMarcha($datos)
    {
        $faseApoyo = [
            ['1. Contacto inicial', 'contacto_inicial_si', 'contacto_inicial_no', 'contacto_inicial_esp'],
            ['2. Respuesta a la carga', 'respuesta_carga_si', 'respuesta_carga_no', 'respuesta_carga_esp'],
            ['3. Apoyo medio (fase inicial)', 'apoyo_medio_inicial_si', 'apoyo_medio_inicial_no', 'apoyo_medio_inicial_esp'],
            ['4. Apoyo medio', 'apoyo_medio_si', 'apoyo_medio_no', 'apoyo_medio_esp'],
            ['5. Apoyo medio (fase final)', 'apoyo_medio_final_si', 'apoyo_medio_final_no', 'apoyo_medio_final_esp']
        ];

        $faseBalance = [
            ['6. Apoyo final', 'apoyo_final_si', 'apoyo_final_no', 'apoyo_final_esp'],
            ['7. Pre-balanceo', 'pre_balanceo_si', 'pre_balanceo_no', 'pre_balanceo_esp'],
            ['8. Balanceo inicial', 'balanceo_inicial_si', 'balanceo_inicial_no', 'balanceo_inicial_esp'],
            ['9. Balanceo medio', 'balanceo_medio_si', 'balanceo_medio_no', 'balanceo_medio_esp'],
            ['10. Balanceo final', 'balanceo_final_si', 'balanceo_final_no', 'balanceo_final_esp']
        ];

        $html = '<div style="margin-bottom: 20px; page-break-inside: avoid;">
            <h4 style="background: #e3f2fd; padding: 8px; margin: 0 0 10px 0; border-left: 4px solid #1976d2; font-size: 13px;">ANÁLISIS CUALITATIVO DE LA MARCHA</h4>';

        // Fase de Apoyo
        $html .= '<h5 style="background: #f5f5f5; padding: 5px; margin: 10px 0 5px 0; font-size: 12px;">FASE DE APOYO</h5>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; margin-bottom: 15px;">
                <thead>
                    <tr style="background: #f8f9fa;">
                        <th style="border: 1px solid #ddd; padding: 6px; text-align: left; width: 45%; font-size: 11px;">Estadio</th>
                        <th style="border: 1px solid #ddd; padding: 6px; text-align: center; width: 8%; font-size: 11px;">Sí</th>
                        <th style="border: 1px solid #ddd; padding: 6px; text-align: center; width: 8%; font-size: 11px;">No</th>
                        <th style="border: 1px solid #ddd; padding: 6px; text-align: left; width: 39%; font-size: 11px;">Especifique</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($faseApoyo as $item) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 5px; font-size: 10px;">' . $item[0] . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 12px;">' . (isset($datos[$item[1]]) ? '✓' : '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 12px;">' . (isset($datos[$item[2]]) ? '✓' : '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; font-size: 10px;">' . ($datos[$item[3]] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table>';

        // Fase de Balance
        $html .= '<h5 style="background: #f5f5f5; padding: 5px; margin: 10px 0 5px 0; font-size: 12px;">FASE DE BALANCE</h5>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; margin-bottom: 15px;">
                <thead>
                    <tr style="background: #f8f9fa;">
                        <th style="border: 1px solid #ddd; padding: 6px; text-align: left; width: 45%; font-size: 11px;">Estadio</th>
                        <th style="border: 1px solid #ddd; padding: 6px; text-align: center; width: 8%; font-size: 11px;">Sí</th>
                        <th style="border: 1px solid #ddd; padding: 6px; text-align: center; width: 8%; font-size: 11px;">No</th>
                        <th style="border: 1px solid #ddd; padding: 6px; text-align: left; width: 39%; font-size: 11px;">Especifique</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($faseBalance as $item) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 5px; font-size: 10px;">' . $item[0] . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 12px;">' . (isset($datos[$item[1]]) ? '✓' : '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 12px;">' . (isset($datos[$item[2]]) ? '✓' : '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; font-size: 10px;">' . ($datos[$item[3]] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table></div>';

        return $html;
    }

    private function generarSeccionAntebrazo($datos)
    {
        $html = '<div style="margin-bottom: 20px; page-break-inside: avoid;">
            <h4 style="background: #e8f5e8; padding: 8px; margin: 0 0 10px 0; border-left: 4px solid #4caf50; font-size: 13px;">EVALUACIÓN DE ANTEBRAZO Y DESVIACIÓN</h4>';

        $html .= '<div style="display: table; width: 100%; margin-bottom: 15px;">
            <div style="display: table-cell; width: 48%; vertical-align: top;">
                <h5 style="background: #f5f5f5; padding: 5px; margin: 0 0 5px 0; font-size: 12px;">Antebrazo</h5>
                <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                    <thead>
                        <tr style="background: #f8f9fa;">
                            <th style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 11px;">Externa</th>
                            <th style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 11px;">Interna</th>
                        </tr>
                    </thead>
                    <tbody>';

        for ($i = 1; $i <= 4; $i++) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 10px;">' . ($datos["antebrazo_externa_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 10px;">' . ($datos["antebrazo_interna_$i"] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table>
            </div>
            <div style="display: table-cell; width: 4%;"></div>
            <div style="display: table-cell; width: 48%; vertical-align: top;">
                <h5 style="background: #f5f5f5; padding: 5px; margin: 0 0 5px 0; font-size: 12px;">Desviación</h5>
                <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                    <thead>
                        <tr style="background: #f8f9fa;">
                            <th style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 11px;">Flexión</th>
                            <th style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 11px;">Ext.</th>
                        </tr>
                    </thead>
                    <tbody>';

        for ($i = 1; $i <= 4; $i++) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 10px;">' . ($datos["desviacion_flexion_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 10px;">' . ($datos["desviacion_ext_$i"] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table>
            </div>
        </div></div>';

        return $html;
    }

    private function generarSeccionReflexion($datos)
    {
        $html = '<div style="margin-bottom: 20px; page-break-inside: avoid;">
            <h4 style="background: #fff3e0; padding: 8px; margin: 0 0 10px 0; border-left: 4px solid #ff9800; font-size: 13px;">EVALUACIÓN DE REFLEXIÓN Y DEDOS</h4>';

        $html .= '<div style="display: table; width: 100%; margin-bottom: 15px;">
            <div style="display: table-cell; width: 30%; vertical-align: top;">
                <h5 style="background: #f5f5f5; padding: 5px; margin: 0 0 5px 0; font-size: 12px;">Reflexión</h5>
                <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                    <thead>
                        <tr style="background: #f8f9fa;">
                            <th style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 11px;">Palmar</th>
                            <th style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 11px;">Dorsal</th>
                        </tr>
                    </thead>
                    <tbody>';

        for ($i = 1; $i <= 4; $i++) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 10px;">' . ($datos["reflexion_palmar_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 10px;">' . ($datos["reflexion_dorsal_$i"] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table>
            </div>
            <div style="display: table-cell; width: 5%;"></div>
            <div style="display: table-cell; width: 65%; vertical-align: top;">
                <h5 style="background: #f5f5f5; padding: 5px; margin: 0 0 5px 0; font-size: 12px;">Evaluación de Dedos</h5>
                <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                    <thead>
                        <tr style="background: #f8f9fa;">
                            <th style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 11px;">Dedos</th>
                            <th style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 11px;">MCF</th>
                            <th style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 11px;">IFP</th>
                            <th style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 11px;">IFD</th>
                            <th style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 11px;">ABD</th>
                        </tr>
                    </thead>
                    <tbody>';

        $dedos = [
            ['Índice', 'indice', true, false],
            ['Medio', 'medio', true, true],
            ['Anular', 'anular', true, true],
            ['Meñique', 'menique', true, true],
            ['Pulgar', 'pulgar', false, true]
        ];

        foreach ($dedos as $dedo) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 5px; font-size: 10px;">' . $dedo[0] . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 10px;">' . ($datos["dedo_{$dedo[1]}_mcf"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 10px;">' . ($datos["dedo_{$dedo[1]}_ifp"] ?? '') . '</td>';
                
            if ($dedo[2]) {
                $html .= '<td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 10px;">' . ($datos["dedo_{$dedo[1]}_ifd"] ?? '') . '</td>';
            } else {
                $html .= '<td style="border: 1px solid #ddd; padding: 5px; background: #333;"></td>';
            }
            
            if ($dedo[3]) {
                $html .= '<td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 10px;">' . ($datos["dedo_{$dedo[1]}_abd"] ?? '') . '</td>';
            } else {
                $html .= '<td style="border: 1px solid #ddd; padding: 5px; background: #333;"></td>';
            }
            
            $html .= '</tr>';
        }

        $html .= '</tbody></table>
            </div>
        </div></div>';

        return $html;
    }

    private function generarPruebasMovilidad($datos)
    {
        $html = '<div style="margin-bottom: 20px;">
            <h4 style="background: #f3e5f5; padding: 8px; margin: 0 0 10px 0; border-left: 4px solid #9c27b0; font-size: 13px;">PRUEBA DE ARCOS DE MOVILIDAD PARA MIEMBROS INFERIORES</h4>';

        // Movilidad de cadera - Primera tabla
        $html .= '<h5 style="background: #f5f5f5; padding: 5px; margin: 10px 0 5px 0; font-size: 12px;">MOVILIDAD DE CADERA</h5>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; margin-bottom: 15px;">
                <thead>
                    <tr style="background: #f8f9fa;">
                        <th style="border: 1px solid #ddd; padding: 6px; text-align: center; width: 50%; font-size: 11px;">Flexión cadera c/rod. Ext.</th>
                        <th style="border: 1px solid #ddd; padding: 6px; text-align: center; width: 50%; font-size: 11px;">Extensión de cadera</th>
                    </tr>
                </thead>
                <tbody>';

        for ($i = 1; $i <= 4; $i++) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 10px;">' . ($datos["flexion_cadera_ext_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 10px;">' . ($datos["extension_cadera_$i"] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table>';

        // Movilidad de cadera y rodilla - Segunda tabla
        $html .= '<h5 style="background: #f5f5f5; padding: 5px; margin: 10px 0 5px 0; font-size: 12px;">MOVILIDAD DE CADERA Y RODILLA</h5>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; margin-bottom: 15px;">
                <thead>
                    <tr style="background: #f8f9fa;">
                        <th style="border: 1px solid #ddd; padding: 6px; text-align: center; width: 33%; font-size: 11px;">Flexión cadera c/rodilla doblada</th>
                        <th style="border: 1px solid #ddd; padding: 6px; text-align: center; width: 33%; font-size: 11px;">Rodilla Flexionada</th>
                        <th style="border: 1px solid #ddd; padding: 6px; text-align: center; width: 34%; font-size: 11px;">Rodilla Extendida</th>
                    </tr>
                </thead>
                <tbody>';

        for ($i = 1; $i <= 4; $i++) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 10px;">' . ($datos["flexion_cadera_doblada_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 10px;">' . ($datos["rodilla_flexionada_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 10px;">' . ($datos["rodilla_extendida_$i"] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table>';

        // Abducción, Aducción y Flexión plantar/dorsal
        $html .= '<h5 style="background: #f5f5f5; padding: 5px; margin: 10px 0 5px 0; font-size: 12px;">ABDUCCIÓN, ADUCCIÓN Y FLEXIÓN</h5>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; margin-bottom: 15px;">
                <thead>
                    <tr style="background: #f8f9fa;">
                        <th colspan="2" style="border: 1px solid #ddd; padding: 6px; text-align: center; font-size: 11px;">Cadera</th>
                        <th colspan="2" style="border: 1px solid #ddd; padding: 6px; text-align: center; font-size: 11px;">Flexión</th>
                    </tr>
                    <tr style="background: #f0f0f0;">
                        <th style="border: 1px solid #ddd; padding: 6px; text-align: center; width: 25%; font-size: 11px;">ABD.</th>
                        <th style="border: 1px solid #ddd; padding: 6px; text-align: center; width: 25%; font-size: 11px;">ADD.</th>
                        <th style="border: 1px solid #ddd; padding: 6px; text-align: center; width: 25%; font-size: 11px;">PLANT.</th>
                        <th style="border: 1px solid #ddd; padding: 6px; text-align: center; width: 25%; font-size: 11px;">DORS.</th>
                    </tr>
                </thead>
                <tbody>';

        for ($i = 1; $i <= 4; $i++) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 10px;">' . ($datos["abd_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 10px;">' . ($datos["add_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 10px;">' . ($datos["plant_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 10px;">' . ($datos["dors_$i"] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table>';

        // Rotación y Tobillo
        $html .= '<h5 style="background: #f5f5f5; padding: 5px; margin: 10px 0 5px 0; font-size: 12px;">ROTACIÓN Y TOBILLO</h5>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; margin-bottom: 15px;">
                <thead>
                    <tr style="background: #f8f9fa;">
                        <th colspan="2" style="border: 1px solid #ddd; padding: 6px; text-align: center; font-size: 11px;">Rotación</th>
                        <th colspan="2" style="border: 1px solid #ddd; padding: 6px; text-align: center; font-size: 11px;">Tobillo</th>
                    </tr>
                    <tr style="background: #f0f0f0;">
                        <th style="border: 1px solid #ddd; padding: 6px; text-align: center; width: 25%; font-size: 11px;">EXT.</th>
                        <th style="border: 1px solid #ddd; padding: 6px; text-align: center; width: 25%; font-size: 11px;">INT.</th>
                        <th style="border: 1px solid #ddd; padding: 6px; text-align: center; width: 25%; font-size: 11px;">INV.</th>
                        <th style="border: 1px solid #ddd; padding: 6px; text-align: center; width: 25%; font-size: 11px;">EVE.</th>
                    </tr>
                </thead>
                <tbody>';

        for ($i = 1; $i <= 4; $i++) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 10px;">' . ($datos["rotacion_ext_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 10px;">' . ($datos["rotacion_int_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 10px;">' . ($datos["tobillo_inv_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-size: 10px;">' . ($datos["tobillo_eve_$i"] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table></div>';

        return $html;
    }

    public function descargarPdf($archivo)
    {
        $ruta = 'documentos/' . $archivo;
        
        if (!Storage::exists($ruta)) {
            abort(404, 'El archivo PDF no se encuentra.');
        }

        return Storage::download($ruta, 'evaluacion_fisica_' . $archivo);
    }
}