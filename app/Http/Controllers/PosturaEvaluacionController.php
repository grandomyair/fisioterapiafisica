<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Postura;

class PosturaEvaluacionController extends Controller
{
    // Mostrar formulario
    public function create()
    {
        return view('historia_clinica.Postura'); // Cambia según la ruta correcta de tu vista
    }

    public function store(Request $request)
{
    $input = $request->all();

    // Lista de campos booleanos que vienen de checkboxes
    $booleanFields = [
        'postura_ideal',
        'postura_cifotica',
        'postura_espalda_arqueada',
        'postura_militar',
        'postura_aplanada',

        // Vista frontal
        'vista_frontal_inclinacion_lateral_cabeza',
        'vista_frontal_cabeza_rotada',
        'vista_frontal_asimetria_maxilar',
        'vista_frontal_claviculas_asimetricas',
        'vista_frontal_hombro_caido',
        'vista_frontal_hombro_elevado',
        'vista_frontal_cubito_valgo',
        'vista_frontal_cubito_varo',
        'vista_frontal_rotacion_interna_cadera',
        'vista_frontal_rotacion_externa_cadera',
        'vista_frontal_genu_varum',
        'vista_frontal_genu_valgum',
        'vista_frontal_torsion_tibial_interna',
        'vista_frontal_torsion_tibial_externa',
        'vista_frontal_hallux_valgus',
        'vista_frontal_dedos_en_garra',
        'vista_frontal_dedos_en_martillo',

        // Vista lateral
        'vista_lateral_desplazamiento_anterior_cuerpo',
        'vista_lateral_desplazamiento_posterior_cuerpo',
        'vista_lateral_cabeza_adelantada',
        'vista_lateral_cifosis',
        'vista_lateral_pectus_excavatum',
        'vista_lateral_pecho_en_tonel',
        'vista_lateral_pectus_carinatum',
        'vista_lateral_lordosis',
        'vista_lateral_espalda_cifotica',
        'vista_lateral_espalda_plana',
        'vista_lateral_inclinacion_anterior_pelvis_cadera',
        'vista_lateral_inclinacion_posterior_pelvis_cadera',
        'vista_lateral_genu_recurvatum',
        'vista_lateral_rodillas_flexionadas',

        // Vista posterior
        'vista_posterior_cabeza_inclinada',
        'vista_posterior_cabeza_rotada',
        'vista_posterior_hombro_caido',
        'vista_posterior_hombro_elevado',
        'vista_posterior_espalda_plana',
        'vista_posterior_abduccion_escapulas',
        'vista_posterior_aduccion_escapulas',
        'vista_posterior_escapulas_aladas',
        'vista_posterior_curvatura_lateral_columna',
        'vista_posterior_rotacion_interna_cadera_tronco',
        'vista_posterior_rotacion_externa_cadera',
        'vista_posterior_inclinacion_lateral_pelvis',
        'vista_posterior_rotacion_pelvica',
        'vista_posterior_cadera_abducida',
        'vista_posterior_pie_pronado',
        'vista_posterior_pie_supinado',
        'vista_posterior_pie_plano',
        'vista_posterior_pie_cavo',
    ];

    // Convertir checkboxes a booleanos
    foreach ($booleanFields as $field) {
        $input[$field] = $request->has($field);
    }

    // Generar automáticamente los campos "_especificar"
    $especificarFields = array_map(fn($f) => $f.'_especificar', $booleanFields);

    // Validar datos
    $validated = $request->validate(
        array_merge(
            [
                // Campos de texto principales
                'biotipo_ectomorfo' => 'nullable|string|max:255',
                'biotipo_mesomorfo' => 'nullable|string|max:255',
                'biotipo_endomorfo' => 'nullable|string|max:255',
            ],
            // Validación de booleanos
            array_fill_keys($booleanFields, 'boolean'),
            // Validación de campos _especificar
            array_fill_keys($especificarFields, 'nullable|string|max:255')
        )
    );

    // Sobrescribir valores booleanos corregidos
    foreach ($booleanFields as $field) {
        $validated[$field] = $input[$field];
    }

    // Guardar en la base de datos
    Postura::create($validated);

    return redirect()->back()->with('success', 'Evaluación guardada correctamente.');
}


    public function guardar(Request $request)
    {
        try {
            $datosFormulario = $request->except(['_token']);

            $contenidoPdf = $this->generarContenidoPdf($datosFormulario);
            
            // CORRECCIÓN: Cambiar 'posturapdf' por 'pdf.posturapdf' para especificar la carpeta
            $pdf = Pdf::loadView('pdf.posturapdf', [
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

            $fileName = 'evaluacion_postural_' . uniqid() . '.pdf';
            $ruta = 'documentos/' . $fileName;

            Storage::put($ruta, $pdf->output());

            return response()->json([
                'success' => true,
                'ruta' => $ruta,
                'archivo' => $fileName,
                'message' => 'Evaluación postural guardada correctamente'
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
            <p style="font-size: 10px; margin: 5px 0;">Ciencia, cuidado y crecimiento para una vida plena</p>
            <h3 style="margin: 15px 0;">EVALUACIÓN POSTURAL</h3>
        </div>';

        $html .= '<div style="margin-bottom: 20px;">
            <div style="display: table; width: 100%;">
                <div style="display: table-cell; width: 50%; vertical-align: top; padding-right: 10px;">';
        
        $html .= $this->generarTablaPostura($datos);
        
        $html .= '</div>
                <div style="display: table-cell; width: 50%; vertical-align: top; padding-left: 10px;">';
        
        $html .= $this->generarTablaBiotipo($datos);
        
        $html .= '</div>
            </div>
        </div>';

        $html .= $this->generarTablaVistaFrontal($datos);

        $html .= $this->generarTablaVistaLateral($datos);

        $html .= $this->generarTablaVistaPosterior($datos);

        $html .= '</div>';

        return $html;
    }

    private function generarTablaPostura($datos)
    {
        $posturas = [
            ['Ideal', 'postura_ideal', 'postura_ideal_esp'],
            ['Cifotordótica', 'postura_cifotordotica', 'postura_cifotordotica_esp'],
            ['Espalda arqueada', 'postura_espalda_arqueada', 'postura_espalda_arqueada_esp'],
            ['Militar', 'postura_militar', 'postura_militar_esp'],
            ['Aplanada', 'postura_aplanada', 'postura_aplanada_esp']
        ];

        $html = '<h4 style="background: #f0f0f0; padding: 5px; margin: 0 0 10px 0;">POSTURA</h4>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; font-size: 10px;">
                <thead>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 3px; text-align: left;">Tipo</th>
                        <th style="border: 1px solid #ddd; padding: 3px; text-align: center;">Estado</th>
                        <th style="border: 1px solid #ddd; padding: 3px; text-align: left;">Especifique</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($posturas as $postura) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 3px;">' . $postura[0] . '</td>
                <td style="border: 1px solid #ddd; padding: 3px; text-align: center;">' . ($datos[$postura[1]] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 3px;">' . ($datos[$postura[2]] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table>';

        return $html;
    }

    private function generarTablaBiotipo($datos)
    {
        $biotipos = [
            ['Ectomorfo', 'biotipo_ectomorfo', 'biotipo_ectomorfo_esp'],
            ['Mesomorfo', 'biotipo_mesomorfo', 'biotipo_mesomorfo_esp'],
            ['Endomorfo', 'biotipo_endomorfo', 'biotipo_endomorfo_esp']
        ];

        $html = '<h4 style="background: #f0f0f0; padding: 5px; margin: 0 0 10px 0;">BIOTIPO</h4>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; font-size: 10px;">
                <thead>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 3px; text-align: left;">Tipo</th>
                        <th style="border: 1px solid #ddd; padding: 3px; text-align: center;">Estado</th>
                        <th style="border: 1px solid #ddd; padding: 3px; text-align: left;">Especifique</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($biotipos as $biotipo) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 3px;">' . $biotipo[0] . '</td>
                <td style="border: 1px solid #ddd; padding: 3px; text-align: center;">' . ($datos[$biotipo[1]] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 3px;">' . ($datos[$biotipo[2]] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table>';

        return $html;
    }

    private function generarTablaVistaFrontal($datos)
    {
        $vistaFrontal = [
            ['Inclinación lateral de la cabeza', 'frontal_inclinacion_cabeza', 'frontal_inclinacion_cabeza_esp'],
            ['Cabeza rotada', 'frontal_cabeza_rotada', 'frontal_cabeza_rotada_esp'],
            ['Asimetría maxilar', 'frontal_asimetria_maxilar', 'frontal_asimetria_maxilar_esp'],
            ['Clavículas asimétricas', 'frontal_claviculas_asimetricas', 'frontal_claviculas_asimetricas_esp'],
            ['Hombro caído', 'frontal_hombro_caido', 'frontal_hombro_caido_esp'],
            ['Hombro elevado', 'frontal_hombro_elevado', 'frontal_hombro_elevado_esp'],
            ['Cubito valgo', 'frontal_cubito_valgo', 'frontal_cubito_valgo_esp'],
            ['Cubito varo', 'frontal_cubito_varo', 'frontal_cubito_varo_esp'],
            ['Rotación interna de cadera', 'frontal_rotacion_interna_cadera', 'frontal_rotacion_interna_cadera_esp'],
            ['Rotación externa de cadera', 'frontal_rotacion_externa_cadera', 'frontal_rotacion_externa_cadera_esp'],
            ['Genu varum', 'frontal_genu_varum', 'frontal_genu_varum_esp'],
            ['Genu valgum', 'frontal_genu_valgum', 'frontal_genu_valgum_esp'],
            ['Torsión Tibial Interna', 'frontal_torsion_tibial_interna', 'frontal_torsion_tibial_interna_esp'],
            ['Torsión Tibial Externa', 'frontal_torsion_tibial_externa', 'frontal_torsion_tibial_externa_esp'],
            ['Hallux valgus', 'frontal_hallux_valgus', 'frontal_hallux_valgus_esp'],
            ['Dedos en garra', 'frontal_dedos_garra', 'frontal_dedos_garra_esp'],
            ['Dedos en martillo', 'frontal_dedos_martillo', 'frontal_dedos_martillo_esp']
        ];

        $html = '<div style="margin-bottom: 15px;">
            <h4 style="background: #f0f0f0; padding: 5px; margin: 0 0 10px 0;">EVALUACIÓN DE LA POSTURA - VISTA FRONTAL</h4>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                <thead>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: left; width: 40%;">Evaluación</th>
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: center; width: 15%;">Normal</th>
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: left; width: 45%;">Especifique</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($vistaFrontal as $item) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 5px;">' . $item[0] . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center;">' . ($datos[$item[1]] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px;">' . ($datos[$item[2]] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table></div>';

        return $html;
    }

    private function generarTablaVistaLateral($datos)
    {
        $vistaLateral = [
            ['Desplazamiento anterior del cuerpo', 'lateral_desplazamiento_anterior', 'lateral_desplazamiento_anterior_esp'],
            ['Desplazamiento posterior del cuerpo', 'lateral_desplazamiento_posterior', 'lateral_desplazamiento_posterior_esp'],
            ['Cabeza adelantada', 'lateral_cabeza_adelantada', 'lateral_cabeza_adelantada_esp'],
            ['Vértebras torácicas: Cifosis', 'lateral_cifosis', 'lateral_cifosis_esp'],
            ['Vértebras torácicas: Pectus excavatum', 'lateral_pectus_excavatum', 'lateral_pectus_excavatum_esp'],
            ['Pecho en tonel', 'lateral_pecho_tonel', 'lateral_pecho_tonel_esp'],
            ['Pectus carinatum', 'lateral_pectus_carinatum', 'lateral_pectus_carinatum_esp'],
            ['Columna: Lordosis', 'lateral_lordosis', 'lateral_lordosis_esp'],
            ['Espalda Cifótica (columna)', 'lateral_espalda_cifotica', 'lateral_espalda_cifotica_esp'],
            ['Espalda plana (columna)', 'lateral_espalda_plana', 'lateral_espalda_plana_esp'],
            ['Inclinación ant. de pelvis y cadera', 'lateral_inclinacion_anterior_pelvis', 'lateral_inclinacion_anterior_pelvis_esp'],
            ['Inclinación post. de pelvis y cadera', 'lateral_inclinacion_posterior_pelvis', 'lateral_inclinacion_posterior_pelvis_esp'],
            ['Genu recurvatum', 'lateral_genu_recurvatum', 'lateral_genu_recurvatum_esp'],
            ['Rodillas flexionadas', 'lateral_rodillas_flexionadas', 'lateral_rodillas_flexionadas_esp']
        ];

        $html = '<div style="margin-bottom: 15px;">
            <h4 style="background: #f0f0f0; padding: 5px; margin: 0 0 10px 0;">VISTA LATERAL</h4>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                <thead>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: left; width: 40%;">Evaluación</th>
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: center; width: 15%;">Normal</th>
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: left; width: 45%;">Especifique</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($vistaLateral as $item) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 5px;">' . $item[0] . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center;">' . ($datos[$item[1]] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px;">' . ($datos[$item[2]] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table></div>';

        return $html;
    }

    private function generarTablaVistaPosterior($datos)
    {
        $vistaPosterior = [
            ['Cabeza inclinada', 'posterior_cabeza_inclinada', 'posterior_cabeza_inclinada_esp'],
            ['Cabeza rotada', 'posterior_cabeza_rotada', 'posterior_cabeza_rotada_esp'],
            ['Hombro caído', 'posterior_hombro_caido', 'posterior_hombro_caido_esp'],
            ['Hombro elevado', 'posterior_hombro_elevado', 'posterior_hombro_elevado_esp'],
            ['Espalda plana', 'posterior_espalda_plana', 'posterior_espalda_plana_esp'],
            ['Abducción de escapulas', 'posterior_abduccion_escapulas', 'posterior_abduccion_escapulas_esp'],
            ['Aducción de escapulas', 'posterior_aduccion_escapulas', 'posterior_aduccion_escapulas_esp'],
            ['Escapulas aladas', 'posterior_escapulas_aladas', 'posterior_escapulas_aladas_esp'],
            ['Curvatura lateral de columna', 'posterior_curvatura_lateral_columna', 'posterior_curvatura_lateral_columna_esp'],
            ['Rotación interna de cadera (tronco)', 'posterior_rotacion_interna_cadera', 'posterior_rotacion_interna_cadera_esp'],
            ['Rotación externa de cadera', 'posterior_rotacion_externa_cadera', 'posterior_rotacion_externa_cadera_esp'],
            ['Inclinación lateral de la pelvis', 'posterior_inclinacion_lateral_pelvis', 'posterior_inclinacion_lateral_pelvis_esp'],
            ['Rotación pélvica', 'posterior_rotacion_pelvica', 'posterior_rotacion_pelvica_esp'],
            ['Cadera abducida', 'posterior_cadera_abducida', 'posterior_cadera_abducida_esp'],
            ['Pie pronado', 'posterior_pie_pronado', 'posterior_pie_pronado_esp'],
            ['Pie supinado', 'posterior_pie_supinado', 'posterior_pie_supinado_esp'],
            ['Pie plano', 'posterior_pie_plano', 'posterior_pie_plano_esp'],
            ['Pie cavo', 'posterior_pie_cavo', 'posterior_pie_cavo_esp']
        ];

        $html = '<div style="margin-bottom: 15px;">
            <h4 style="background: #f0f0f0; padding: 5px; margin: 0 0 10px 0;">VISTA POSTERIOR</h4>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                <thead>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: left; width: 40%;">Evaluación</th>
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: center; width: 15%;">Normal</th>
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: left; width: 45%;">Especifique</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($vistaPosterior as $item) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 5px;">' . $item[0] . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center;">' . ($datos[$item[1]] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px;">' . ($datos[$item[2]] ?? '') . '</td>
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

        return Storage::download($ruta, 'evaluacion_postural_' . $archivo);
    }
}
