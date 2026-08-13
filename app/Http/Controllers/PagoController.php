<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Puesto;
use App\Models\Comerciante;
use App\Services\PagoService;
use App\Http\Requests\StorePagoRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

class PagoController extends Controller
{
    protected $pagoService;

    public function __construct(PagoService $pagoService)
    {
        $this->pagoService = $pagoService;
    }

    public function index()
    {
        $pagos = Pago::with(['comerciante', 'puesto'])
            ->orderBy('fecha_pago', 'desc')
            ->paginate(20);

        return view('pagos.index', compact('pagos'));
    }

    public function create()
    {
        $puestos = Puesto::with(['categoria', 'comerciante'])
            ->whereNotNull('comerciante_id')
            ->get();

        return view('pagos.create', compact('puestos'));
    }

    public function store(StorePagoRequest $request)
    {
        try {
            $puesto = Puesto::with(['categoria'])->findOrFail($request->puesto_id);
            $this->pagoService->createPago($puesto, Auth::id());
            return redirect('/pagos')->with('success', 'Pago registrado correctamente');
        } catch (\Exception $e) {
            Log::error('Error al procesar pago: ' . $e->getMessage());
            return back()->with('error', 'Error al procesar el pago.');
        }
    }

    public function kardex($comerciante_id)
    {
        $comerciante = Comerciante::findOrFail($comerciante_id);
        $pagos = Pago::with('puesto')
            ->where('comerciante_id', $comerciante_id)
            ->orderBy('fecha_pago', 'desc')
            ->paginate(20);

        return view('pagos.kardex', compact('comerciante', 'pagos'));
    }

    public function boleta($id)
    {
        $pago = Pago::with(['comerciante', 'puesto', 'user'])->findOrFail($id);
        $pdf = Pdf::loadView('pagos.boleta', compact('pago'));
        return $pdf->stream('boleta_' . $pago->nro_boleta . '.pdf');
    }

    public function reportePagos()
    {
        $pagos = Pago::with(['comerciante', 'puesto'])
            ->orderBy('fecha_pago', 'asc')
            ->get();

        $total = $pagos->sum('monto');
        $fecha = Carbon::now()->format('d/m/Y H:i');

        $pdf = Pdf::loadView('reportes.pagos', compact('pagos', 'total', 'fecha'));
        return $pdf->download('reporte_pagos_acumulados.pdf');
    }

    public function reporteMorosos()
    {
        $puestosConPago = Pago::pluck('puesto_id')->unique();
        $morosos = Puesto::with('comerciante')
            ->whereNotIn('id', $puestosConPago)
            ->whereNotNull('comerciante_id')
            ->get();

        $fecha = Carbon::now()->format('d/m/Y H:i');
        $pdf = Pdf::loadView('reportes.morosos', compact('morosos', 'fecha'));
        return $pdf->download('reporte_comerciantes_morosos.pdf');
    }
}
