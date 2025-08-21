<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Evaluación Muscular y Goniométrica - Clínica Universitaria</title>
    @vite('resources/css/musculatura.css')
</head>
<body>
    <form id="musculaturaForm">
        @csrf
        <input type="hidden" name="expediente" value="{{ $musculatura->expediente ?? '' }}">
        
        <div class="container">
            <div class="main-content">
                <div class="left-section">
                    <div class="clinic-header">
                        <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjEyMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KICA8IS0tIFBlcnNvbmEgZW4gbW92aW1pZW50byAtLT4KICA8Y2lyY2xlIGN4PSI0NSIgY3k9IjMwIiByPSI4IiBmaWxsPSIjMDA2Njk5IiBzdHJva2U9IiMwMDY2OTkiIHN0cm9rZS13aWR0aD0iMiIvPgogIDxwYXRoIGQ9Ik0zNSA0NUw0NSAzOEw1NSA0NUw0NSA1NUwzNSA0NSIgZmlsbD0iIzAwNjY5OSIvPgogIDxwYXRoIGQ9Ik0yNSA0NUMzMCA0MCA0MCA0NSA0NSA0MEM1MCA0NSA2MCA0MCA2NSA0NSIgc3Ryb2tlPSIjMDA5OTAwIiBzdHJva2Utd2lkdGg9IjMiIGZpbGw9Im5vbmUiLz4KICA8IS0tIFB1bnRvcyBkZSBtb3ZpbWllbnRvIC0tPgogIDxjaXJjbGUgY3g9IjIwIiBjeT0iNDAiIHI9IjIiIGZpbGw9IiMwMDk5MDAiLz4KICA8Y2lyY2xlIGN4PSIxNSIgY3k9IjQ1IiByPSIyIiBmaWxsPSIjMDA5OTAwIi8+CiAgPGNpcmNsZSBjeD0iMTAiIGN5PSI1MCIgcj0iMiIgZmlsbD0iIzAwOTkwMCIvPgogIDx0ZXh0IHg9IjkwIiB5PSIzNSIgZm9udC1mYW1pbHk9IkFyaWFsLCBzYW5zLXNlcmlmIiBmb250LXNpemU9IjI4IiBmb250LXdlaWdodD0iYm9sZCIgZmlsbD0iIzAwNjY5OSI+Q2zDrW5pY2E8L3RleHQ+CiAgPHRleHQgeD0iOTAiIHk9IjU4IiBmb250LWZhbWlseT0iQXJpYWwsIHNhbnMtc2VyaWYiIGZvbnQtc2l6ZT0iMjQiIGZvbnQtd2VpZ2h0PSJib2xkIiBmaWxsPSIjMDA5OTAwIj51bml2ZXJzaXRhcmlhPC90ZXh0PgogIDx0ZXh0IHg9IjkwIiB5PSI3OCIgZm9udC1mYW1pbHk9IkFyaWFsLCBzYW5zLXNlcmlmIiBmb250LXNpemU9IjE2IiBmaWxsPSIjMDA2Njk5Ij5kZSBSZWhhYmlsaXRhY2nDs24gRsOtc2ljYTwvdGV4dD4KICA8dGV4dCB4PSI5MCIgeT0iMTAwIiBmb250LWZhbWlseT0iQXJpYWwsIHNhbnMtc2VyaWYiIGZvbnQtc2l6ZT0iMTIiIGZpbGw9IiM2NjY2NjYiPkNpZW5jaWEsIGN1aWRhZG8geSBtb3ZpbWllbnRvIHBhcmEgdW5hIHZpZGEgcGxlbmE8L3RleHQ+Cjwvc3ZnPg==" alt="Clínica Universitaria de Rehabilitación Física" class="clinic-logo">
                    </div>                    
                    <div class="section">
                        <div class="section-header">EVALUACIÓN MUSCULAR</div>
                        <div class="scale-header">La fuerza del paciente está graduada en una escala de 0 a 5</div>
                        <div class="section-content">
                            <table class="grade-table">
                                <tr>
                                    <td class="grade-number">Grado 5</td>
                                    <td class="grade-description">Fuerza muscular normal contra resistencia completa.</td>
                                </tr>
                                <tr>
                                    <td class="grade-number">Grado 4</td>
                                    <td class="grade-description">La fuerza muscular está reducida pero la contracción muscular puede realizar un movimiento articular contra resistencia.</td>
                                </tr>
                                <tr>
                                    <td class="grade-number">Grado 3</td>
                                    <td class="grade-description">La fuerza muscular está reducida tanto que el movimiento articular sólo puede realizarse contra la gravedad, sin la resistencia del examinador. Por ejemplo, la articulación del codo puede moverse desde extensión completa hasta flexión completa, comenzando con el brazo suspendido al lado del cuerpo.</td>
                                </tr>
                                <tr>
                                    <td class="grade-number">Grado 2</td>
                                    <td class="grade-description">Movimiento activo que no puede vencer la fuerza de gravedad. Por ejemplo, el codo puede flexionarse completamente sólo cuando el brazo es mantenido en un plano horizontal.</td>
                                </tr>
                                <tr>
                                    <td class="grade-number">Grado 1</td>
                                    <td class="grade-description">Esbozo de contracción muscular.</td>
                                </tr>
                                <tr>
                                    <td class="grade-number">Grado 0</td>
                                    <td class="grade-description">Ausencia de contracción muscular.</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <div class="evaluation-section">
                        <table class="evaluation-table">
                            <thead>
                                <tr>
                                    <th rowspan="2" style="width: 120px;"></th>
                                    <th colspan="2">EVALUACIÓN 1</th>
                                    <th colspan="2">EVALUACIÓN 2</th>
                                </tr>
                                <tr>
                                    <th>IZQUIERDA</th>
                                    <th>DERECHA</th>
                                    <th>IZQUIERDA</th>
                                    <th>DERECHA</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="body-part">M. SUP.</td>
                                    <td class="empty-cell">
                                        <input type="text" name="muscular_msup_izq_eval1" class="editable" value="{{ $musculatura->datos_musculatura['muscular_msup_izq_eval1'] ?? '' }}" placeholder="">
                                    </td>
                                    <td class="empty-cell">
                                        <input type="text" name="muscular_msup_der_eval1" class="editable" value="{{ $musculatura->datos_musculatura['muscular_msup_der_eval1'] ?? '' }}" placeholder="">
                                    </td>
                                    <td class="empty-cell">
                                        <input type="text" name="muscular_msup_izq_eval2" class="editable" value="{{ $musculatura->datos_musculatura['muscular_msup_izq_eval2'] ?? '' }}" placeholder="">
                                    </td>
                                    <td class="empty-cell">
                                        <input type="text" name="muscular_msup_der_eval2" class="editable" value="{{ $musculatura->datos_musculatura['muscular_msup_der_eval2'] ?? '' }}" placeholder="">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="body-part">M. INF.</td>
                                    <td class="empty-cell">
                                        <input type="text" name="muscular_minf_izq_eval1" class="editable" value="{{ $musculatura->datos_musculatura['muscular_minf_izq_eval1'] ?? '' }}" placeholder="">
                                    </td>
                                    <td class="empty-cell">
                                        <input type="text" name="muscular_minf_der_eval1" class="editable" value="{{ $musculatura->datos_musculatura['muscular_minf_der_eval1'] ?? '' }}" placeholder="">
                                    </td>
                                    <td class="empty-cell">
                                        <input type="text" name="muscular_minf_izq_eval2" class="editable" value="{{ $musculatura->datos_musculatura['muscular_minf_izq_eval2'] ?? '' }}" placeholder="">
                                    </td>
                                    <td class="empty-cell">
                                        <input type="text" name="muscular_minf_der_eval2" class="editable" value="{{ $musculatura->datos_musculatura['muscular_minf_der_eval2'] ?? '' }}" placeholder="">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="body-part">TRONCO</td>
                                    <td class="empty-cell">
                                        <input type="text" name="muscular_tronco_izq_eval1" class="editable" value="{{ $musculatura->datos_musculatura['muscular_tronco_izq_eval1'] ?? '' }}" placeholder="">
                                    </td>
                                    <td class="empty-cell">
                                        <input type="text" name="muscular_tronco_der_eval1" class="editable" value="{{ $musculatura->datos_musculatura['muscular_tronco_der_eval1'] ?? '' }}" placeholder="">
                                    </td>
                                    <td class="empty-cell">
                                        <input type="text" name="muscular_tronco_izq_eval2" class="editable" value="{{ $musculatura->datos_musculatura['muscular_tronco_izq_eval2'] ?? '' }}" placeholder="">
                                    </td>
                                    <td class="empty-cell">
                                        <input type="text" name="muscular_tronco_der_eval2" class="editable" value="{{ $musculatura->datos_musculatura['muscular_tronco_der_eval2'] ?? '' }}" placeholder="">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="body-part">CUELLO</td>
                                    <td class="empty-cell">
                                        <input type="text" name="muscular_cuello_izq_eval1" class="editable" value="{{ $musculatura->datos_musculatura['muscular_cuello_izq_eval1'] ?? '' }}" placeholder="">
                                    </td>
                                    <td class="empty-cell">
                                        <input type="text" name="muscular_cuello_der_eval1" class="editable" value="{{ $musculatura->datos_musculatura['muscular_cuello_der_eval1'] ?? '' }}" placeholder="">
                                    </td>
                                    <td class="empty-cell">
                                        <input type="text" name="muscular_cuello_izq_eval2" class="editable" value="{{ $musculatura->datos_musculatura['muscular_cuello_izq_eval2'] ?? '' }}" placeholder="">
                                    </td>
                                    <td class="empty-cell">
                                        <input type="text" name="muscular_cuello_der_eval2" class="editable" value="{{ $musculatura->datos_musculatura['muscular_cuello_der_eval2'] ?? '' }}" placeholder="">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="section">
                        <div class="section-header">EVALUACIÓN GONIOMÉTRICA</div>
                        <div class="section-content">
                            <table class="evaluation-table">
                                <thead>
                                    <tr>
                                        <th rowspan="2" style="width: 120px;"></th>
                                        <th colspan="2">EVALUACIÓN 1</th>
                                        <th colspan="2">EVALUACIÓN 2</th>
                                    </tr>
                                    <tr>
                                        <th>IZQUIERDA</th>
                                        <th>DERECHA</th>
                                        <th>IZQUIERDA</th>
                                        <th>DERECHA</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="body-part">M. SUP.</td>
                                        <td class="empty-cell">
                                            <input type="text" name="goniometrica_msup_izq_eval1" class="editable" value="{{ $musculatura->datos_musculatura['goniometrica_msup_izq_eval1'] ?? '' }}" placeholder="">
                                        </td>
                                        <td class="empty-cell">
                                            <input type="text" name="goniometrica_msup_der_eval1" class="editable" value="{{ $musculatura->datos_musculatura['goniometrica_msup_der_eval1'] ?? '' }}" placeholder="">
                                        </td>
                                        <td class="empty-cell">
                                            <input type="text" name="goniometrica_msup_izq_eval2" class="editable" value="{{ $musculatura->datos_musculatura['goniometrica_msup_izq_eval2'] ?? '' }}" placeholder="">
                                        </td>
                                        <td class="empty-cell">
                                            <input type="text" name="goniometrica_msup_der_eval2" class="editable" value="{{ $musculatura->datos_musculatura['goniometrica_msup_der_eval2'] ?? '' }}" placeholder="">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="body-part">M. INF.</td>
                                        <td class="empty-cell">
                                            <input type="text" name="goniometrica_minf_izq_eval1" class="editable" value="{{ $musculatura->datos_musculatura['goniometrica_minf_izq_eval1'] ?? '' }}" placeholder="">
                                        </td>
                                        <td class="empty-cell">
                                            <input type="text" name="goniometrica_minf_der_eval1" class="editable" value="{{ $musculatura->datos_musculatura['goniometrica_minf_der_eval1'] ?? '' }}" placeholder="">
                                        </td>
                                        <td class="empty-cell">
                                            <input type="text" name="goniometrica_minf_izq_eval2" class="editable" value="{{ $musculatura->datos_musculatura['goniometrica_minf_izq_eval2'] ?? '' }}" placeholder="">
                                        </td>
                                        <td class="empty-cell">
                                            <input type="text" name="goniometrica_minf_der_eval2" class="editable" value="{{ $musculatura->datos_musculatura['goniometrica_minf_der_eval2'] ?? '' }}" placeholder="">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="body-part">TRONCO</td>
                                        <td class="empty-cell">
                                            <input type="text" name="goniometrica_tronco_izq_eval1" class="editable" value="{{ $musculatura->datos_musculatura['goniometrica_tronco_izq_eval1'] ?? '' }}" placeholder="">
                                        </td>
                                        <td class="empty-cell">
                                            <input type="text" name="goniometrica_tronco_der_eval1" class="editable" value="{{ $musculatura->datos_musculatura['goniometrica_tronco_der_eval1'] ?? '' }}" placeholder="">
                                        </td>
                                        <td class="empty-cell">
                                            <input type="text" name="goniometrica_tronco_izq_eval2" class="editable" value="{{ $musculatura->datos_musculatura['goniometrica_tronco_izq_eval2'] ?? '' }}" placeholder="">
                                        </td>
                                        <td class="empty-cell">
                                            <input type="text" name="goniometrica_tronco_der_eval2" class="editable" value="{{ $musculatura->datos_musculatura['goniometrica_tronco_der_eval2'] ?? '' }}" placeholder="">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="body-part">CUELLO</td>
                                        <td class="empty-cell">
                                            <input type="text" name="goniometrica_cuello_izq_eval1" class="editable" value="{{ $musculatura->datos_musculatura['goniometrica_cuello_izq_eval1'] ?? '' }}" placeholder="">
                                        </td>
                                        <td class="empty-cell">
                                            <input type="text" name="goniometrica_cuello_der_eval1" class="editable" value="{{ $musculatura->datos_musculatura['goniometrica_cuello_der_eval1'] ?? '' }}" placeholder="">
                                        </td>
                                        <td class="empty-cell">
                                            <input type="text" name="goniometrica_cuello_izq_eval2" class="editable" value="{{ $musculatura->datos_musculatura['goniometrica_cuello_izq_eval2'] ?? '' }}" placeholder="">
                                        </td>
                                        <td class="empty-cell">
                                            <input type="text" name="goniometrica_cuello_der_eval2" class="editable" value="{{ $musculatura->datos_musculatura['goniometrica_cuello_der_eval2'] ?? '' }}" placeholder="">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                                    
                    <div class="text-area-section">
                        <div class="text-area-header">NOTA CLÍNICA - VALORACIÓN INICIAL</div>
                        <textarea name="nota_clinica" class="text-area-content" placeholder="Escriba aquí la nota clínica...">{{ $musculatura->datos_musculatura['nota_clinica'] ?? '' }}</textarea>
                    </div>

                    <div class="text-area-section">
                        <div class="text-area-header">SUBJETIVO</div>
                        <textarea name="subjetivo" class="text-area-content" placeholder="Escriba aquí la información subjetiva...">{{ $musculatura->datos_musculatura['subjetivo'] ?? '' }}</textarea>
                    </div>

                    <div class="text-area-section">
                        <div class="text-area-header">ANÁLISIS</div>
                        <textarea name="analisis" class="text-area-content" placeholder="Escriba aquí el análisis...">{{ $musculatura->datos_musculatura['analisis'] ?? '' }}</textarea>
                    </div>

                    <div class="text-area-section plan-section">
                        <div class="text-area-header">PLAN DE ACCIÓN</div>
                        <textarea name="plan_accion" class="plan-content" placeholder="Escriba aquí el plan de acción...">{{ $musculatura->datos_musculatura['plan_accion'] ?? '' }}</textarea>
                    </div>

                    <div class="clinic-header">
                        <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjEyMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KICA8IS0tIFBlcnNvbmEgZW4gbW92aW1pZW50byAtLT4KICA8Y2lyY2xlIGN4PSI0NSIgY3k9IjMwIiByPSI4IiBmaWxsPSIjMDA2Njk5IiBzdHJva2U9IiMwMDY2OTkiIHN0cm9rZS13aWR0aD0iMiIvPgogIDxwYXRoIGQ9Ik0zNSA0NUw0NSAzOEw1NSA0NUw0NSA1NUwzNSA0NSIgZmlsbD0iIzAwNjY5OSIvPgogIDxwYXRoIGQ9Ik0yNSA0NUMzMCA0MCA0MCA0NSA0NSA0MEM1MCA0NSA2MCA0MCA2NSA0NSIgc3Ryb2tlPSIjMDA5OTAwIiBzdHJva2Utd2lkdGg9IjMiIGZpbGw9Im5vbmUiLz4KICA8IS0tIFB1bnRvcyBkZSBtb3ZpbWllbnRvIC0tPgogIDxjaXJjbGUgY3g9IjIwIiBjeT0iNDAiIHI9IjIiIGZpbGw9IiMwMDk5MDAiLz4KICA8Y2lyY2xlIGN4PSIxNSIgY3k9IjQ1IiByPSIyIiBmaWxsPSIjMDA5OTAwIi8+CiAgPGNpcmNsZSBjeD0iMTAiIGN5PSI1MCIgcj0iMiIgZmlsbD0iIzAwOTkwMCIvPgogIDx0ZXh0IHg9IjkwIiB5PSIzNSIgZm9udC1mYW1pbHk9IkFyaWFsLCBzYW5zLXNlcmlmIiBmb250LXNpemU9IjI4IiBmb250LXdlaWdodD0iYm9sZCIgZmlsbD0iIzAwNjY5OSI+Q2zDrW5pY2E8L3RleHQ+CiAgPHRleHQgeD0iOTAiIHk9IjU4IiBmb250LWZhbWlseT0iQXJpYWwsIHNhbnMtc2VyaWYiIGZvbnQtc2l6ZT0iMjQiIGZvbnQtd2VpZ2h0PSJib2xkIiBmaWxsPSIjMDA5OTAwIj51bml2ZXJzaXRhcmlhPC90ZXh0PgogIDx0ZXh0IHg9IjkwIiB5PSI3OCIgZm9udC1mYW1pbHk9IkFyaWFsLCBzYW5zLXNlcmlmIiBmb250LXNpemU9IjE2IiBmaWxsPSIjMDA2Njk5Ij5kZSBSZWhhYmlsaXRhY2nDs24gRsOtc2ljYTwvdGV4dD4KICA8dGV4dCB4PSI5MCIgeT0iMTAwIiBmb250LWZhbWlseT0iQXJpYWwsIHNhbnMtc2VyaWYiIGZvbnQtc2l6ZT0iMTIiIGZpbGw9IiM2NjY2NjYiPkNpZW5jaWEsIGN1aWRhZG8geSBtb3ZpbWllbnRvIHBhcmEgdW5hIHZpZGEgcGxlbmE8L3RleHQ+Cjwvc3ZnPg==" alt="Clínica Universitaria de Rehabilitación Física" class="clinic-logo">
                    </div>  
                </div>
            </div>
        </div>
        
        <div id="mensaje" style="display: none; margin: 10px 0; padding: 10px; border-radius: 4px;"></div>
        
        <div style="margin: 20px 0; text-align: center;">
            <button type="button" id="btnGuardarMusculatura" class="btn btn-primary">Guardar Evaluación Muscular</button>

        </div>
    </form>

    <script>
        document.getElementById('btnGuardarMusculatura').addEventListener('click', function() {
            guardarMusculatura();
        });

        function guardarMusculatura() {
            const formData = new FormData(document.getElementById('musculaturaForm'));
            
            formData.append('documento_html', document.documentElement.outerHTML);

            fetch('{{ route("musculatura.guardar") }}', {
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
                mostrarMensaje('Error al guardar la evaluación muscular', 'error');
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
            .editable {
                width: 100%;
                border: 1px solid #ddd;
                padding: 4px;
                background: transparent;
                text-align: center;
            }
            .editable:focus {
                outline: none;
                border-color: #007bff;
                background-color: #f8f9fa;
            }
            .text-area-content, .plan-content {
                width: 100%;
                min-height: 80px;
                border: 1px solid #ddd;
                padding: 8px;
                resize: vertical;
                font-family: inherit;
            }
            .text-area-content:focus, .plan-content:focus {
                outline: none;
                border-color: #007bff;
                background-color: #f8f9fa;
            }
            .clinic-header {
                text-align: center;
                margin-bottom: 20px;
            }
            .clinic-logo {
                max-width: 300px;
                height: auto;
            }
            .form-title {
                text-align: center;
                color: #333;
                margin: 20px 0;
                font-size: 24px;
                font-weight: bold;
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>