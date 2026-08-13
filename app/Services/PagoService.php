<?php

namespace App\Services;

use App\Models\Pago;
use App\Models\Puesto;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PagoService
{
    public function createPago(Puesto $puesto, $userId)
    {
        return DB::transaction(function () use ($puesto, $userId) {
            $nroBoleta = 'BOL-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4));

            $pago = Pago::create([
                'comerciante_id' => $puesto->comerciante_id,
                'puesto_id'      => $puesto->id,
                'anio'           => Carbon::now()->year,
                'monto'          => $puesto->categoria->precio_base,
                'fecha_pago'     => Carbon::now(),
                'nro_boleta'     => $nroBoleta,
                'user_id'        => $userId,
            ]);

            Log::info("Pago registrado: {$pago->id}, boleta: {$nroBoleta}");
            return $pago;
        });
    }
}
