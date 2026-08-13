<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Puesto extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'categoria_puesto_id',
        'comerciante_id',
        'estado'
    ];

    // Un puesto pertenece a una categoría
    public function categoria()
    {
        return $this->belongsTo(CategoriaPuesto::class, 'categoria_puesto_id');
    }

    // Un puesto tiene muchos registros de historial
    public function historial()
    {
        return $this->hasMany(HistorialPuesto::class);
    }
    //agregar comerciante
    public function comerciante()
    {
        return $this->belongsTo(Comerciante::class);
    }
    public function historiales()
    {
        return $this->hasMany(HistorialPuesto::class);
    }


}
