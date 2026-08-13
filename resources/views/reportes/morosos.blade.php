<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Comerciantes Morosos</title>
    <style>
        body { font-family: DejaVu Sans; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; }
        th { background: #eee; }
        h2 { text-align: center; }
    </style>
</head>
<body>

<h2>COMERCIANTES CON PUESTO SIN PAGO</h2>
<p><strong>Fecha:</strong> {{ $fecha }}</p>

<table>
    <thead>
        <tr>
            <th>Comerciante</th>
            <th>Puesto</th>
        </tr>
    </thead>
    <tbody>
        @foreach($morosos as $puesto)
        <tr>
            <td>{{ $puesto->comerciante->nombres }} {{ $puesto->comerciante->apellidos }}</td>
            <td>{{ $puesto->codigo }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
