<?php

namespace App\Http\Controllers;

use App\Models\Puesto;
use App\Models\CategoriaPuesto;
use App\Models\Comerciante;
use App\Services\PuestoService;
use App\Http\Requests\StorePuestoRequest;
use App\Http\Requests\UpdatePuestoRequest;
use App\Http\Requests\AsignarPuestoRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PuestoController extends Controller
{
    protected $puestoService;

    public function __construct(PuestoService $puestoService)
    {
        $this->puestoService = $puestoService;
    }

    public function index()
    {
        $puestos = Puesto::with(['categoria', 'comerciante'])->paginate(20);
        return view('puestos.index', compact('puestos'));
    }

    public function create()
    {
        $categorias = CategoriaPuesto::all();
        $comerciantes = Comerciante::doesntHave('puesto')->get();
        return view('puestos.create', compact('categorias', 'comerciantes'));
    }

    public function store(StorePuestoRequest $request)
    {
        try {
            $this->puestoService->createPuesto($request->validated());
            return redirect()->route('puestos.index')->with('success', 'Puesto registrado correctamente');
        } catch (\Exception $e) {
            Log::error('Error al crear puesto: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al registrar el puesto.');
        }
    }

    public function asignarForm($id)
    {
        $puesto = Puesto::findOrFail($id);

        if ($puesto->estado !== 'DISPONIBLE') {
            return redirect()->route('puestos.index')->with('error', 'El puesto no está disponible para asignación');
        }

        $comerciantes = Comerciante::doesntHave('puesto')->get();
        return view('puestos.asignar', compact('puesto', 'comerciantes'));
    }

    public function asignar(AsignarPuestoRequest $request, $id)
    {
        try {
            $puesto = Puesto::findOrFail($id);
            $this->puestoService->asignarPuesto($puesto, $request->comerciante_id);
            return redirect()->route('puestos.index')->with('success', 'Puesto asignado correctamente');
        } catch (\Exception $e) {
            Log::error('Error al asignar puesto: ' . $e->getMessage());
            return redirect()->route('puestos.index')->with('error', $e->getMessage());
        }
    }

    public function historial($id)
    {
        $puesto = Puesto::with(['historiales.comerciante'])->findOrFail($id);
        return view('puestos.historial', compact('puesto'));
    }

    public function liberar($id)
    {
        try {
            $puesto = Puesto::findOrFail($id);
            $this->puestoService->liberarPuesto($puesto);
            return redirect()->route('puestos.index')->with('success', 'Puesto liberado correctamente');
        } catch (\Exception $e) {
            Log::error('Error al liberar puesto: ' . $e->getMessage());
            return back()->with('error', $e->getMessage());
        }
    }

    public function clausurar($id)
    {
        try {
            $puesto = Puesto::findOrFail($id);
            $this->puestoService->clausurarPuesto($puesto);
            return back()->with('success', 'Puesto clausurado correctamente');
        } catch (\Exception $e) {
            Log::error('Error al clausurar puesto: ' . $e->getMessage());
            return back()->with('error', 'Error al clausurar.');
        }
    }

    public function reabrir($id)
    {
        try {
            $puesto = Puesto::findOrFail($id);
            $this->puestoService->reabrirPuesto($puesto);
            return back()->with('success', 'Puesto reabierto correctamente');
        } catch (\Exception $e) {
            Log::error('Error al reabrir puesto: ' . $e->getMessage());
            return back()->with('error', 'Error al reabrir.');
        }
    }

    public function edit($id)
    {
        $puesto = Puesto::findOrFail($id);
        $categorias = CategoriaPuesto::all();
        return view('puestos.edit', compact('puesto', 'categorias'));
    }

    public function update(UpdatePuestoRequest $request, $id)
    {
        try {
            $puesto = Puesto::findOrFail($id);
            $puesto->update($request->validated());
            return redirect()->route('puestos.index')->with('success', 'Categoría del puesto actualizada correctamente');
        } catch (\Exception $e) {
            Log::error('Error al actualizar puesto: ' . $e->getMessage());
            return back()->with('error', 'Error al actualizar.');
        }
    }
}
