<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UnidadMedida extends Model
{
    use SoftDeletes;

    protected $table = 'mg_unidad_medida';

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'estado',
    ];

    protected $casts = [
        'estado' => 'boolean',
    ];

    /**
     * Relación: Una unidad de medida tiene muchos productos
     */
    public function productos()
    {
        return $this->hasMany(Producto::class, 'id_unidad_medida');
    }
}
