<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class MusculaturaController extends Controller
{
    public function mostrarFormulario()
    {
        return view('historia_clinica.musculatura');
    }

    public function guardar(Request $request)
    {
        try {
            $datosFormulario = $request->except(['_token']);

            $contenidoPdf = $this->generarContenidoPdf($datosFormulario);
            
            $pdf = Pdf::loadView('pdf.musculaturapdf', [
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

            $fileName = 'evaluacion_muscular_' . uniqid() . '.pdf';
            $ruta = 'documentos/' . $fileName;

            Storage::put($ruta, $pdf->output());

            return response()->json([
                'success' => true,
                'ruta' => $ruta,
                'archivo' => $fileName,
                'message' => 'Evaluación muscular guardada correctamente'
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
            <h3 style="margin: 15px 0;">EVALUACIÓN MUSCULAR Y GONIOMÉTRICA</h3>
        </div>';

        // Tabla de escala de fuerza muscular
        $html .= $this->generarTablaEscalaFuerza();

        // Tabla de evaluación muscular
        $html .= $this->generarTablaEvaluacionMuscular($datos);

        // Tabla de evaluación goniométrica
        $html .= $this->generarTablaEvaluacionGoniometrica($datos);

        // Secciones de texto
        $html .= $this->generarSeccionesTexto($datos);

        $html .= '</div>';

        return $html;
    }

    private function generarTablaEscalaFuerza()
    {
        $escalas = [
            ['Grado 5', 'Fuerza muscular normal contra resistencia completa.'],
            ['Grado 4', 'La fuerza muscular está reducida pero la contracción muscular puede realizar un movimiento articular contra resistencia.'],
            ['Grado 3', 'La fuerza muscular está reducida tanto que el movimiento articular sólo puede realizarse contra la gravedad, sin la resistencia del examinador. Por ejemplo, la articulación del codo puede moverse desde extensión completa hasta flexión completa, comenzando con el brazo suspendido al lado del cuerpo.'],
            ['Grado 2', 'Movimiento activo que no puede vencer la fuerza de gravedad. Por ejemplo, el codo puede flexionarse completamente sólo cuando el brazo es mantenido en un plano horizontal.'],
            ['Grado 1', 'Esbozo de contracción muscular.'],
            ['Grado 0', 'Ausencia de contracción muscular.']
        ];

        $html = '<div style="margin-bottom: 20px;">
            <h4 style="background: #f0f0f0; padding: 5px; margin: 0 0 10px 0;">EVALUACIÓN MUSCULAR</h4>
            <p style="font-size: 10px; margin-bottom: 10px; font-style: italic;">La fuerza del paciente está graduada en una escala de 0 a 5</p>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; font-size: 10px;">
                <thead>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: center; width: 15%;">Grado</th>
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: left;">Descripción</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($escalas as $escala) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-weight: bold;">' . $escala[0] . '</td>
                <td style="border: 1px solid #ddd; padding: 5px;">' . $escala[1] . '</td>
            </tr>';
        }

        $html .= '</tbody></table></div>';

        return $html;
    }

    private function generarTablaEvaluacionMuscular($datos)
    {
        $partes = [
            ['M. SUP.', 'msup'],
            ['M. INF.', 'minf'],
            ['TRONCO', 'tronco'],
            ['CUELLO', 'cuello']
        ];

        $html = '<div style="margin-bottom: 20px;">
            <h4 style="background: #f0f0f0; padding: 5px; margin: 0 0 10px 0;">EVALUACIÓN MUSCULAR - RESULTADOS</h4>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                <thead>
                    <tr style="background: #f8f8f8;">
                        <th rowspan="2" style="border: 1px solid #ddd; padding: 8px; text-align: center; width: 120px;">Parte del Cuerpo</th>
                        <th colspan="2" style="border: 1px solid #ddd; padding: 8px; text-align: center;">EVALUACIÓN 1</th>
                        <th colspan="2" style="border: 1px solid #ddd; padding: 8px; text-align: center;">EVALUACIÓN 2</th>
                    </tr>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 8px; text-align: center;">IZQUIERDA</th>
                        <th style="border: 1px solid #ddd; padding: 8px; text-align: center;">DERECHA</th>
                        <th style="border: 1px solid #ddd; padding: 8px; text-align: center;">IZQUIERDA</th>
                        <th style="border: 1px solid #ddd; padding: 8px; text-align: center;">DERECHA</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($partes as $parte) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 8px; font-weight: bold; text-align: center;">' . $parte[0] . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos['muscular_' . $parte[1] . '_izq_eval1'] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos['muscular_' . $parte[1] . '_der_eval1'] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos['muscular_' . $parte[1] . '_izq_eval2'] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos['muscular_' . $parte[1] . '_der_eval2'] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table></div>';

        return $html;
    }

    private function generarTablaEvaluacionGoniometrica($datos)
    {
        $partes = [
            ['M. SUP.', 'msup'],
            ['M. INF.', 'minf'],
            ['TRONCO', 'tronco'],
            ['CUELLO', 'cuello']
        ];

        $html = '<div style="margin-bottom: 20px;">
            <h4 style="background: #f0f0f0; padding: 5px; margin: 0 0 10px 0;">EVALUACIÓN GONIOMÉTRICA - RESULTADOS</h4>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                <thead>
                    <tr style="background: #f8f8f8;">
                        <th rowspan="2" style="border: 1px solid #ddd; padding: 8px; text-align: center; width: 120px;">Parte del Cuerpo</th>
                        <th colspan="2" style="border: 1px solid #ddd; padding: 8px; text-align: center;">EVALUACIÓN 1</th>
                        <th colspan="2" style="border: 1px solid #ddd; padding: 8px; text-align: center;">EVALUACIÓN 2</th>
                    </tr>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 8px; text-align: center;">IZQUIERDA</th>
                        <th style="border: 1px solid #ddd; padding: 8px; text-align: center;">DERECHA</th>
                        <th style="border: 1px solid #ddd; padding: 8px; text-align: center;">IZQUIERDA</th>
                        <th style="border: 1px solid #ddd; padding: 8px; text-align: center;">DERECHA</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($partes as $parte) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 8px; font-weight: bold; text-align: center;">' . $parte[0] . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos['goniometrica_' . $parte[1] . '_izq_eval1'] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos['goniometrica_' . $parte[1] . '_der_eval1'] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos['goniometrica_' . $parte[1] . '_izq_eval2'] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">' . ($datos['goniometrica_' . $parte[1] . '_der_eval2'] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table></div>';

        return $html;
    }

    private function generarSeccionesTexto($datos)
    {
        $secciones = [
            ['NOTA CLÍNICA - VALORACIÓN INICIAL', 'nota_clinica'],
            ['SUBJETIVO', 'subjetivo'],
            ['ANÁLISIS', 'analisis'],
            ['PLAN DE ACCIÓN', 'plan_accion']
        ];

        $html = '';

        foreach ($secciones as $seccion) {
            $html .= '<div style="margin-bottom: 15px;">
                <h4 style="background: #f0f0f0; padding: 5px; margin: 0 0 10px 0;">' . $seccion[0] . '</h4>
                <div style="border: 1px solid #ddd; padding: 10px; min-height: 80px; background: white;">
                    ' . ($datos[$seccion[1]] ?? '') . '
                </div>
            </div>';
        }

        return $html;
    }

    public function descargarPdf($archivo)
    {
        $ruta = 'documentos/' . $archivo;
        
        if (!Storage::exists($ruta)) {
            abort(404, 'El archivo PDF no se encuentra.');
        }

        return Storage::download($ruta, 'evaluacion_muscular_' . $archivo);
    }
}