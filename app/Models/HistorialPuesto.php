<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistorialPuesto extends Model
{
    use HasFactory;

    protected $fillable = [
        'puesto_id',
        'comerciante_id',
        'fecha_inicio',
        'fecha_fin',
        'accion'
    ];

    // Historial pertenece a un puesto
    public function puesto()
    {
        return $this->belongsTo(Puesto::class);
    }

    // Historial pertenece a un comerciante
    public function comerciante()
    {
        return $this->belongsTo(Comerciante::class);
    }
}
