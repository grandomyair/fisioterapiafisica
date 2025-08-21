<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class MovilidadController extends Controller
{
    public function mostrarFormulario()
    {
        return view('historia_clinica.mobilidad');
    }

    public function guardar(Request $request)
    {
        try {
            $datosFormulario = $request->except(['_token']);

            $contenidoPdf = $this->generarContenidoPdf($datosFormulario);
            
            $pdf = Pdf::loadView('pdf.mobilidadpdf', [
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

            $fileName = 'evaluacion_movilidad_' . uniqid() . '.pdf';
            $ruta = 'documentos/' . $fileName;

            Storage::put($ruta, $pdf->output());

            return response()->json([
                'success' => true,
                'ruta' => $ruta,
                'archivo' => $fileName,
                'message' => 'Evaluación de movilidad guardada correctamente'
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
        
        $html .= '<div style="text-align: center; margin-bottom: 20px;">
            <h2 style="color: #1976d2; margin: 0;">Clínica Universitaria</h2>
            <h3 style="color: #4caf50; margin: 0;">de Rehabilitación Física</h3>
            <p style="font-size: 10px; margin: 5px 0;">Ciencia, cuidado y movimiento para una vida plena</p>
            <h3 style="margin: 15px 0;">PRUEBA DE ARCOS DE MOVILIDAD</h3>
        </div>';

        if (isset($datos['nombre_paciente']) || isset($datos['terapeuta'])) {
            $html .= '<div style="margin-bottom: 20px; border: 1px solid #ddd; padding: 10px;">
                <h4 style="margin: 0 0 10px 0;">INFORMACIÓN DEL PACIENTE</h4>
                <table style="width: 100%; font-size: 11px;">
                    <tr>
                        <td style="width: 50%;"><strong>Nombre del Paciente:</strong> ' . ($datos['nombre_paciente'] ?? '') . '</td>
                        <td><strong>Terapeuta:</strong> ' . ($datos['terapeuta'] ?? '') . '</td>
                    </tr>
                </table>
            </div>';
        }


        $html .= '<div style="margin-bottom: 20px;">
            <h3 style="background: #f0f0f0; padding: 8px; margin: 0 0 15px 0;">PARA MIEMBROS SUPERIORES</h3>';

        $html .= $this->generarTablaHombro($datos);
        $html .= $this->generarTablaRotacionCodo($datos);
        $html .= $this->generarTablaAntebrazoDesviacion($datos);
        $html .= $this->generarTablaDedos($datos);

        $html .= '</div>';

        $html .= '<div style="margin-bottom: 20px;">
            <h3 style="background: #f0f0f0; padding: 8px; margin: 0 0 15px 0;">PARA MIEMBROS INFERIORES</h3>';

        $html .= $this->generarTablaCadera($datos);
        $html .= $this->generarTablaRodilla($datos);
        $html .= $this->generarTablaFlexion($datos);
        $html .= $this->generarTablaRotacionTobillo($datos);

        $html .= '</div>';

        $html .= '</div>';

        return $html;
    }

    private function generarTablaHombro($datos)
    {
        $html = '<div style="margin-bottom: 15px;">
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                <thead>
                    <tr style="background: #f8f8f8;">
                        <th colspan="2" style="border: 1px solid #ddd; padding: 8px; font-size: 14px;">Hombro</th>
                        <th colspan="2" style="border: 1px solid #ddd; padding: 8px; font-size: 14px;">Hombro</th>
                    </tr>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 5px;">Flexión</th>
                        <th style="border: 1px solid #ddd; padding: 5px;">Extensión</th>
                        <th style="border: 1px solid #ddd; padding: 5px;">ABD</th>
                        <th style="border: 1px solid #ddd; padding: 5px;">ADD</th>
                    </tr>
                </thead>
                <tbody>';

        for ($i = 1; $i <= 4; $i++) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["hombro_flexion_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["hombro_extension_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["hombro_abd_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["hombro_add_$i"] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table>';
        
        // Agregar observaciones si existen
        if (!empty($datos['observaciones_hombro'])) {
            $html .= '<div style="margin-top: 10px; padding: 8px; border: 1px solid #ddd; background: #f9f9f9;">
                <div style="font-weight: bold; margin-bottom: 5px;">Observaciones</div>
                <div style="min-height: 30px; padding: 5px;">' . nl2br(htmlspecialchars($datos['observaciones_hombro'])) . '</div>
            </div>';
        }
        
        $html .= '</div>';

        return $html;
    }

    private function generarTablaRotacionCodo($datos)
    {
        $html = '<div style="margin-bottom: 15px;">
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                <thead>
                    <tr style="background: #f8f8f8;">
                        <th colspan="2" style="border: 1px solid #ddd; padding: 8px; font-size: 14px;">Rotación</th>
                        <th colspan="2" style="border: 1px solid #ddd; padding: 8px; font-size: 14px;">Codo</th>
                    </tr>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 5px;">Externa</th>
                        <th style="border: 1px solid #ddd; padding: 5px;">Interna</th>
                        <th style="border: 1px solid #ddd; padding: 5px;">Flexión</th>
                        <th style="border: 1px solid #ddd; padding: 5px;">Ext.</th>
                    </tr>
                </thead>
                <tbody>';

        for ($i = 1; $i <= 4; $i++) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["rotacion_externa_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["rotacion_interna_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["codo_flexion_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["codo_ext_$i"] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table>';
        
        // Agregar observaciones si existen
        if (!empty($datos['observaciones_rotacion_codo'])) {
            $html .= '<div style="margin-top: 10px; padding: 8px; border: 1px solid #ddd; background: #f9f9f9;">
                <div style="font-weight: bold; margin-bottom: 5px;">Observaciones</div>
                <div style="min-height: 30px; padding: 5px;">' . nl2br(htmlspecialchars($datos['observaciones_rotacion_codo'])) . '</div>
            </div>';
        }
        
        $html .= '</div>';

        return $html;
    }

    private function generarTablaAntebrazoDesviacion($datos)
    {
        $html = '<div style="margin-bottom: 15px;">
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                <thead>
                    <tr style="background: #f8f8f8;">
                        <th colspan="2" style="border: 1px solid #ddd; padding: 8px; font-size: 14px;">Antebrazo</th>
                        <th colspan="2" style="border: 1px solid #ddd; padding: 8px; font-size: 14px;">Desviación</th>
                    </tr>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 5px;">Externa</th>
                        <th style="border: 1px solid #ddd; padding: 5px;">Interna</th>
                        <th style="border: 1px solid #ddd; padding: 5px;">Flexión</th>
                        <th style="border: 1px solid #ddd; padding: 5px;">Ext.</th>
                    </tr>
                </thead>
                <tbody>';

        for ($i = 1; $i <= 4; $i++) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["antebrazo_externa_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["antebrazo_interna_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["desviacion_flexion_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["desviacion_ext_$i"] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table>';
        
        // Agregar observaciones si existen
        if (!empty($datos['observaciones_antebrazo'])) {
            $html .= '<div style="margin-top: 10px; padding: 8px; border: 1px solid #ddd; background: #f9f9f9;">
                <div style="font-weight: bold; margin-bottom: 5px;">Observaciones</div>
                <div style="min-height: 30px; padding: 5px;">' . nl2br(htmlspecialchars($datos['observaciones_antebrazo'])) . '</div>
            </div>';
        }
        
        $html .= '</div>';

        return $html;
    }

    private function generarTablaDedos($datos)
    {
        $dedos = ['indice', 'medio', 'anular', 'menique', 'pulgar'];
        $nombresDedos = ['Índice', 'Medio', 'Anular', 'Meñique', 'Pulgar'];

        $html = '<div style="margin-bottom: 15px;">
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                <thead>
                    <tr style="background: #f8f8f8;">
                        <th colspan="2" style="border: 1px solid #ddd; padding: 8px; font-size: 14px;">Reflexión</th>
                        <th rowspan="2" style="border: 1px solid #ddd; padding: 8px; font-size: 12px;">Ded.<br>Índice</th>
                        <th style="border: 1px solid #ddd; padding: 5px;">MCF</th>
                        <th style="border: 1px solid #ddd; padding: 5px;">IFP</th>
                        <th style="border: 1px solid #ddd; padding: 5px;">IFD</th>
                        <th style="border: 1px solid #ddd; padding: 5px;">ABD</th>
                    </tr>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 5px;">Palmar</th>
                        <th style="border: 1px solid #ddd; padding: 5px;">Dorsal</th>
                        <th style="border: 1px solid #ddd; padding: 5px;"></th>
                        <th style="border: 1px solid #ddd; padding: 5px;"></th>
                        <th style="border: 1px solid #ddd; padding: 5px;"></th>
                        <th style="border: 1px solid #ddd; padding: 5px;"></th>
                    </tr>
                </thead>
                <tbody>';

        for ($i = 1; $i <= 5; $i++) {
            $dedo = $dedos[$i-1] ?? '';
            $nombreDedo = $nombresDedos[$i-1] ?? '';
            
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["reflexion_palmar_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["reflexion_dorsal_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . $nombreDedo . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["{$dedo}_mcf"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["{$dedo}_ifp"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["{$dedo}_ifd"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["{$dedo}_abd"] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table>';
        
        // Agregar observaciones si existen
        if (!empty($datos['observaciones_dedos'])) {
            $html .= '<div style="margin-top: 10px; padding: 8px; border: 1px solid #ddd; background: #f9f9f9;">
                <div style="font-weight: bold; margin-bottom: 5px;">Observaciones</div>
                <div style="min-height: 30px; padding: 5px;">' . nl2br(htmlspecialchars($datos['observaciones_dedos'])) . '</div>
            </div>';
        }
        
        $html .= '</div>';

        return $html;
    }

    private function generarTablaCadera($datos)
    {
        $html = '<div style="margin-bottom: 15px;">
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                <thead>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 8px;">Flexión cadera c/rod. Ext.</th>
                        <th style="border: 1px solid #ddd; padding: 8px;">Extensión de cadera</th>
                    </tr>
                </thead>
                <tbody>';

        for ($i = 1; $i <= 4; $i++) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["flexion_cadera_rod_ext_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["extension_cadera_$i"] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table>';
        
        // Agregar observaciones si existen
        if (!empty($datos['observaciones_cadera_1'])) {
            $html .= '<div style="margin-top: 10px; padding: 8px; border: 1px solid #ddd; background: #f9f9f9;">
                <div style="font-weight: bold; margin-bottom: 5px;">Observaciones</div>
                <div style="min-height: 30px; padding: 5px;">' . nl2br(htmlspecialchars($datos['observaciones_cadera_1'])) . '</div>
            </div>';
        }
        
        $html .= '</div>';

        // Tabla adicional para flexión cadera con rodilla doblada y cadera ABD/ADD
        $html .= '<div style="margin-bottom: 15px;">
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                <thead>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 8px;">Flexión cadera c/rodilla doblada</th>
                        <th colspan="2" style="border: 1px solid #ddd; padding: 8px;">Cadera</th>
                    </tr>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 5px;"></th>
                        <th style="border: 1px solid #ddd; padding: 5px;">ABD.</th>
                        <th style="border: 1px solid #ddd; padding: 5px;">ADD.</th>
                    </tr>
                </thead>
                <tbody>';

        for ($i = 1; $i <= 4; $i++) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["flexion_cadera_rodilla_doblada_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["cadera_abd_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["cadera_add_$i"] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table>';
        
        $html .= '</div>';

        return $html;
    }

    private function generarTablaRodilla($datos)
    {
        $html = '<div style="margin-bottom: 15px;">
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                <thead>
                    <tr style="background: #f8f8f8;">
                        <th colspan="2" style="border: 1px solid #ddd; padding: 8px; font-size: 14px;">Rodilla</th>
                    </tr>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 5px;">Flexionada</th>
                        <th style="border: 1px solid #ddd; padding: 5px;">Extendida</th>
                    </tr>
                </thead>
                <tbody>';

        for ($i = 1; $i <= 4; $i++) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["rodilla_flexionada_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["rodilla_extendida_$i"] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table>';
        
        // Agregar observaciones si existen
        if (!empty($datos['observaciones_cadera_rodilla'])) {
            $html .= '<div style="margin-top: 10px; padding: 8px; border: 1px solid #ddd; background: #f9f9f9;">
                <div style="font-weight: bold; margin-bottom: 5px;">Observaciones</div>
                <div style="min-height: 30px; padding: 5px;">' . nl2br(htmlspecialchars($datos['observaciones_cadera_rodilla'])) . '</div>
            </div>';
        }
        
        $html .= '</div>';

        return $html;
    }

    private function generarTablaFlexion($datos)
    {
        $html = '<div style="margin-bottom: 15px;">
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                <thead>
                    <tr style="background: #f8f8f8;">
                        <th colspan="2" style="border: 1px solid #ddd; padding: 8px; font-size: 14px;">Flexión</th>
                    </tr>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 5px;">PLANT.</th>
                        <th style="border: 1px solid #ddd; padding: 5px;">DORS.</th>
                    </tr>
                </thead>
                <tbody>';

        for ($i = 1; $i <= 4; $i++) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["flexion_plantar_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["flexion_dorsal_$i"] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table>';
        
        // Agregar observaciones si existen
        if (!empty($datos['observaciones_flexion'])) {
            $html .= '<div style="margin-top: 10px; padding: 8px; border: 1px solid #ddd; background: #f9f9f9;">
                <div style="font-weight: bold; margin-bottom: 5px;">Observaciones</div>
                <div style="min-height: 30px; padding: 5px;">' . nl2br(htmlspecialchars($datos['observaciones_flexion'])) . '</div>
            </div>';
        }
        
        $html .= '</div>';

        return $html;
    }

    private function generarTablaRotacionTobillo($datos)
    {
        $html = '<div style="margin-bottom: 15px;">
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                <thead>
                    <tr style="background: #f8f8f8;">
                        <th colspan="2" style="border: 1px solid #ddd; padding: 8px; font-size: 14px;">Rotacion</th>
                        <th colspan="2" style="border: 1px solid #ddd; padding: 8px; font-size: 14px;">Tobillo</th>
                    </tr>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 5px;">EXT.</th>
                        <th style="border: 1px solid #ddd; padding: 5px;">INT.</th>
                        <th style="border: 1px solid #ddd; padding: 5px;">INV.</th>
                        <th style="border: 1px solid #ddd; padding: 5px;">EVE.</th>
                    </tr>
                </thead>
                <tbody>';

        for ($i = 1; $i <= 4; $i++) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["rotacion_ext_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["rotacion_int_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["tobillo_inv_$i"] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos["tobillo_eve_$i"] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table>';
        
        // Agregar observaciones si existen
        if (!empty($datos['observaciones_tobillo'])) {
            $html .= '<div style="margin-top: 10px; padding: 8px; border: 1px solid #ddd; background: #f9f9f9;">
                <div style="font-weight: bold; margin-bottom: 5px;">Observaciones</div>
                <div style="min-height: 30px; padding: 5px;">' . nl2br(htmlspecialchars($datos['observaciones_tobillo'])) . '</div>
            </div>';
        }
        
        $html .= '</div>';

        return $html;
    }

    public function descargarPdf($archivo)
    {
        $ruta = 'documentos/' . $archivo;
        
        if (!Storage::exists($ruta)) {
            abort(404, 'El archivo PDF no se encuentra.');
        }

        return Storage::download($ruta, 'evaluacion_movilidad_' . $archivo);
    }
}