<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Boleta {{ $pago->nro_boleta }}</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #000;
        }

        .header {
            width: 100%;
            border-bottom: 2px solid #000;
            margin-bottom: 10px;
        }

        .logo {
            width: 120px;
        }

        .empresa {
            text-align: right;
            font-size: 11px;
        }

        h2 {
            text-align: center;
            margin: 10px 0;
        }

        .info-box {
            border: 1px solid #000;
            padding: 10px;
            margin-bottom: 15px;
        }

        .info-box p {
            margin: 3px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th, table td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }

        table th {
            background: #f0f0f0;
        }

        .total {
            text-align: right;
            font-weight: bold;
            margin-top: 10px;
            font-size: 13px;
        }

        .footer {
            margin-top: 30px;
            font-size: 10px;
            text-align: center;
        }
    </style>
</head>
<body>

    <!-- ENCABEZADO -->
    <table class="header">
        <tr>
            <td>
                <img src="{{ public_path('img/logo.jpeg') }}" class="logo">
            </td>
            <td class="empresa">
                <strong>MERCADO DE ABASTOS – PAMPAS TAYACAJA</strong><br>
                Av. Centenario 450<br>
                Pampas – Tayacaja<br>
                RUC: 20458963214<br>
                Correo: MercadodeAbastosPampasTayacaja@gmail.com
            </td>
        </tr>
    </table>

    <!-- TITULO -->
    <h2>BOLETA ELECTRÓNICA</h2>
    <h3 style="text-align:center;">N° {{ $pago->nro_boleta }}</h3>

    <!-- DATOS -->
    <div class="info-box">
        <p><strong>Comerciante:</strong> {{ $pago->comerciante->nombres }} {{ $pago->comerciante->apellidos }}</p>
        <p><strong>Puesto:</strong> {{ $pago->puesto->codigo }}</p>
        <p><strong>Año:</strong> {{ $pago->anio }}</p>
        <p><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($pago->fecha_pago)->format('d/m/Y H:i') }}</p>
        <p><strong>Cajero:</strong> {{ $pago->user->name }}</p>
    </div>

    <!-- DETALLE -->
    <table>
        <thead>
            <tr>
                <th>Detalle</th>
                <th>Monto (S/)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Pago anual por uso de puesto</td>
                <td>S/ {{ number_format($pago->monto, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="total">
        TOTAL: S/ {{ number_format($pago->monto, 2) }}
    </div>

    <!-- PIE -->
    <div class="footer">
        Documento generado electrónicamente – No requiere firma<br>
        Sistema de Gestión del Mercado de Tayacaja (SGMT)
    </div>

</body>
</html>
