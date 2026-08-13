<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Pagos</title>
    <style>
        body { font-family: DejaVu Sans; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; text-align: center; }
        th { background: #eee; }
        h2 { text-align: center; }
    </style>
</head>
<body>

<h2>REPORTE GENERAL DE PAGOS</h2>
<p><strong>Fecha de emisión:</strong> {{ $fecha }}</p>

<table>
    <thead>
        <tr>
            <th>Comerciante</th>
            <th>Puesto</th>
            <th>Año</th>
            <th>Monto (S/)</th>
            <th>Fecha Pago</th>
        </tr>
    </thead>
    <tbody>
        @foreach($pagos as $pago)
        <tr>
            <td>{{ $pago->comerciante->nombres }} {{ $pago->comerciante->apellidos }}</td>
            <td>{{ $pago->puesto->codigo }}</td>
            <td>{{ $pago->anio }}</td>
            <td>S/ {{ number_format($pago->monto, 2) }}</td>
            <td>{{ \Carbon\Carbon::parse($pago->fecha_pago)->format('d/m/Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<p style="text-align:right; margin-top:10px;">
    <strong>Total Recaudado: S/ {{ number_format($total, 2) }}</strong>
</p>

</body>
</html>
