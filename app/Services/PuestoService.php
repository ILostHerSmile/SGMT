<?php

namespace App\Services;

use App\Models\Puesto;
use App\Models\HistorialPuesto;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PuestoService
{
    public function createPuesto(array $data)
    {
        return DB::transaction(function () use ($data) {
            $data['estado'] = !empty($data['comerciante_id']) ? 'OCUPADO' : 'DISPONIBLE';
            $puesto = Puesto::create($data);

            if (!empty($data['comerciante_id'])) {
                HistorialPuesto::create([
                    'puesto_id' => $puesto->id,
                    'comerciante_id' => $data['comerciante_id'],
                    'fecha_inicio' => Carbon::now(),
                    'fecha_fin' => null,
                ]);
            }
            
            Log::info("Puesto creado: {$puesto->id}");
            return $puesto;
        });
    }

    public function asignarPuesto(Puesto $puesto, $comercianteId)
    {
        return DB::transaction(function () use ($puesto, $comercianteId) {
            if ($puesto->estado !== 'DISPONIBLE') {
                throw new \Exception('El puesto ya no está disponible');
            }

            HistorialPuesto::where('puesto_id', $puesto->id)
                ->whereNull('fecha_fin')
                ->update(['fecha_fin' => Carbon::now()]);

            $puesto->update([
                'comerciante_id' => $comercianteId,
                'estado' => 'OCUPADO',
            ]);

            HistorialPuesto::create([
                'puesto_id' => $puesto->id,
                'comerciante_id' => $comercianteId,
                'fecha_inicio' => Carbon::now(),
                'fecha_fin' => null,
                'accion' => 'Asignado',
            ]);

            Log::info("Puesto asignado: {$puesto->id} a comerciante: {$comercianteId}");
            return $puesto;
        });
    }

    public function liberarPuesto(Puesto $puesto)
    {
        return DB::transaction(function () use ($puesto) {
            if ($puesto->estado !== 'OCUPADO') {
                throw new \Exception('El puesto no está ocupado');
            }

            $historial = HistorialPuesto::where('puesto_id', $puesto->id)
                ->whereNull('fecha_fin')
                ->latest()
                ->first();

            if ($historial) {
                $historial->update([
                    'fecha_fin' => Carbon::now(),
                    'accion' => 'Liberado',
                ]);
            }

            $puesto->update([
                'estado' => 'DISPONIBLE',
                'comerciante_id' => null,
            ]);

            Log::info("Puesto liberado: {$puesto->id}");
            return $puesto;
        });
    }

    public function clausurarPuesto(Puesto $puesto)
    {
        return DB::transaction(function () use ($puesto) {
            $puesto->update(['estado' => 'CLAUSURADO']);

            HistorialPuesto::create([
                'puesto_id' => $puesto->id,
                'comerciante_id' => $puesto->comerciante_id,
                'fecha_inicio' => now(),
                'fecha_fin' => null,
                'accion' => 'Clausurado',
            ]);

            Log::info("Puesto clausurado: {$puesto->id}");
            return $puesto;
        });
    }

    public function reabrirPuesto(Puesto $puesto)
    {
        return DB::transaction(function () use ($puesto) {
            $puesto->update([
                'estado' => 'DISPONIBLE',
                'comerciante_id' => null,
            ]);

            HistorialPuesto::create([
                'puesto_id' => $puesto->id,
                'comerciante_id' => null,
                'fecha_inicio' => now(),
                'fecha_fin' => null,
                'accion' => 'Reabierto',
            ]);

            Log::info("Puesto reabierto: {$puesto->id}");
            return $puesto;
        });
    }
}
