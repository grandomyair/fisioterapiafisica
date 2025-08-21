<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Historia Clínica - {{ $numero_expediente }}</title>
    <style>
        html, body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            line-height: 1.2;
            margin: 0;
            padding: 0;
            color: #333;
            page-break-inside: avoid;
        }

        * {
            box-sizing: border-box;
            page-break-inside: avoid !important;
            page-break-before: avoid !important;
            page-break-after: avoid !important;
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 3px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #f5f5f5;
            font-weight: bold;
            text-align: center;
        }

        .header-info {
            text-align: center;
            margin-bottom: 10px;
            padding: 8px;
            border: 1px solid #ddd;
        }

        .section {
            margin-bottom: 10px;
        }

        .two-column {
            display: table;
            width: 100%;
        }

        .two-column > div {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding-right: 8px;
        }

        .pain-scale {
            text-align: center;
            margin: 6px 0;
        }

        p {
            margin: 3px 0;
        }

        .footer {
            position: fixed;
            bottom: 10px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8px;
            color: #666;
        }

        @page {
            size: A4;
            margin: 1cm;
        }
    </style>
</head>
<body>
    <div class="section">
        {!! $contenido !!}
    </div>
</body>
</html>
