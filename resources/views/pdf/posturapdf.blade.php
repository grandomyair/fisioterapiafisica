<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evaluación de Postura</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            color: #333;
            margin: 0;
            padding: 20px;
        }

        h1, h2, h3, h4 {
            margin: 8px 0 4px 0;
            color: #2c5aa0;
        }

        h1 {
            font-size: 16px;
            text-align: center;
            border-bottom: 1px solid #2c5aa0;
            padding-bottom: 3px;
        }

        h2 {
            font-size: 13px;
            background-color: #f0f0f0;
            padding: 4px;
            border-left: 3px solid #2c5aa0;
        }

        h3 {
            font-size: 12px;
        }

        h4 {
            font-size: 11px;
            background-color: #f8f8f8;
            padding: 2px 4px;
            margin: 6px 0 4px 0;
        }

        .section {
            margin-bottom: 15px;
        }

        .section table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        table, th, td {
            border: 1px solid #ccc;
        }

        th, td {
            padding: 5px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #f5f5f5;
        }

        p {
            margin: 4px 0;
        }

        .two-column {
            display: flex;
            gap: 20px;
        }

        .two-column > div {
            flex: 1;
        }

        .footer {
            text-align: center;
            font-size: 9px;
            color: #888;
            margin-top: 20px;
            border-top: 1px solid #ccc;
            padding-top: 5px;
        }

        .box {
            border: 1px solid #ccc;
            padding: 8px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <h1>Evaluación de Postura</h1>

    <div class="section">
        {!! $contenido !!}
    </div>

</body>
</html>
