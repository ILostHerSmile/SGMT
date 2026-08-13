<?php

namespace App\Http\Controllers;

use App\Models\Puesto;
use App\Models\Comerciante;
use App\Models\Pago;

class DashboardController extends Controller
{
    public function index()
    {
        // PUESTOS
        $totalPuestos = Puesto::count();
        $puestosDisponibles = Puesto::where('estado', 'DISPONIBLE')->count();
        $puestosOcupados = Puesto::where('estado', 'OCUPADO')->count();
        $puestosClausurados = Puesto::where('estado', 'CLAUSURADO')->count();

        // COMERCIANTES
        $totalComerciantes = Comerciante::count();

        // PAGOS
        $totalPagos = Pago::sum('monto');

        return view('dashboard', compact(
            'totalPuestos',
            'puestosDisponibles',
            'puestosOcupados',
            'puestosClausurados',
            'totalComerciantes',
            'totalPagos'
        ));
    }
}
