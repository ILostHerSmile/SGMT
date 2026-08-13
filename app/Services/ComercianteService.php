<?php

namespace App\Services;

use App\Models\Comerciante;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ComercianteService
{
    public function createComerciante(array $data)
    {
        return DB::transaction(function () use ($data) {
            $comerciante = Comerciante::create($data);
            Log::info("Comerciante registrado: {$comerciante->id}");
            return $comerciante;
        });
    }

    public function updateComerciante(Comerciante $comerciante, array $data, $documentoSanitario = null)
    {
        return DB::transaction(function () use ($comerciante, $data, $documentoSanitario) {
            if ($documentoSanitario) {
                if ($comerciante->documento_sanitario) {
                    Storage::disk('public')->delete($comerciante->documento_sanitario);
                }
                $nombreArchivo = time() . '_' . preg_replace('/[^A-Za-z0-9_.-]/', '_', $documentoSanitario->getClientOriginalName());
                $ruta = $documentoSanitario->storeAs('documentos_sanitarios', $nombreArchivo, 'public');
                $data['documento_sanitario'] = $ruta;
            } else {
                unset($data['documento_sanitario']);
            }

            $comerciante->update($data);
            Log::info("Comerciante actualizado: {$comerciante->id}");
            return $comerciante;
        });
    }

    public function deleteComerciante(Comerciante $comerciante)
    {
        return DB::transaction(function () use ($comerciante) {
            if ($comerciante->documento_sanitario) {
                Storage::disk('public')->delete($comerciante->documento_sanitario);
            }
            $comerciante->delete();
            Log::info("Comerciante eliminado: {$comerciante->id}");
        });
    }
}
