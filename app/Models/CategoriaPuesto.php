<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoriaPuesto extends Model
{
    use HasFactory;

    protected $table = 'categorias_puestos';

    protected $fillable = [
        'nombre',
        'precio_base'
    ];

    // Una categoría tiene muchos puestos
    public function puestos()
    {
        return $this->hasMany(Puesto::class);
    }
}
