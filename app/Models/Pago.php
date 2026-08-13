<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    use HasFactory;

    protected $fillable = [
        'comerciante_id',
        'puesto_id',
        'user_id',
        'anio',
        'monto',
        'nro_boleta',
        'fecha_pago',
    ];

    protected $casts = [
        'fecha_pago' => 'datetime',
    ];

    //  RELACIONES

    public function comerciante()
    {
        return $this->belongsTo(Comerciante::class);
    }

    public function puesto()
    {
        return $this->belongsTo(Puesto::class);
    }

    public function user()
    {
       
         return $this->belongsTo(\App\Models\User::class);
    }
}
