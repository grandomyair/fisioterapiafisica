<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HistoriaClinicaFisioterapiaController extends Controller
{
    public function create()
{
    return view('historia_clinica.create');
}

public function store(Request $request)
{
    $data = $request->validate([
    'nombre_completo' => 'required',
    'sexo' => 'required',
    'ocupacion' => 'nullable',
    'edad' => 'nullable|integer',
    'escolaridad' => 'nullable',
    'estado_civil' => 'nullable',
    'domicilio' => 'nullable',
    'telefono' => 'nullable',
    'telefono_emergencia' => 'nullable',
    'tipo_sangre' => 'nullable',
    'peso' => 'nullable|numeric',
    'estatura' => 'nullable|numeric',
    'imc' => 'nullable|numeric',
    'ta' => 'nullable',
    'temperatura' => 'nullable|numeric',
    'fc' => 'nullable|integer',
    'fr' => 'nullable|integer',
    'motivo_consulta' => 'nullable',
    'terapeuta' => 'nullable',
    'tratamientos_previos' => 'nullable',
    
    // Antecedentes patológicos
    'diabetes' => 'nullable|boolean',
    'diabetes_descripcion' => 'nullable|string',
    'alergia' => 'nullable|boolean',
    'alergia_descripcion' => 'nullable|string',
    'hta' => 'nullable|boolean',
    'hta_descripcion' => 'nullable|string',
    'cancer' => 'nullable|boolean',
    'cancer_descripcion' => 'nullable|string',
    'reumatica' => 'nullable|boolean',
    'reumatica_descripcion' => 'nullable|string',
    'cardiopatia' => 'nullable|boolean',
    'cardiopatia_descripcion' => 'nullable|string',
    'respiratoria' => 'nullable|boolean',
    'respiratoria_descripcion' => 'nullable|string',
    'accidente' => 'nullable|boolean',
    'accidente_descripcion' => 'nullable|string',
    'neurologica' => 'nullable|boolean',
    'neurologica_descripcion' => 'nullable|string',
    'convulsion' => 'nullable|boolean',
    'convulsion_descripcion' => 'nullable|string',
    'cirugia' => 'nullable|boolean',
    'cirugia_descripcion' => 'nullable|string',
    'traumatismo' => 'nullable|boolean',
    'traumatismo_descripcion' => 'nullable|string',

    // Otros campos
    'habitos_salud' => 'nullable|string',
    'antecedentes_gineco' => 'nullable|string',
    'marcha' => 'nullable|string',
    'movilidad' => 'nullable|string',
    'facies' => 'nullable|string',
    'actitud' => 'nullable|string',
    'actitud_descripcion' => 'nullable|string',
]);


    HistoriaClinicaFisioterapia::create($data);

    return redirect()->back()->with('success', 'Historia clínica guardada correctamente.');
}

public function guardar(Request $request)
    {
        try {
            $expediente = $request->input('expediente');

            if ($expediente) {
                $historia = HistoriaClinica::find($expediente);
                if (!$historia) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Historia clínica no encontrada'
                    ], 404);
                }
            } else {
                $historia = new HistoriaClinica();
                $historia->fecha_inicio = Carbon::now();
            }

            // Extraer todos los datos del formulario excepto campos especiales
            $datosFormulario = $request->except(['_token', 'documento_html', 'expediente']);

            // Guardar datos en el modelo
            $historia->datos_paciente = $datosFormulario;
            $historia->nombre_paciente = $request->input('nombre_completo', 'Sin nombre');
            $historia->terapeuta = $request->input('terapeuta');

            // Generar PDF si se solicita guardar completo
            if ($request->has('documento_html')) {
                // En lugar de procesar el HTML completo, vamos a generar el contenido desde los datos
                $contenidoPdf = $this->generarContenidoPdf($datosFormulario, $historia);
                
                $pdf = Pdf::loadView('pdf.historia', [
    'numero_expediente' => $historia->numero_expediente ?? str_pad($historia->expediente ?? 'TEMP', 6, '0', STR_PAD_LEFT),
    'nombre_paciente' => $historia->nombre_paciente,
    'terapeuta' => $historia->terapeuta,
    'fecha' => Carbon::now()->format('d/m/Y H:i'),
    'contenido' => $contenidoPdf
])
->setPaper('A4', 'portrait')
->setOptions([
    'dpi' => 100, // Menor DPI = más compacto
    'defaultFont' => 'DejaVu Sans',
    'isHtml5ParserEnabled' => true,
    'isRemoteEnabled' => true
]);


                $fileName = 'historia_' . uniqid() . '.pdf';
                $ruta = 'documentos/' . $fileName;

                Storage::put($ruta, $pdf->output());

                $historia->documento = $ruta;
                $historia->fecha_termino = Carbon::now();
            }

            $historia->save();

            return response()->json([
                'success' => true,
                'expediente' => $historia->expediente,
                'numero_expediente' => $historia->numero_expediente,
                'fecha_inicio' => $historia->fecha_inicio?->format('d/m/Y H:i'),
                'fecha_termino' => $historia->fecha_termino?->format('d/m/Y H:i'),
                'message' => 'Historia clínica guardada correctamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage()
            ], 500);
        }
    }

    // Método para generar el contenido del PDF desde los datos
    private function generarContenidoPdf($datos, $historia)
    {
        $html = '<div style="font-family: Arial, sans-serif; font-size: 12px;">';
        
        // Header con logo y datos básicos
        $html .= '<div style="text-align: center; margin-bottom: 20px;">
            <h2 style="color: #1976d2; margin: 0;">Clínica Universitaria</h2>
            <h3 style="color: #4caf50; margin: 0;">de Rehabilitación Física</h3>
            <p style="font-size: 10px; margin: 5px 0;">Ciencia, cuidado y crecimiento para una vida plena</p>
            <h3 style="margin: 15px 0;">HISTORIA CLÍNICA FISIOTERAPIA</h3>
            <table style="width: 100%; margin: 10px 0;">
                <tr>
                    <td style="text-align: left;"><strong>NO. EXPEDIENTE:</strong> ' . ($historia->numero_expediente ?? 'N/A') . '</td>
                    <td style="text-align: right;"><strong>FECHA Y HORA:</strong> ' . Carbon::now()->format('d/m/Y H:i') . '</td>
                </tr>
            </table>
        </div>';

        // Datos del Paciente
        $html .= '<div style="margin-bottom: 15px;">
            <h4 style="background: #f0f0f0; padding: 5px; margin: 0 0 10px 0;">DATOS DEL PACIENTE</h4>
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 3px;"><strong>Nombre completo:</strong> ' . ($datos['nombre_completo'] ?? '') . '</td>
                    <td style="padding: 3px;"><strong>Sexo:</strong> ' . ($datos['sexo'] ?? '') . '</td>
                </tr>
                <tr>
                    <td style="padding: 3px;"><strong>Ocupación:</strong> ' . ($datos['ocupacion'] ?? '') . '</td>
                    <td style="padding: 3px;"><strong>Edad:</strong> ' . ($datos['edad'] ?? '') . '</td>
                </tr>
                <tr>
                    <td style="padding: 3px;"><strong>Escolaridad:</strong> ' . ($datos['escolaridad'] ?? '') . '</td>
                    <td style="padding: 3px;"><strong>Estado civil:</strong> ' . ($datos['estado_civil'] ?? '') . '</td>
                </tr>
                <tr>
                    <td colspan="2" style="padding: 3px;"><strong>Domicilio:</strong> ' . ($datos['domicilio'] ?? '') . '</td>
                </tr>
                <tr>
                    <td style="padding: 3px;"><strong>Teléfono:</strong> ' . ($datos['telefono'] ?? '') . '</td>
                    <td style="padding: 3px;"><strong>Tel. emergencia:</strong> ' . ($datos['tel_emergencia'] ?? '') . '</td>
                </tr>
                <tr>
                    <td style="padding: 3px;"><strong>Tipo de sangre:</strong> ' . ($datos['tipo_sangre'] ?? '') . '</td>
                    <td></td>
                </tr>
            </table>
        </div>';

        // Exploración Física y Signos Vitales
        $html .= '<div style="margin-bottom: 15px;">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="width: 33%; vertical-align: top; padding-right: 10px;">
                        <h4 style="background: #f0f0f0; padding: 5px; margin: 0 0 10px 0;">EXPLORACIÓN FÍSICA</h4>
                        <p><strong>Peso:</strong> ' . ($datos['peso'] ?? '') . ' kg</p>
                        <p><strong>Estatura:</strong> ' . ($datos['estatura'] ?? '') . ' m</p>
                        <p><strong>IMC:</strong> ' . ($datos['imc'] ?? '') . '</p>
                    </td>
                    <td style="width: 33%; vertical-align: top; padding-right: 10px;">
                        <h4 style="background: #f0f0f0; padding: 5px; margin: 0 0 10px 0;">SIGNOS VITALES</h4>
                        <p><strong>T/A:</strong> ' . ($datos['tension'] ?? '') . '</p>
                        <p><strong>Temperatura:</strong> ' . ($datos['temperatura'] ?? '') . '</p>
                        <p><strong>FC:</strong> ' . ($datos['fc'] ?? '') . '</p>
                        <p><strong>FR:</strong> ' . ($datos['fr'] ?? '') . '</p>
                    </td>
                    <td style="width: 34%; vertical-align: top;">
                        <h4 style="background: #f0f0f0; padding: 5px; margin: 0 0 10px 0;">MOTIVO DE LA CONSULTA</h4>
                        <p>' . ($datos['motivo_consulta'] ?? '') . '</p>
                    </td>
                </tr>
            </table>
        </div>';

        // Terapeuta y Tratamientos Previos
        $html .= '<div style="margin-bottom: 15px;">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="width: 50%; padding-right: 10px; vertical-align: top;">
                        <h4 style="background: #f0f0f0; padding: 5px; margin: 0 0 10px 0;">TERAPEUTA</h4>
                        <p>' . ($datos['terapeuta'] ?? '') . '</p>
                    </td>
                    <td style="width: 50%; vertical-align: top;">
                        <h4 style="background: #f0f0f0; padding: 5px; margin: 0 0 10px 0;">TRATAMIENTOS PREVIOS</h4>
                        <p>' . ($datos['tratamientos_previos'] ?? '') . '</p>
                    </td>
                </tr>
            </table>
        </div>';

        // Antecedentes Patológicos
        $html .= $this->generarTablaAntecedentes($datos);

        // Hábitos de Salud
        $html .= $this->generarTablaHabitos($datos);

        // Antecedentes Gineco-obstétricos
        $html .= $this->generarTablaGineco($datos);

        // Marcha
        $html .= $this->generarTablaMarcha($datos);

        // Movilidad
        $html .= $this->generarTablaMovilidad($datos);

        // Facies
        $html .= $this->generarTablaFacies($datos);

        // Actitud
        $html .= $this->generarTablaActitud($datos);

        // Cirugía
        $html .= $this->generarTablaCirugia($datos);

        // Escala del Dolor
        $html .= $this->generarEscalaDolor($datos);

        // Semiología del Dolor
        $html .= $this->generarSemiologiaDolor($datos);

        $html .= '</div>';

        return $html;
    }

    // Descargar el PDF generado
    public function descargarPdf($expediente)
    {
        $historia = HistoriaClinica::findOrFail($expediente);

        if (!$historia->documento || !Storage::exists($historia->documento)) {
            abort(404, 'El archivo PDF no se encuentra.');
        }

        return Storage::download($historia->documento, 'historia_clinica_' . $historia->numero_expediente . '.pdf');
    }

    private function generarTablaAntecedentes($datos)
    {
        $antecedentes = [
            ['Diabetes', 'diabetes', 'diabetes_esp'],
            ['Alergia', 'alergia', 'alergia_esp'],
            ['HTA', 'hta', 'hta_esp'],
            ['Cáncer', 'cancer', 'cancer_esp'],
            ['Reumática', 'reumatica', 'reumatica_esp'],
            ['Cardiopatía', 'cardiopatia', 'cardiopatia_esp'],
            ['Respiratoria', 'respiratoria', 'respiratoria_esp'],
            ['Accidente', 'accidente', 'accidente_esp'],
            ['Neurológica', 'neurologica', 'neurologica_esp'],
            ['Convulsión', 'convulsion', 'convulsion_esp'],
            ['Cirugía', 'cirugia_ant', 'cirugia_ant_esp'],
            ['Traumatismo', 'traumatismo', 'traumatismo_esp']
        ];

        $html = '<div style="margin-bottom: 15px;">
            <h4 style="background: #f0f0f0; padding: 5px; margin: 0 0 10px 0;">ANTECEDENTES PATOLÓGICOS Y HEREDOFAMILIARES</h4>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                <thead>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: left;">Enfermedad</th>
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: center;">Clasificacion</th>
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: left;">Especifique</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($antecedentes as $antecedente) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 5px;">' . $antecedente[0] . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center;">' . ($datos[$antecedente[1]] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px;">' . ($datos[$antecedente[2]] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table></div>';

        return $html;
    }

    private function generarTablaHabitos($datos)
    {
        $habitos = [
            ['Toxicomanías', 'toxicomanias', 'toxicomanias_esp'],
            ['Automedicación', 'automedicacion', 'automedicacion_esp'],
            ['Trastornos del sueño', 'trastornos_sueno', 'trastornos_sueno_esp'],
            ['Actividad física', 'actividad_fisica', 'actividad_fisica_esp'],
            ['Pasatiempos', 'pasatiempos', 'pasatiempos_esp'],
            ['Inmunizaciones', 'inmunizaciones', 'inmunizaciones_esp']
        ];

        $html = '<div style="margin-bottom: 15px;">
            <h4 style="background: #f0f0f0; padding: 5px; margin: 0 0 10px 0;">HÁBITOS DE SALUD</h4>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                <thead>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: left;">Antecedente</th>
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: center;">Clasificacion</th>
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: left;">Especifique</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($habitos as $habito) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 5px;">' . $habito[0] . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center;">' . ($datos[$habito[1]] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px;">' . ($datos[$habito[2]] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table></div>';

        return $html;
    }

    private function generarTablaGineco($datos)
    {
        $gineco = [
            ['Embarazada', 'embarazada', 'embarazada_esp'],
            ['No. partos', 'num_partos', 'num_partos_esp'],
            ['Abortos', 'abortos', 'abortos_esp']
        ];

        $html = '<div style="margin-bottom: 15px;">
            <h4 style="background: #f0f0f0; padding: 5px; margin: 0 0 10px 0;">MUJER (Antecedentes Gineco-obstétricos)</h4>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                <thead>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: left;">Antecedente</th>
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: center;">Clasificacion</th>
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: left;">Especifique</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($gineco as $item) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 5px;">' . $item[0] . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center;">' . ($datos[$item[1]] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px;">' . ($datos[$item[2]] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table></div>';

        return $html;
    }

    private function generarTablaMarcha($datos)
    {
        $marcha = [
            ['Libre', 'marcha_libre', 'marcha_libre_esp'],
            ['Claudicante', 'marcha_claudicante', 'marcha_claudicante_esp'],
            ['Con ayuda', 'marcha_ayuda', 'marcha_ayuda_esp'],
            ['Espástica', 'marcha_espastica', 'marcha_espastica_esp'],
            ['Atáxica', 'marcha_ataxica', 'marcha_ataxica_esp']
        ];

        $html = '<div style="margin-bottom: 15px;">
            <h4 style="background: #f0f0f0; padding: 5px; margin: 0 0 10px 0;">MARCHA / DEAMBULACIÓN</h4>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                <thead>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: left;">Marcha</th>
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: center;">Clasificacion</th>
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: left;">Especifique</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($marcha as $item) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 5px;">' . $item[0] . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center;">' . ($datos[$item[1]] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px;">' . ($datos[$item[2]] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table></div>';

        return $html;
    }

    private function generarTablaMovilidad($datos)
    {
        $movilidad = [
            ['Independiente', 'movilidad_independiente', 'movilidad_independiente_esp'],
            ['Dependiente', 'movilidad_dependiente', 'movilidad_dependiente_esp'],
            ['Silla de ruedas', 'silla_ruedas', 'silla_ruedas_esp'],
            ['Andadera', 'andadera', 'andadera_esp'],
            ['Muletas o bastón', 'muletas_baston', 'muletas_baston_esp']
        ];

        $html = '<div style="margin-bottom: 15px;">
            <h4 style="background: #f0f0f0; padding: 5px; margin: 0 0 10px 0;">MOVILIDAD / TRASLADOS</h4>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                <thead>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: left;">Tipo</th>
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: center;">Clasificacion</th>
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: left;">Especifique</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($movilidad as $item) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 5px;">' . $item[0] . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center;">' . ($datos[$item[1]] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px;">' . ($datos[$item[2]] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table></div>';

        return $html;
    }

    private function generarTablaFacies($datos)
    {
        $facies = [
            ['Normal', 'facies_normal', 'facies_normal_esp'],
            ['Dolorosa', 'facies_dolorosa', 'facies_dolorosa_esp'],
            ['Ansiosa', 'facies_ansiosa', 'facies_ansiosa_esp'],
            ['Pálida', 'facies_palida', 'facies_palida_esp'],
            ['Cianótica', 'facies_cianotica', 'facies_cianotica_esp'],
            ['Rubicunda', 'facies_rubicunda', 'facies_rubicunda_esp'],
            ['Ictérica', 'facies_icterica', 'facies_icterica_esp'],
            ['Lúpica', 'facies_lupica', 'facies_lupica_esp'],
            ['Hipertiroidea', 'facies_hipertiroidea', 'facies_hipertiroidea_esp'],
            ['Hipotiroidea', 'facies_hipotiroidea', 'facies_hipotiroidea_esp']
        ];

        $html = '<div style="margin-bottom: 15px;">
            <h4 style="background: #f0f0f0; padding: 5px; margin: 0 0 10px 0;">FACIES</h4>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                <thead>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: left;">Tipo</th>
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: center;">Clasificacion</th>
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: left;">Especifique</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($facies as $item) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 5px;">' . $item[0] . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center;">' . ($datos[$item[1]] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px;">' . ($datos[$item[2]] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table></div>';

        return $html;
    }

    private function generarTablaActitud($datos)
    {
        $actitud = [
            ['Neutra', 'actitud_neutra', 'actitud_neutra_esp'],
            ['Colaboradora', 'actitud_colaboradora', 'actitud_colaboradora_esp'],
            ['Pesimista', 'actitud_pesimista', 'actitud_pesimista_esp'],
            ['Agresiva', 'actitud_agresiva', 'actitud_agresiva_esp']
        ];

        $html = '<div style="margin-bottom: 15px;">
            <h4 style="background: #f0f0f0; padding: 5px; margin: 0 0 10px 0;">ACTITUD</h4>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                <thead>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: left;">Tipo</th>
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: center;">Clasificacion</th>
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: left;">Especifique</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($actitud as $item) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 5px;">' . $item[0] . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center;">' . ($datos[$item[1]] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px;">' . ($datos[$item[2]] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table></div>';

        return $html;
    }

    private function generarTablaCirugia($datos)
    {
        $cirugia = [
            ['Sitio', 'cirugia_sitio', 'cirugia_sitio_esp'],
            ['Queloide', 'cirugia_queloide', 'cirugia_queloide_esp'],
            ['Retráctil', 'cirugia_retractil', 'cirugia_retractil_esp'],
            ['Abierta', 'cirugia_abierta', 'cirugia_abierta_esp'],
            ['Con adherencia', 'cirugia_adherencia', 'cirugia_adherencia_esp'],
            ['Hipertrófica', 'cirugia_hipertrofica', 'cirugia_hipertrofica_esp']
        ];

        $html = '<div style="margin-bottom: 15px;">
            <h4 style="background: #f0f0f0; padding: 5px; margin: 0 0 10px 0;">CIRUGÍA</h4>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                <thead>
                    <tr style="background: #f8f8f8;">
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: left;">Tipo</th>
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: center;">Clasificacion</th>
                        <th style="border: 1px solid #ddd; padding: 5px; text-align: left;">Especifique</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($cirugia as $item) {
            $html .= '<tr>
                <td style="border: 1px solid #ddd; padding: 5px;">' . $item[0] . '</td>
                <td style="border: 1px solid #ddd; padding: 5px; text-align: center;">' . ($datos[$item[1]] ?? '') . '</td>
                <td style="border: 1px solid #ddd; padding: 5px;">' . ($datos[$item[2]] ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table></div>';

        return $html;
    }

    private function generarEscalaDolor($datos)
    {
        $html = '<div style="margin-bottom: 15px;">
            <h4 style="background: #f0f0f0; padding: 5px; margin: 0 0 10px 0;">ESCALA DEL DOLOR</h4>
            <div style="text-align: center; margin: 10px 0;">
                <div style="display: inline-block; border: 1px solid #ddd; padding: 10px;">
                    <table style="border-collapse: collapse; margin: 0 auto;">
                        <tr>';
        
        for ($i = 0; $i <= 10; $i++) {
            $color = '#ffffff';
            if ($i <= 2) $color = '#90EE90';
            elseif ($i <= 4) $color = '#FFFF90'; 
            elseif ($i <= 6) $color = '#FFD700'; 
            elseif ($i <= 8) $color = '#FFA500'; 
            else $color = '#FF6B6B';
            
            $html .= '<td style="border: 1px solid #333; padding: 8px; background-color: ' . $color . '; text-align: center; font-weight: bold;">' . $i . '</td>';
        }
        
        $html .= '</tr></table>
                    <div style="margin: 10px 0; font-size: 10px;">
                        <span style="margin-right: 20px;">Sin dolor</span>
                        <span style="margin-right: 20px;">Poco dolor</span>
                        <span style="margin-right: 20px;">Dolor moderado</span>
                        <span style="margin-right: 20px;">Dolor fuerte</span>
                        <span style="margin-right: 20px;">Muy fuerte</span>
                        <span>Insoportable</span>
                    </div>
                </div>
            </div>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                <tr>
                    <td style="border: 1px solid #ddd; padding: 5px; width: 50%;"><strong>Segmento evaluado:</strong> ' . ($datos['dolor_segmento'] ?? '') . '</td>
                    <td style="border: 1px solid #ddd; padding: 5px; width: 50%;"><strong>Resultado:</strong> ' . ($datos['dolor_resultado'] ?? '') . '</td>
                </tr>
            </table>
        </div>';

        return $html;
    }

    private function generarSemiologiaDolor($datos)
    {
        $html = '<div style="margin-bottom: 15px;">
            <h4 style="background: #f0f0f0; padding: 5px; margin: 0 0 10px 0;">SEMIOLOGÍA DEL DOLOR</h4>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                <tr>
                    <td style="border: 1px solid #ddd; padding: 5px; width: 50%; vertical-align: top;">
                        <p><strong>Circunstancias:</strong><br>' . ($datos['dolor_circunstancias'] ?? '') . '</p>
                        <p><strong>Tipo:</strong><br>' . ($datos['dolor_tipo'] ?? '') . '</p>
                        <p><strong>Antigüedad:</strong><br>' . ($datos['dolor_antiguedad'] ?? '') . '</p>
                        <p><strong>Localización:</strong><br>' . ($datos['dolor_localizacion'] ?? '') . '</p>
                        <p><strong>Actividades que le cuestan realizar:</strong><br>' . ($datos['dolor_actividades'] ?? '') . '</p>
                    </td>
                    <td style="border: 1px solid #ddd; padding: 5px; width: 50%; vertical-align: top;">
                        <p><strong>Irradiación:</strong><br>' . ($datos['dolor_irradiacion'] ?? '') . '</p>
                        <p><strong>Aumento:</strong><br>' . ($datos['dolor_aumento'] ?? '') . '</p>
                        <p><strong>Atenuantes:</strong><br>' . ($datos['dolor_atenuantes'] ?? '') . '</p>
                        <p><strong>Duración:</strong><br>' . ($datos['dolor_duracion'] ?? '') . '</p>
                    </td>
                </tr>
            </table>
        </div>';

        return $html;
}
}
