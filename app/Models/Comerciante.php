<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comerciante extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombres',
        'apellidos',
        'dni',
        'telefono',
        'direccion',
        'documento_sanitario'
    ];
/// agregar puesto
    public function puesto()
{
    return $this->hasOne(Puesto::class);
}

}
