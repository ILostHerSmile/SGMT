<?php

namespace App\Http\Controllers;

use App\Models\Comerciante;
use App\Services\ComercianteService;
use App\Http\Requests\StoreComercianteRequest;
use App\Http\Requests\UpdateComercianteRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ComercianteController extends Controller
{
    protected $comercianteService;

    public function __construct(ComercianteService $comercianteService)
    {
        $this->comercianteService = $comercianteService;
    }

    public function index()
    {
        $comerciantes = Comerciante::with('puesto')->paginate(20);
        return view('comerciantes.index', compact('comerciantes'));
    }

    public function create()
    {
        return view('comerciantes.create');
    }

    public function edit($id)
    {
        $comerciante = Comerciante::findOrFail($id);
        return view('comerciantes.edit', compact('comerciante'));
    }

    public function store(StoreComercianteRequest $request)
    {
        try {
            $this->comercianteService->createComerciante($request->validated());
            return redirect('/comerciantes')->with('success', 'Comerciante registrado correctamente');
        } catch (\Exception $e) {
            Log::error('Error al registrar comerciante: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Hubo un error al registrar el comerciante.');
        }
    }

    public function update(UpdateComercianteRequest $request, $id)
    {
        try {
            $comerciante = Comerciante::findOrFail($id);
            $this->comercianteService->updateComerciante(
                $comerciante, 
                $request->validated(), 
                $request->file('documento_sanitario')
            );

            return redirect()->route('comerciantes.index')
                ->with('success', 'Comerciante actualizado correctamente');
        } catch (\Exception $e) {
            Log::error('Error al actualizar comerciante: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Hubo un error al actualizar el comerciante.');
        }
    }

    public function destroy(Comerciante $comerciante)
    {
        try {
            $this->comercianteService->deleteComerciante($comerciante);
            return redirect()->route('comerciantes.index')
                ->with('success', 'Comerciante eliminado correctamente');
        } catch (\Exception $e) {
            Log::error('Error al eliminar comerciante: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Hubo un error al eliminar el comerciante.');
        }
    }
}
